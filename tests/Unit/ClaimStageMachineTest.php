<?php

namespace Tests\Unit;

use App\Models\ApprovalStep;
use App\Models\PartTimeClaim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsOrgTree;
use Tests\TestCase;

class ClaimStageMachineTest extends TestCase
{
    use BuildsOrgTree, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    /**
     * A claim from a fully-headed academic department, with its chain snapshotted as submission
     * would leave it.
     */
    private function claim(string $stage = 'hod'): PartTimeClaim
    {
        $org = $this->headedAcademicTree();
        [, $staff] = $this->staffIn($org['tree']['department']);

        return PartTimeClaim::factory()->routedAtStage($stage)->create(['staff_id' => $staff->id]);
    }

    public function test_academic_chain_comes_from_the_org_tree_and_ends_at_finance(): void
    {
        $claim = $this->claim();

        $this->assertSame(['hod', 'dean', 'provost', 'finance'], $claim->stageChain());
        $this->assertSame('dean', $claim->nextStage('hod'));
        $this->assertSame('finance', $claim->nextStage('provost'));
        $this->assertNull($claim->nextStage('finance'));
        $this->assertSame('provost', $claim->previousStage('finance'));
    }

    public function test_non_academic_chain_is_hod_director_then_finance(): void
    {
        $tree = $this->nonAcademicTree();
        $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['directorate'], 'director');
        $this->headOf($tree['registry'], 'registrar');
        [, $staff] = $this->staffIn($tree['department']);

        $claim = PartTimeClaim::factory()->routed()->create(['staff_id' => $staff->id]);

        $this->assertSame(
            ['hod', 'director', 'finance'],
            $claim->stageChain(),
            'Claims terminate at Finance, not HR, and the Registrar is not a default approver.',
        );
    }

    public function test_a_claimant_under_a_dean_starts_at_the_dean(): void
    {
        $org = $this->headedAcademicTree();
        [, $staff] = $this->staffIn($org['tree']['faculty']);

        $claim = PartTimeClaim::factory()->routed()->create(['staff_id' => $staff->id]);

        $this->assertSame(['dean', 'provost', 'finance'], $claim->stageChain());
    }

    public function test_approval_advances_through_all_stages_to_paid(): void
    {
        $claim = $this->claim();
        $actor = User::factory()->create();

        $claim->approveCurrentStage($actor);
        $this->assertSame('pending_dean', $claim->fresh()->status);

        $claim->approveCurrentStage($actor);
        $this->assertSame('pending_provost', $claim->fresh()->status);

        $claim->approveCurrentStage($actor);
        $this->assertSame('pending_finance', $claim->fresh()->status);

        $claim->approveCurrentStage($actor);
        $this->assertTrue($claim->fresh()->isPaid());
        $this->assertCount(4, $claim->fresh()->actions);
    }

    public function test_finance_approval_records_payment_details(): void
    {
        $claim = $this->claim('finance');
        $financeUser = User::factory()->create();

        $claim->approveCurrentStage($financeUser);

        $fresh = $claim->fresh();
        $this->assertSame($financeUser->id, $fresh->paid_by);
        $this->assertNotNull($fresh->paid_at);
        $this->assertNotNull($fresh->decided_at);
    }

    public function test_reject_is_terminal_and_closes_the_step(): void
    {
        $claim = $this->claim('dean');
        $claim->reject(User::factory()->create(), 'Rate exceeds cap');

        $this->assertTrue($claim->fresh()->isRejected());
        $this->assertSame('Rate exceeds cap', $claim->actions()->where('action', 'reject')->first()->comment);
        $this->assertSame(
            ApprovalStep::STATUS_REJECTED,
            $claim->approvalSteps()->where('stage', 'dean')->first()->status,
        );
    }

    public function test_recalculate_total_sums_item_amounts(): void
    {
        $claim = $this->claim();
        $claim->items()->createMany([
            ['description' => 'MTH101', 'hours' => 20, 'rate' => 50, 'amount' => 1000],
            ['description' => 'MTH102', 'hours' => 10, 'rate' => 60, 'amount' => 600],
        ]);

        $claim->recalculateTotal();

        $this->assertSame('1600.00', $claim->fresh()->total_amount);
    }
}
