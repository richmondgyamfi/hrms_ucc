<?php

namespace Tests\Unit;

use App\Models\Contract;
use App\Models\ContractRenewal;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ContractRenewalWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function renewal(bool $academic, string $status = 'pending_hod'): ContractRenewal
    {
        $staff = Staff::factory()->create();
        $contract = Contract::factory()->create(['staff_id' => $staff->id, 'end_date' => Carbon::today()->addMonths(3)]);

        return ContractRenewal::factory()->create([
            'staff_id' => $staff->id,
            'contract_id' => $contract->id,
            'academic' => $academic,
            'requested_term_years' => 2,
            'status' => $status,
        ]);
    }

    public function test_academic_chain(): void
    {
        $renewal = $this->renewal(academic: true);

        $this->assertSame(['hod', 'dean', 'provost', 'hr'], $renewal->stageChain());
        $this->assertSame('dean', $renewal->nextStage('hod'));
    }

    public function test_non_academic_chain(): void
    {
        $renewal = $this->renewal(academic: false);

        $this->assertSame(['hod', 'director', 'registrar', 'hr'], $renewal->stageChain());
        $this->assertSame('registrar', $renewal->nextStage('director'));
    }

    public function test_final_approval_extends_the_contract(): void
    {
        $renewal = $this->renewal(academic: true, status: 'pending_hr');
        $oldContract = $renewal->contract;
        $oldEnd = $oldContract->end_date->copy();
        $actor = User::factory()->create();

        $renewal->approveCurrentStage($actor);

        $this->assertTrue($renewal->fresh()->isApproved());
        $this->assertSame(Contract::STATUS_RENEWED, $oldContract->fresh()->status);

        $newContract = $renewal->staff->contracts()->where('status', Contract::STATUS_ACTIVE)->latest('id')->first();
        $this->assertSame($oldEnd->toDateString(), $newContract->start_date->toDateString());
        $this->assertSame($oldEnd->copy()->addYears(2)->toDateString(), $newContract->end_date->toDateString());
    }

    public function test_return_to_applicant_then_resubmit(): void
    {
        $renewal = $this->renewal(academic: true, status: 'pending_dean');
        $approver = User::factory()->create();
        $applicant = User::factory()->create();

        $renewal->returnToApplicant($approver, 'Please add your service summary');
        $this->assertTrue($renewal->fresh()->isReturned());
        $this->assertSame('dean', $renewal->fresh()->stage_before_return);

        $renewal->resubmit($applicant);
        $this->assertSame('pending_dean', $renewal->fresh()->status);
    }

    public function test_reject_is_terminal(): void
    {
        $renewal = $this->renewal(academic: false, status: 'pending_director');
        $renewal->reject(User::factory()->create(), 'Performance below threshold');

        $this->assertTrue($renewal->fresh()->isRejected());
    }
}
