<?php

namespace Tests\Unit;

use App\Models\ApprovalStep;
use App\Models\Department;
use App\Models\JobPosition;
use App\Models\PromotionApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsOrgTree;
use Tests\TestCase;

class PromotionStageMachineTest extends TestCase
{
    use BuildsOrgTree, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    /**
     * An application from a fully-headed academic department, with its chain snapshotted as
     * submission would leave it.
     */
    private function application(string $stage = 'hod'): PromotionApplication
    {
        $org = $this->headedAcademicTree();
        [, $staff] = $this->staffIn($org['tree']['department']);

        return PromotionApplication::factory()
            ->routedAtStage($stage)
            ->create([
                'staff_id' => $staff->id,
                'target_job_position_id' => JobPosition::factory()->seniorMember()->create()->id,
            ]);
    }

    public function test_academic_chain_comes_from_the_org_tree(): void
    {
        $app = $this->application();

        $this->assertSame(['hod', 'dean', 'provost', 'hr'], $app->stageChain());
        $this->assertSame('dean', $app->nextStage('hod'));
        $this->assertSame('hr', $app->nextStage('provost'));
        $this->assertNull($app->nextStage('hr'));
        $this->assertNull($app->previousStage('hod'));
        $this->assertSame('dean', $app->previousStage('provost'));
    }

    public function test_non_academic_chain_stops_at_the_director(): void
    {
        $tree = $this->nonAcademicTree();
        $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['directorate'], 'director');
        $this->headOf($tree['registry'], 'registrar');
        [, $staff] = $this->staffIn($tree['department']);

        $app = PromotionApplication::factory()->nonAcademic()->routed()->create([
            'staff_id' => $staff->id,
            'target_job_position_id' => JobPosition::factory()->create()->id,
        ]);

        $this->assertSame(['hod', 'director', 'hr'], $app->stageChain());
        $this->assertSame('director', $app->nextStage('hod'));
        $this->assertSame('director', $app->previousStage('hr'));
    }

    public function test_approval_advances_through_every_stage(): void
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
        $this->assertCount(4, $app->fresh()->actions);
    }

    public function test_final_approval_assigns_target_position_to_staff(): void
    {
        $app = $this->application('hr');
        $app->approveCurrentStage(User::factory()->create());

        $this->assertSame($app->target_job_position_id, $app->staff->fresh()->currentPosition->job_position_id);
    }

    public function test_reject_is_terminal_and_closes_the_step(): void
    {
        $app = $this->application('dean');
        $app->reject(User::factory()->create(), 'Insufficient publications');

        $this->assertTrue($app->fresh()->isRejected());
        $this->assertSame('Insufficient publications', $app->actions()->where('action', 'reject')->first()->comment);
        $this->assertSame(
            ApprovalStep::STATUS_REJECTED,
            $app->approvalSteps()->where('stage', 'dean')->first()->status,
        );
    }

    public function test_return_to_applicant_takes_it_out_of_the_approvers_queue(): void
    {
        $app = $this->application('provost');
        $provost = $app->currentStep()->approver;

        $app->returnToApplicant(User::factory()->create(), 'Please attach evaluation scores');

        $this->assertTrue($app->fresh()->isReturned());
        $this->assertSame('provost', $app->fresh()->stage_before_return);
        $this->assertNull($app->fresh()->currentStep(), 'A returned application must sit in nobody‘s queue.');
        $this->assertFalse($app->fresh()->isActionableBy($provost));
    }

    public function test_resubmit_resumes_at_the_returning_stage(): void
    {
        $app = $this->application('provost');
        $provost = $app->currentStep()->approver;

        $app->returnToApplicant(User::factory()->create(), 'Please attach evaluation scores');
        $app->fresh()->resubmit(User::factory()->create());

        $fresh = $app->fresh();
        $this->assertSame('pending_provost', $fresh->status);
        $this->assertNull($fresh->stage_before_return);
        $this->assertSame('provost', $fresh->currentStep()->stage);
        $this->assertTrue($fresh->isActionableBy($provost), 'The Provost gets it back, not the HOD.');
    }

    public function test_return_to_previous_stage_hands_it_back_to_the_earlier_approver(): void
    {
        $app = $this->application('provost');
        $deanStep = $app->approvalSteps()->where('stage', 'dean')->first();

        $app->returnToPreviousStage(User::factory()->create(), 'Dean to re-check');

        $fresh = $app->fresh();
        $this->assertSame('pending_dean', $fresh->status);
        $this->assertSame('dean', $fresh->currentStep()->stage);
        $this->assertTrue($fresh->isActionableBy($deanStep->approver));
        $this->assertNull(
            $fresh->approvalSteps()->where('stage', 'dean')->first()->acted_at,
            'The Dean has to decide again, so their earlier decision is cleared.',
        );
    }

    public function test_a_hods_own_promotion_is_routed_to_a_peer_hod(): void
    {
        $org = $this->headedAcademicTree();
        $peerDepartment = Department::factory()->department()->under($org['tree']['faculty'])->create();
        $peerHod = $this->headOf($peerDepartment, 'hod');

        $hodStaff = $org['tree']['department']->fresh()->head;

        $app = PromotionApplication::factory()->routed()->create([
            'staff_id' => $hodStaff->id,
            'target_job_position_id' => JobPosition::factory()->seniorMember()->create()->id,
        ]);

        $this->assertSame($peerHod->id, $app->currentStep()->approver_user_id);
    }
}
