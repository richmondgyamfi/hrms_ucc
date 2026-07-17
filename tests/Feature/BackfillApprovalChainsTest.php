<?php

namespace Tests\Feature;

use App\Models\ApprovalStep;
use App\Models\JobPosition;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\PromotionApplication;
use App\Models\Staff;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsOrgTree;
use Tests\TestCase;

/**
 * Applications submitted before hierarchy routing have no chain, so they sit in nobody's queue.
 * The backfill gives them the chain they would get today, wound forward to where they had reached.
 */
class BackfillApprovalChainsTest extends TestCase
{
    use BuildsOrgTree, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    public function test_it_rebuilds_a_chain_and_winds_it_to_the_stage_already_reached(): void
    {
        $org = $this->headedAcademicTree();
        [, $staff] = $this->staffIn($org['tree']['department']);

        // A legacy row: a real status, but no steps.
        $application = PromotionApplication::factory()->create([
            'staff_id' => $staff->id,
            'target_job_position_id' => JobPosition::factory()->seniorMember()->create()->id,
            'status' => 'pending_provost',
        ]);
        $this->assertNull($application->currentStep());

        $this->artisan('org:backfill-approval-chains')->assertSuccessful();

        $fresh = $application->fresh();
        $this->assertSame(['hod', 'dean', 'provost', 'hr'], $fresh->stageChain());
        $this->assertSame('pending_provost', $fresh->status, 'The stage already reached must be preserved.');
        $this->assertSame('provost', $fresh->currentStep()->stage);
        $this->assertTrue($fresh->isActionableBy($org['provost']));

        $this->assertSame(
            ApprovalStep::STATUS_APPROVED,
            $fresh->approvalSteps()->where('stage', 'dean')->first()->status,
            'Stages already passed are marked approved.',
        );
        $this->assertSame(
            ApprovalStep::STATUS_WAITING,
            $fresh->approvalSteps()->where('stage', 'hr')->first()->status,
        );
    }

    public function test_it_backfills_leave_too(): void
    {
        $org = $this->headedAcademicTree();
        [, $staff] = $this->staffIn($org['tree']['department']);

        $application = LeaveApplication::factory()->create([
            'staff_id' => $staff->id,
            'leave_type_id' => LeaveType::factory()->create()->id,
            'status' => LeaveApplication::STATUS_PENDING_HOD,
        ]);

        $this->artisan('org:backfill-approval-chains')->assertSuccessful();

        $fresh = $application->fresh();
        $this->assertSame('hod', $fresh->currentStep()->stage);
        $this->assertTrue($fresh->isActionableBy($org['hod']));
    }

    public function test_a_decided_application_is_left_alone(): void
    {
        $org = $this->headedAcademicTree();
        [, $staff] = $this->staffIn($org['tree']['department']);

        $application = PromotionApplication::factory()->create([
            'staff_id' => $staff->id,
            'target_job_position_id' => JobPosition::factory()->create()->id,
            'status' => PromotionApplication::STATUS_APPROVED,
        ]);

        $this->artisan('org:backfill-approval-chains')->assertSuccessful();

        $this->assertCount(0, $application->fresh()->approvalSteps);
    }

    public function test_dry_run_writes_nothing(): void
    {
        $org = $this->headedAcademicTree();
        [, $staff] = $this->staffIn($org['tree']['department']);

        $application = PromotionApplication::factory()->create([
            'staff_id' => $staff->id,
            'target_job_position_id' => JobPosition::factory()->create()->id,
            'status' => 'pending_dean',
        ]);

        $this->artisan('org:backfill-approval-chains', ['--dry-run' => true])->assertSuccessful();

        $this->assertCount(0, $application->fresh()->approvalSteps);
    }

    public function test_an_applicant_with_no_department_is_reported_not_guessed(): void
    {
        $staff = Staff::factory()->create(['department_id' => null]);

        $application = PromotionApplication::factory()->create([
            'staff_id' => $staff->id,
            'target_job_position_id' => JobPosition::factory()->create()->id,
            'status' => 'pending_hod',
        ]);

        $this->artisan('org:backfill-approval-chains')
            ->expectsOutputToContain('NEEDS ATTENTION')
            ->assertSuccessful();

        $this->assertCount(0, $application->fresh()->approvalSteps);
    }

    public function test_a_stage_absent_from_todays_chain_is_reported_not_guessed(): void
    {
        // pending_registrar, but this applicant's chain today is hod -> director -> hr.
        $tree = $this->nonAcademicTree();
        $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['directorate'], 'director');
        [, $staff] = $this->staffIn($tree['department']);

        $application = PromotionApplication::factory()->nonAcademic()->create([
            'staff_id' => $staff->id,
            'target_job_position_id' => JobPosition::factory()->create()->id,
            'status' => 'pending_registrar',
        ]);

        $this->artisan('org:backfill-approval-chains')
            ->expectsOutputToContain('NEEDS ATTENTION')
            ->assertSuccessful();

        $this->assertCount(0, $application->fresh()->approvalSteps);
        $this->assertSame('pending_registrar', $application->fresh()->status);
    }
}
