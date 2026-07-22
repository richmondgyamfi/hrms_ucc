<?php

namespace Tests\Unit;

use App\Models\ApprovalStep;
use App\Models\Contract;
use App\Models\ContractRenewal;
use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Concerns\BuildsOrgTree;
use Tests\TestCase;

class ContractRenewalWorkflowTest extends TestCase
{
    use BuildsOrgTree, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    /**
     * A renewal from a fully-headed academic department, chain snapshotted.
     */
    private function renewal(string $stage = 'hod'): ContractRenewal
    {
        $org = $this->headedAcademicTree();
        [, $staff] = $this->staffIn($org['tree']['department']);
        $contract = Contract::factory()->create([
            'staff_id' => $staff->id,
            'end_date' => Carbon::today()->addMonths(3),
        ]);

        return ContractRenewal::factory()->routedAtStage($stage)->create([
            'staff_id' => $staff->id,
            'contract_id' => $contract->id,
            'requested_term_years' => 2,
        ]);
    }

    public function test_academic_chain_comes_from_the_org_tree(): void
    {
        $renewal = $this->renewal();

        $this->assertSame(['hod', 'dean', 'provost', 'hr'], $renewal->stageChain());
        $this->assertSame('dean', $renewal->nextStage('hod'));
    }

    public function test_non_academic_chain_no_longer_includes_the_registrar(): void
    {
        $tree = $this->nonAcademicTree();
        $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['directorate'], 'director');
        $this->headOf($tree['registry'], 'registrar');
        [, $staff] = $this->staffIn($tree['department']);
        $contract = Contract::factory()->create(['staff_id' => $staff->id]);

        $renewal = ContractRenewal::factory()->nonAcademic()->routed()->create([
            'staff_id' => $staff->id,
            'contract_id' => $contract->id,
        ]);

        $this->assertSame(
            ['hod', 'director', 'hr'],
            $renewal->stageChain(),
            'The Registrar heads the tree but only approves where HR has inserted them.',
        );
        $this->assertSame('hr', $renewal->nextStage('director'));
    }

    public function test_final_approval_extends_the_contract(): void
    {
        $renewal = $this->renewal('hr');
        $oldContract = $renewal->contract;
        $oldEnd = $oldContract->end_date->copy();

        $renewal->approveCurrentStage(User::factory()->create());

        $this->assertTrue($renewal->fresh()->isApproved());
        $this->assertSame(Contract::STATUS_RENEWED, $oldContract->fresh()->status);

        $newContract = $renewal->staff->contracts()->where('status', Contract::STATUS_ACTIVE)->latest('id')->first();
        $this->assertSame($oldEnd->toDateString(), $newContract->start_date->toDateString());
        $this->assertSame($oldEnd->copy()->addYears(2)->toDateString(), $newContract->end_date->toDateString());
    }

    public function test_the_contract_is_only_extended_by_the_last_stage(): void
    {
        $renewal = $this->renewal('provost');
        $contract = $renewal->contract;

        $renewal->approveCurrentStage(User::factory()->create());

        $this->assertSame('pending_hr', $renewal->fresh()->status);
        $this->assertSame(Contract::STATUS_ACTIVE, $contract->fresh()->status);
        $this->assertCount(1, $renewal->staff->contracts()->get(), 'No new contract before final approval.');
    }

    public function test_return_to_applicant_takes_it_out_of_the_approvers_queue(): void
    {
        $renewal = $this->renewal('dean');
        $dean = $renewal->currentStep()->approver;

        $renewal->returnToApplicant(User::factory()->create(), 'Please add your service summary');

        $this->assertTrue($renewal->fresh()->isReturned());
        $this->assertSame('dean', $renewal->fresh()->stage_before_return);
        $this->assertNull($renewal->fresh()->currentStep(), 'A returned renewal must sit in nobody‘s queue.');
        $this->assertFalse($renewal->fresh()->isActionableBy($dean));
    }

    public function test_resubmit_resumes_at_the_returning_stage(): void
    {
        $renewal = $this->renewal('dean');
        $dean = $renewal->currentStep()->approver;

        $renewal->returnToApplicant(User::factory()->create(), 'Please add your service summary');
        $renewal->fresh()->resubmit(User::factory()->create());

        $fresh = $renewal->fresh();
        $this->assertSame('pending_dean', $fresh->status);
        $this->assertSame('dean', $fresh->currentStep()->stage);
        $this->assertTrue($fresh->isActionableBy($dean), 'The Dean gets it back, not the HOD.');
    }

    public function test_reject_is_terminal_and_closes_the_step(): void
    {
        $renewal = $this->renewal('dean');
        $renewal->reject(User::factory()->create(), 'Performance below threshold');

        $this->assertTrue($renewal->fresh()->isRejected());
        $this->assertSame(
            ApprovalStep::STATUS_REJECTED,
            $renewal->approvalSteps()->where('stage', 'dean')->first()->status,
        );
    }

    public function test_a_hods_own_renewal_is_routed_to_a_peer_hod(): void
    {
        $org = $this->headedAcademicTree();
        $peerDepartment = Department::factory()->department()->under($org['tree']['faculty'])->create();
        $peerHod = $this->headOf($peerDepartment, 'hod');
        $hodStaff = $org['tree']['department']->fresh()->head;
        $contract = Contract::factory()->create(['staff_id' => $hodStaff->id]);

        $renewal = ContractRenewal::factory()->routed()->create([
            'staff_id' => $hodStaff->id,
            'contract_id' => $contract->id,
        ]);

        $this->assertSame($peerHod->id, $renewal->currentStep()->approver_user_id);
    }
}
