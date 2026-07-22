<?php

namespace Tests\Unit;

use App\Models\ApprovalStep;
use App\Models\StudyLeaveApplication;
use App\Models\StudyLeaveIntention;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsOrgTree;
use Tests\TestCase;

class StudyLeaveWorkflowTest extends TestCase
{
    use BuildsOrgTree, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    /**
     * An intention from a fully-headed academic department, chain snapshotted.
     */
    private function academicIntention(): StudyLeaveIntention
    {
        $org = $this->headedAcademicTree();
        [, $staff] = $this->staffIn($org['tree']['department']);

        return StudyLeaveIntention::factory()->routed()->create(['staff_id' => $staff->id]);
    }

    private function nonAcademicIntention(): StudyLeaveIntention
    {
        $tree = $this->nonAcademicTree();
        $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['directorate'], 'director');
        $this->headOf($tree['registry'], 'registrar');
        [, $staff] = $this->staffIn($tree['department']);

        return StudyLeaveIntention::factory()->nonAcademic()->routed()->create(['staff_id' => $staff->id]);
    }

    public function test_academic_chain_is_hod_dean_provost_hr(): void
    {
        $intention = $this->academicIntention();

        $this->assertSame(['hod', 'dean', 'provost', 'hr'], $intention->stageChain());
        $this->assertSame('dean', $intention->nextStage('hod'));
        $this->assertSame('provost', $intention->nextStage('dean'));
        $this->assertNull($intention->nextStage('hr'));
    }

    public function test_non_academic_chain_is_hod_director_hr(): void
    {
        $intention = $this->nonAcademicIntention();

        $this->assertSame(
            ['hod', 'director', 'hr'],
            $intention->stageChain(),
            'The Registrar heads the tree but is not a default approver.',
        );
        $this->assertSame('director', $intention->nextStage('hod'));
        $this->assertSame('hr', $intention->nextStage('director'));
    }

    public function test_the_chain_follows_the_tree_not_the_academic_flag(): void
    {
        $org = $this->headedAcademicTree();
        [, $staff] = $this->staffIn($org['tree']['department']);

        // Flagged non-academic, but sitting in the academic tree: the tree decides.
        $intention = StudyLeaveIntention::factory()->nonAcademic()->routed()->create(['staff_id' => $staff->id]);

        $this->assertSame(['hod', 'dean', 'provost', 'hr'], $intention->stageChain());
    }

    public function test_academic_intention_advances_through_four_stages(): void
    {
        $intention = $this->academicIntention();
        $actor = User::factory()->create();

        $intention->approveCurrentStage($actor);
        $this->assertSame('pending_dean', $intention->fresh()->status);
        $intention->approveCurrentStage($actor);
        $this->assertSame('pending_provost', $intention->fresh()->status);
        $intention->approveCurrentStage($actor);
        $this->assertSame('pending_hr', $intention->fresh()->status);
        $intention->approveCurrentStage($actor);

        $this->assertTrue($intention->fresh()->isApproved());
        $this->assertCount(4, $intention->fresh()->actions);
    }

    public function test_non_academic_intention_advances_through_three_stages(): void
    {
        $intention = $this->nonAcademicIntention();
        $actor = User::factory()->create();

        $intention->approveCurrentStage($actor);
        $this->assertSame('pending_director', $intention->fresh()->status);
        $intention->approveCurrentStage($actor);
        $this->assertSame('pending_hr', $intention->fresh()->status);
        $intention->approveCurrentStage($actor);

        $this->assertTrue($intention->fresh()->isApproved());
        $this->assertCount(3, $intention->fresh()->actions);
    }

    public function test_reject_is_terminal_and_closes_the_step(): void
    {
        $intention = $this->academicIntention();
        $intention->reject(User::factory()->create(), 'Not aligned with department needs');

        $this->assertTrue($intention->fresh()->isRejected());
        $this->assertSame(
            ApprovalStep::STATUS_REJECTED,
            $intention->approvalSteps()->where('stage', 'hod')->first()->status,
        );
    }

    public function test_the_two_phases_snapshot_independent_chains(): void
    {
        $org = $this->headedAcademicTree();
        [, $staff] = $this->staffIn($org['tree']['department']);

        $intention = StudyLeaveIntention::factory()->approved()->routed()->create(['staff_id' => $staff->id]);
        $application = StudyLeaveApplication::factory()->routed()->create([
            'staff_id' => $staff->id,
            'study_leave_intention_id' => $intention->id,
        ]);

        // The polymorphic snapshot has to keep the two phases apart.
        $this->assertSame(['hod', 'dean', 'provost', 'hr'], $application->stageChain());
        $this->assertSame(
            StudyLeaveApplication::class,
            $application->approvalSteps()->first()->approvable_type,
        );
        $this->assertNotSame(
            $intention->approvalSteps()->first()->id,
            $application->approvalSteps()->first()->id,
        );
    }

    public function test_the_action_log_stays_scoped_to_its_own_phase(): void
    {
        $org = $this->headedAcademicTree();
        [, $staff] = $this->staffIn($org['tree']['department']);

        $intention = StudyLeaveIntention::factory()->approved()->routed()->create(['staff_id' => $staff->id]);
        $application = StudyLeaveApplication::factory()->routed()->create([
            'staff_id' => $staff->id,
            'study_leave_intention_id' => $intention->id,
        ]);

        $application->approveCurrentStage(User::factory()->create(), 'Supported');

        $this->assertCount(1, $application->fresh()->actions);
        $this->assertCount(0, $intention->fresh()->actions);
    }
}
