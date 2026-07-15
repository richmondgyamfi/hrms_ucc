<?php

namespace Tests\Unit;

use App\Models\JobPosition;
use App\Models\PromotionApplication;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromotionStageMachineTest extends TestCase
{
    use RefreshDatabase;

    private function application(string $status = 'pending_hod'): PromotionApplication
    {
        $target = JobPosition::factory()->seniorMember()->create();

        return PromotionApplication::factory()->create([
            'staff_id' => Staff::factory()->create()->id,
            'target_job_position_id' => $target->id,
            'status' => $status,
        ]);
    }

    public function test_academic_stage_helpers(): void
    {
        $app = $this->application();

        $this->assertSame(['hod', 'dean', 'provost', 'hr'], $app->stageChain());
        $this->assertSame('dean', $app->nextStage('hod'));
        $this->assertSame('hr', $app->nextStage('provost'));
        $this->assertNull($app->nextStage('hr'));
        $this->assertNull($app->previousStage('hod'));
        $this->assertSame('dean', $app->previousStage('provost'));
    }

    public function test_non_academic_stage_helpers(): void
    {
        $app = PromotionApplication::factory()->nonAcademic()->create([
            'staff_id' => Staff::factory()->create()->id,
            'target_job_position_id' => JobPosition::factory()->create()->id,
        ]);

        $this->assertSame(['hod', 'director', 'registrar', 'hr'], $app->stageChain());
        $this->assertSame('director', $app->nextStage('hod'));
        $this->assertSame('registrar', $app->nextStage('director'));
        $this->assertSame('director', $app->previousStage('registrar'));
    }

    public function test_approval_advances_through_all_four_stages(): void
    {
        $app = $this->application();
        $actor = User::factory()->create();

        $app->approveCurrentStage($actor);
        $this->assertSame('pending_dean', $app->fresh()->status);

        $app->approveCurrentStage($actor);
        $this->assertSame('pending_provost', $app->fresh()->status);

        $app->approveCurrentStage($actor);
        $this->assertSame('pending_hr', $app->fresh()->status);

        $app->approveCurrentStage($actor);
        $this->assertTrue($app->fresh()->isApproved());
        $this->assertCount(4, $app->actions);
    }

    public function test_final_approval_assigns_target_position_to_staff(): void
    {
        $app = $this->application('pending_hr');
        $actor = User::factory()->create();

        $app->approveCurrentStage($actor);

        $staff = $app->staff->fresh();
        $this->assertSame($app->target_job_position_id, $staff->currentPosition->job_position_id);
    }

    public function test_reject_is_terminal(): void
    {
        $app = $this->application('pending_dean');
        $app->reject(User::factory()->create(), 'Insufficient publications');

        $this->assertTrue($app->fresh()->isRejected());
        $this->assertSame('Insufficient publications', $app->actions()->where('action', 'reject')->first()->comment);
    }

    public function test_return_to_applicant_then_resubmit_resumes_at_returning_stage(): void
    {
        $app = $this->application('pending_provost');
        $approver = User::factory()->create();
        $applicant = User::factory()->create();

        $app->returnToApplicant($approver, 'Please attach evaluation scores');
        $this->assertTrue($app->fresh()->isReturned());
        $this->assertSame('provost', $app->fresh()->stage_before_return);

        $app->resubmit($applicant);
        $this->assertSame('pending_provost', $app->fresh()->status);
        $this->assertNull($app->fresh()->stage_before_return);
    }

    public function test_return_to_previous_stage_moves_one_step_back(): void
    {
        $app = $this->application('pending_provost');
        $app->returnToPreviousStage(User::factory()->create(), 'Dean to re-check');

        $this->assertSame('pending_dean', $app->fresh()->status);
    }
}
