<?php

namespace App\Console\Commands;

use App\Exceptions\UnroutableApplicationException;
use App\Models\ApprovalStep;
use App\Models\ContractRenewal;
use App\Models\LeaveApplication;
use App\Models\PartTimeClaim;
use App\Models\PromotionApplication;
use App\Models\StudyLeaveApplication;
use App\Models\StudyLeaveIntention;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Gives applications submitted before routing existed the chain they never got.
 *
 * Without a chain an in-flight application has no pending step, so it sits in nobody's queue
 * and can never be actioned. This resolves the chain the applicant would get today and winds
 * it forward to the stage the application has already reached.
 */
class BackfillApprovalChains extends Command
{
    protected $signature = 'org:backfill-approval-chains {--dry-run : Report what would change without writing}';

    protected $description = 'Build approval chains for in-flight applications submitted before hierarchy routing';

    /**
     * @var array<int, class-string<Model>>
     */
    private const ROUTED_MODELS = [
        LeaveApplication::class,
        PromotionApplication::class,
        PartTimeClaim::class,
        StudyLeaveIntention::class,
        StudyLeaveApplication::class,
        ContractRenewal::class,
    ];

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $stranded = [];

        foreach (self::ROUTED_MODELS as $class) {
            foreach ($this->withoutChain($class) as $application) {
                $result = $this->backfill($application, $dryRun);
                $stranded[] = [class_basename($class), $application->getKey(), $application->status, $result];
            }
        }

        if ($stranded === []) {
            $this->info('Every in-flight application already has a chain.');

            return self::SUCCESS;
        }

        $this->table(['Module', 'ID', 'Status', 'Result'], $stranded);

        if ($dryRun) {
            $this->warn('Dry run — nothing was written.');
        }

        $this->line('Rows reported as needing attention keep no chain and stay unactionable until fixed by hand.');

        return self::SUCCESS;
    }

    /**
     * @param  class-string<Model>  $class
     * @return \Illuminate\Support\Collection<int, Model>
     */
    private function withoutChain(string $class): \Illuminate\Support\Collection
    {
        return $class::query()
            ->whereDoesntHave('approvalSteps')
            ->get()
            ->filter(fn (Model $application) => $application->currentStage() !== null);
    }

    private function backfill(Model $application, bool $dryRun): string
    {
        $stage = $application->currentStage();

        if ($dryRun) {
            return "would rebuild and wind forward to {$stage}";
        }

        try {
            return DB::transaction(function () use ($application, $stage) {
                /** buildApprovalChain() parks the chain on its first stage, so restore where it had actually got to. */
                $application->buildApprovalChain();

                $target = $application->approvalSteps()->where('stage', $stage)->orderBy('position')->first();

                if ($target === null) {
                    $application->approvalSteps()->delete();
                    $application->update(['status' => $stage ? "pending_{$stage}" : $application->status]);

                    return "NEEDS ATTENTION: {$stage} is not in the chain this applicant would get today";
                }

                $this->windTo($application, $target);
                $application->update(['status' => "pending_{$stage}"]);

                return "chain rebuilt, sitting at {$stage}";
            });
        } catch (UnroutableApplicationException) {
            return 'NEEDS ATTENTION: applicant has no department';
        }
    }

    /**
     * Mark everything before the reached stage approved, without inventing an approver — the
     * decisions were really made, but this migration does not know by whom.
     */
    private function windTo(Model $application, ApprovalStep $target): void
    {
        $application->approvalSteps()
            ->where('position', '<', $target->position)
            ->update(['status' => ApprovalStep::STATUS_APPROVED, 'comment' => 'Approved before hierarchy routing; approver not recorded']);

        $target->update(['status' => ApprovalStep::STATUS_PENDING]);

        $application->approvalSteps()
            ->where('position', '>', $target->position)
            ->update(['status' => ApprovalStep::STATUS_WAITING]);
    }
}
