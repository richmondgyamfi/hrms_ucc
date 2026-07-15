<?php

namespace Tests\Unit;

use App\Models\PartTimeClaim;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClaimStageMachineTest extends TestCase
{
    use RefreshDatabase;

    private function claim(string $status = 'pending_hod'): PartTimeClaim
    {
        return PartTimeClaim::factory()->create([
            'staff_id' => Staff::factory()->create()->id,
            'status' => $status,
        ]);
    }

    public function test_stage_helpers(): void
    {
        $claim = $this->claim();

        $this->assertSame(['hod', 'dean', 'provost', 'finance'], $claim->stageChain());
        $this->assertSame('dean', $claim->nextStage('hod'));
        $this->assertSame('finance', $claim->nextStage('provost'));
        $this->assertNull($claim->nextStage('finance'));
        $this->assertSame('provost', $claim->previousStage('finance'));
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
        $this->assertCount(4, $claim->actions);
    }

    public function test_finance_approval_records_payment_details(): void
    {
        $claim = $this->claim('pending_finance');
        $financeUser = User::factory()->create();

        $claim->approveCurrentStage($financeUser);

        $fresh = $claim->fresh();
        $this->assertSame($financeUser->id, $fresh->paid_by);
        $this->assertNotNull($fresh->paid_at);
    }

    public function test_reject_is_terminal(): void
    {
        $claim = $this->claim('pending_dean');
        $claim->reject(User::factory()->create(), 'Rate exceeds cap');

        $this->assertTrue($claim->fresh()->isRejected());
        $this->assertSame('Rate exceeds cap', $claim->actions()->where('action', 'reject')->first()->comment);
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
