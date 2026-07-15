<?php

namespace Tests\Unit;

use App\Models\Staff;
use App\Models\StudyLeaveIntention;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyLeaveWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function intention(bool $academic): StudyLeaveIntention
    {
        return StudyLeaveIntention::factory()->create([
            'staff_id' => Staff::factory()->create()->id,
            'academic' => $academic,
            'status' => 'pending_hod',
        ]);
    }

    public function test_academic_chain_is_hod_dean_provost_hr(): void
    {
        $intention = $this->intention(academic: true);

        $this->assertSame(['hod', 'dean', 'provost', 'hr'], $intention->stageChain());
        $this->assertSame('dean', $intention->nextStage('hod'));
        $this->assertSame('provost', $intention->nextStage('dean'));
        $this->assertNull($intention->nextStage('hr'));
    }

    public function test_non_academic_chain_is_hod_director_hr(): void
    {
        $intention = $this->intention(academic: false);

        $this->assertSame(['hod', 'director', 'hr'], $intention->stageChain());
        $this->assertSame('director', $intention->nextStage('hod'));
        $this->assertSame('hr', $intention->nextStage('director'));
        $this->assertNull($intention->nextStage('hr'));
    }

    public function test_academic_intention_advances_through_four_stages(): void
    {
        $intention = $this->intention(academic: true);
        $actor = User::factory()->create();

        $intention->approveCurrentStage($actor); // -> dean
        $this->assertSame('pending_dean', $intention->fresh()->status);
        $intention->approveCurrentStage($actor); // -> provost
        $this->assertSame('pending_provost', $intention->fresh()->status);
        $intention->approveCurrentStage($actor); // -> hr
        $this->assertSame('pending_hr', $intention->fresh()->status);
        $intention->approveCurrentStage($actor); // -> approved
        $this->assertTrue($intention->fresh()->isApproved());
        $this->assertCount(4, $intention->actions);
    }

    public function test_non_academic_intention_advances_through_three_stages(): void
    {
        $intention = $this->intention(academic: false);
        $actor = User::factory()->create();

        $intention->approveCurrentStage($actor); // -> director
        $this->assertSame('pending_director', $intention->fresh()->status);
        $intention->approveCurrentStage($actor); // -> hr
        $this->assertSame('pending_hr', $intention->fresh()->status);
        $intention->approveCurrentStage($actor); // -> approved
        $this->assertTrue($intention->fresh()->isApproved());
        $this->assertCount(3, $intention->actions);
    }

    public function test_reject_is_terminal(): void
    {
        $intention = $this->intention(academic: true);
        $intention->reject(User::factory()->create(), 'Not aligned with department needs');

        $this->assertTrue($intention->fresh()->isRejected());
    }
}
