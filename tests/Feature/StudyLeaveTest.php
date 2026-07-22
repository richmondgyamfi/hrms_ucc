<?php

namespace Tests\Feature;

use App\Models\ApprovalRouteRule;
use App\Models\ApproverDelegate;
use App\Models\Department;
use App\Models\JobPosition;
use App\Models\Staff;
use App\Models\StudyLeaveApplication;
use App\Models\StudyLeaveIntention;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\BuildsOrgTree;
use Tests\TestCase;

class StudyLeaveTest extends TestCase
{
    use BuildsOrgTree, RefreshDatabase;

    /** @var array{college: Department, faculty: Department, department: Department} */
    private array $tree;

    private User $hod;

    private User $dean;

    private User $provost;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);

        $org = $this->headedAcademicTree();
        $this->tree = $org['tree'];
        $this->hod = $org['hod'];
        $this->dean = $org['dean'];
        $this->provost = $org['provost'];
    }

    /**
     * @return array{0: User, 1: Staff}
     */
    private function staffUser(string $positionType = 'ACADEMIC'): array
    {
        $user = $this->userWithRole('staff');
        $staff = Staff::factory()->inDepartment($this->tree['department'])->create(['user_id' => $user->id]);
        $staff->assignPosition(JobPosition::factory()->create(['type' => $positionType]));

        return [$user, $staff->fresh()];
    }

    public function test_academic_staff_intention_is_flagged_academic(): void
    {
        [$user, $staff] = $this->staffUser('ACADEMIC');

        $this->actingAs($user)->post('/staff/studyleaveintension', [
            'research_area' => 'Quantum Computing',
            'institution' => 'MIT',
            'duration_months' => 24,
            'rationale' => 'Aligned with department goals.',
        ])->assertRedirect(route('staff.studyleaveintension'));

        $intention = StudyLeaveIntention::where('staff_id', $staff->id)->firstOrFail();
        $this->assertTrue($intention->academic);
        $this->assertSame('pending_hod', $intention->status);
        $this->assertSame(['hod', 'dean', 'provost', 'hr'], $intention->stageChain());
    }

    public function test_a_non_academic_units_intention_uses_the_director_route(): void
    {
        $tree = $this->nonAcademicTree();
        $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['directorate'], 'director');
        $user = $this->userWithRole('staff');
        $staff = Staff::factory()->inDepartment($tree['department'])->create(['user_id' => $user->id]);
        $staff->assignPosition(JobPosition::factory()->create(['type' => 'NON-ACADEMIC']));

        $this->actingAs($user)->post('/staff/studyleaveintension', [
            'research_area' => 'Public Administration',
            'institution' => 'GIMPA',
            'duration_months' => 12,
        ]);

        $intention = StudyLeaveIntention::where('staff_id', $staff->id)->firstOrFail();
        $this->assertSame(['hod', 'director', 'hr'], $intention->stageChain());
    }

    public function test_cannot_submit_second_open_intention(): void
    {
        [$user, $staff] = $this->staffUser();
        StudyLeaveIntention::factory()->create(['staff_id' => $staff->id, 'status' => 'pending_dean']);

        $this->actingAs($user)->post('/staff/studyleaveintension', [
            'research_area' => 'X',
            'institution' => 'Y',
            'duration_months' => 6,
        ])->assertSessionHasErrors('research_area');
    }

    #[DataProvider('openStageProvider')]
    public function test_no_stage_lets_a_second_intention_slip_through(string $stage): void
    {
        [$user, $staff] = $this->staffUser();
        StudyLeaveIntention::factory()->create([
            'staff_id' => $staff->id,
            'status' => StudyLeaveIntention::statusForStage($stage),
        ]);

        $this->actingAs($user)->post('/staff/studyleaveintension', [
            'research_area' => 'X',
            'institution' => 'Y',
            'duration_months' => 6,
        ])->assertSessionHasErrors('research_area');

        $this->assertDatabaseCount('study_leave_intentions', 1);
    }

    /**
     * @return array<int, array<int, string>>
     */
    public static function openStageProvider(): array
    {
        return array_map(fn (string $stage) => [$stage], StudyLeaveIntention::ALL_STAGES);
    }

    public function test_application_requires_approved_intention(): void
    {
        [$user] = $this->staffUser();

        $this->actingAs($user)->post('/staff/studyleaveform', [
            'program' => 'PhD Physics',
            'institution' => 'MIT',
            'start_date' => '2026-09-01',
            'end_date' => '2028-08-31',
            'funding_type' => 'full',
        ])->assertSessionHasErrors('program');

        $this->assertDatabaseCount('study_leave_applications', 0);
    }

    public function test_application_computes_bond_and_snapshots_its_own_chain(): void
    {
        [$user, $staff] = $this->staffUser();
        StudyLeaveIntention::factory()->approved()->create(['staff_id' => $staff->id]);

        $this->actingAs($user)->post('/staff/studyleaveform', [
            'program' => 'PhD Physics',
            'institution' => 'MIT',
            'start_date' => '2026-09-01',
            'end_date' => '2028-08-31', // ~24 months => 2 study years => bond 4
            'funding_type' => 'full',
        ])->assertRedirect(route('staff.studyleaveform'));

        $app = StudyLeaveApplication::where('staff_id', $staff->id)->firstOrFail();
        $this->assertSame(4, $app->bond_years);
        $this->assertSame(['hod', 'dean', 'provost', 'hr'], $app->stageChain());
        $this->assertTrue($app->isActionableBy($this->hod));
    }

    public function test_staff_with_no_department_cannot_submit_an_intention(): void
    {
        $user = $this->userWithRole('staff');
        $staff = Staff::factory()->create(['user_id' => $user->id, 'department_id' => null]);
        $staff->assignPosition(JobPosition::factory()->create());

        $this->actingAs($user)->post('/staff/studyleaveintension', [
            'research_area' => 'X',
            'institution' => 'Y',
            'duration_months' => 6,
        ])->assertSessionHasErrors('research_area');

        $this->assertDatabaseCount('study_leave_intentions', 0);
    }

    public function test_academic_intention_full_chain(): void
    {
        [, $staff] = $this->staffUser('ACADEMIC');
        $intention = StudyLeaveIntention::factory()->routed()->create(['staff_id' => $staff->id]);
        $hr = $this->userWithRole('hr');

        foreach ([$this->hod, $this->dean, $this->provost, $hr] as $approver) {
            $this->actingAs($approver)
                ->post(route('studyleave.action', ['intention', $intention->id]), ['decision' => 'approve']);
        }

        $this->assertTrue($intention->fresh()->isApproved());
    }

    public function test_a_non_academic_intention_skips_dean_and_provost(): void
    {
        $tree = $this->nonAcademicTree();
        $hod = $this->headOf($tree['department'], 'hod');
        $director = $this->headOf($tree['directorate'], 'director');
        $user = $this->userWithRole('staff');
        $staff = Staff::factory()->inDepartment($tree['department'])->create(['user_id' => $user->id]);
        $intention = StudyLeaveIntention::factory()->nonAcademic()->routed()->create(['staff_id' => $staff->id]);

        $this->actingAs($hod)
            ->post(route('studyleave.action', ['intention', $intention->id]), ['decision' => 'approve']);
        $this->assertSame('pending_director', $intention->fresh()->status);

        $this->actingAs($this->dean)
            ->post(route('studyleave.action', ['intention', $intention->id]), ['decision' => 'approve'])
            ->assertForbidden();

        $this->actingAs($director)
            ->post(route('studyleave.action', ['intention', $intention->id]), ['decision' => 'approve']);
        $this->assertSame('pending_hr', $intention->fresh()->status);
    }

    public function test_an_approver_from_another_department_cannot_act(): void
    {
        [, $staff] = $this->staffUser();
        $intention = StudyLeaveIntention::factory()->routed()->create(['staff_id' => $staff->id]);
        $otherDepartment = Department::factory()->department()->under($this->tree['faculty'])->create();
        $otherHod = $this->headOf($otherDepartment, 'hod');

        $this->actingAs($otherHod)
            ->post(route('studyleave.action', ['intention', $intention->id]), ['decision' => 'approve'])
            ->assertForbidden();
    }

    public function test_a_sub_approver_can_act_across_both_phases(): void
    {
        [, $staff] = $this->staffUser();
        $deputy = $this->userWithRole('staff');
        ApproverDelegate::factory()->create([
            'principal_user_id' => $this->hod->id,
            'delegate_user_id' => $deputy->id,
            'module' => ApprovalRouteRule::MODULE_STUDY_LEAVE,
        ]);

        $intention = StudyLeaveIntention::factory()->routed()->create(['staff_id' => $staff->id]);
        $this->actingAs($deputy)
            ->post(route('studyleave.action', ['intention', $intention->id]), ['decision' => 'approve']);
        $this->assertSame('pending_dean', $intention->fresh()->status);

        $application = StudyLeaveApplication::factory()->routed()->create([
            'staff_id' => $staff->id,
            'study_leave_intention_id' => $intention->id,
        ]);
        $this->actingAs($deputy)
            ->post(route('studyleave.action', ['application', $application->id]), ['decision' => 'approve']);
        $this->assertSame('pending_dean', $application->fresh()->status);
    }

    public function test_hr_can_insert_the_registrar_for_a_units_study_leave(): void
    {
        $tree = $this->nonAcademicTree();
        $hod = $this->headOf($tree['department'], 'hod');
        $director = $this->headOf($tree['directorate'], 'director');
        $registrar = $this->headOf($tree['registry'], 'registrar');
        $user = $this->userWithRole('staff');
        $staff = Staff::factory()->inDepartment($tree['department'])->create(['user_id' => $user->id]);

        ApprovalRouteRule::factory()
            ->forModule(ApprovalRouteRule::MODULE_STUDY_LEAVE)
            ->forDepartment($tree['department'])
            ->insertingAfter('registrar', 'director')
            ->create();

        $intention = StudyLeaveIntention::factory()->nonAcademic()->routed()->create(['staff_id' => $staff->id]);

        $this->assertSame(['hod', 'director', 'registrar', 'hr'], $intention->stageChain());

        $this->actingAs($hod)->post(route('studyleave.action', ['intention', $intention->id]), ['decision' => 'approve']);
        $this->actingAs($director)->post(route('studyleave.action', ['intention', $intention->id]), ['decision' => 'approve']);
        $this->assertSame('pending_registrar', $intention->fresh()->status);
        $this->assertTrue($intention->fresh()->isActionableBy($registrar));
    }

    public function test_queues_show_only_records_awaiting_this_user_and_stay_per_phase(): void
    {
        [, $mineStaff] = $this->staffUser();
        StudyLeaveIntention::factory()->routed()->create(['staff_id' => $mineStaff->id]);

        [, $otherStaff] = $this->staffUser();
        $notMine = StudyLeaveIntention::factory()->routedAtStage('provost')->create(['staff_id' => $otherStaff->id]);

        $this->actingAs($this->hod)->get(route('studyleave.queue', 'intention'))
            ->assertOk()
            ->assertSee('Study Intention Approval')
            ->assertSee($mineStaff->staff_no)
            ->assertDontSee($notMine->staff->staff_no);

        // The application phase is a separate list, so the intention must not appear there.
        $this->actingAs($this->hod)->get(route('studyleave.queue', 'application'))
            ->assertOk()
            ->assertSee('Study Leave Approval')
            ->assertDontSee($mineStaff->staff_no);
    }

    public function test_legacy_stage_paths_still_resolve(): void
    {
        $this->actingAs($this->hod)->get('/hodstudyintention')->assertOk()->assertSee('Study Intention Approval');
        $this->actingAs($this->userWithRole('hr'))->get('/hrstudyleave')->assertOk()->assertSee('Study Leave Approval');
        $this->actingAs($this->provost)->get('/managementstudyleave')->assertOk();
    }

    public function test_guest_redirected(): void
    {
        $this->get('/staff/studyleaveintension')->assertRedirect(route('login'));
    }
}
