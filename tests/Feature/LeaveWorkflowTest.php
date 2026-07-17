<?php

namespace Tests\Feature;

use App\Models\ApprovalRouteRule;
use App\Models\ApproverDelegate;
use App\Models\Department;
use App\Models\JobPosition;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    /**
     * A staff member on a node of the org tree, with a login and a job position.
     *
     * @return array{0: User, 1: Staff}
     */
    private function staffIn(Department $department, string $group = 'SS', string $role = 'staff'): array
    {
        $user = $this->userWithRole($role);
        $staff = Staff::factory()->inDepartment($department)->create(['user_id' => $user->id]);
        $staff->assignPosition(JobPosition::factory()->create(['staff_group' => $group]));

        return [$user, $staff->fresh()];
    }

    /**
     * Appoint a staff member as head of a node, returning their login.
     */
    private function headOf(Department $department, string $role): User
    {
        [$user, $staff] = $this->staffIn($department, 'SM', $role);
        $department->update(['head_staff_id' => $staff->id]);

        return $user;
    }

    private function userWithRole(string $slug): User
    {
        $user = User::factory()->create(['role' => $slug]);
        $user->roles()->attach(Role::where('slug', $slug)->first());

        return $user;
    }

    /**
     * College -> Faculty -> Department.
     *
     * @return array{college: Department, faculty: Department, department: Department}
     */
    private function academicTree(): array
    {
        $college = Department::factory()->college()->create(['name' => 'College of Science']);
        $faculty = Department::factory()->faculty()->under($college)->create(['name' => 'Faculty of Physical Sciences']);
        $department = Department::factory()->department()->under($faculty)->create(['name' => 'Mathematics']);

        return compact('college', 'faculty', 'department');
    }

    /**
     * Registry -> Directorate -> Department.
     *
     * @return array{registry: Department, directorate: Department, department: Department}
     */
    private function nonAcademicTree(): array
    {
        $registry = Department::factory()->registry()->create(['name' => "Registrar's Department"]);
        $directorate = Department::factory()->directorate()->under($registry)->create(['name' => 'Directorate of ICT']);
        $department = Department::factory()->department()->under($directorate)->create(['name' => 'Network Unit']);

        return compact('registry', 'directorate', 'department');
    }

    private function annualLeave(): LeaveType
    {
        return LeaveType::factory()->create(['slug' => 'annual', 'name' => 'Annual Leave', 'annual_entitlement_days' => 22]);
    }

    private function applyFor(User $user, LeaveType $type): void
    {
        $this->actingAs($user)->post('/staff/leaveapplication', [
            'leave_type_id' => $type->id,
            'start_date' => '2026-06-01', // Monday
            'end_date' => '2026-06-05',   // Friday => 5 working days
            'reason' => 'Vacation',
        ]);
    }

    public function test_academic_staff_chain_is_hod_dean_provost_then_hr(): void
    {
        $tree = $this->academicTree();
        $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['faculty'], 'dean');
        $this->headOf($tree['college'], 'provost');
        [$user] = $this->staffIn($tree['department']);

        $this->applyFor($user, $this->annualLeave());

        $this->assertSame(
            ['hod', 'dean', 'provost', 'hr'],
            LeaveApplication::first()->stageChain(),
        );
    }

    public function test_non_academic_staff_chain_is_hod_director_then_hr(): void
    {
        $tree = $this->nonAcademicTree();
        $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['directorate'], 'director');
        $this->headOf($tree['registry'], 'registrar');
        [$user] = $this->staffIn($tree['department']);

        $this->applyFor($user, $this->annualLeave());

        $this->assertSame(
            ['hod', 'director', 'hr'],
            LeaveApplication::first()->stageChain(),
            'The Registrar heads the tree but is not a default approver.',
        );
    }

    public function test_staff_attached_directly_to_a_faculty_starts_at_the_dean(): void
    {
        $tree = $this->academicTree();
        $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['faculty'], 'dean');
        $this->headOf($tree['college'], 'provost');
        [$user] = $this->staffIn($tree['faculty']);

        $this->applyFor($user, $this->annualLeave());

        $this->assertSame(['dean', 'provost', 'hr'], LeaveApplication::first()->stageChain());
    }

    public function test_staff_attached_directly_to_a_directorate_starts_at_the_director(): void
    {
        $tree = $this->nonAcademicTree();
        $this->headOf($tree['directorate'], 'director');
        [$user] = $this->staffIn($tree['directorate']);

        $this->applyFor($user, $this->annualLeave());

        $this->assertSame(['director', 'hr'], LeaveApplication::first()->stageChain());
    }

    public function test_application_is_routed_to_the_head_of_the_applicants_own_department(): void
    {
        $tree = $this->academicTree();
        $ownHod = $this->headOf($tree['department'], 'hod');
        $otherDepartment = Department::factory()->department()->under($tree['faculty'])->create(['name' => 'Physics']);
        $otherHod = $this->headOf($otherDepartment, 'hod');
        [$user] = $this->staffIn($tree['department']);

        $this->applyFor($user, $this->annualLeave());
        $application = LeaveApplication::first();

        $this->assertTrue($application->isActionableBy($ownHod));
        $this->assertFalse(
            $application->isActionableBy($otherHod),
            'A HOD of another department must not see this application.',
        );
    }

    public function test_a_hods_own_application_is_routed_to_a_peer_hod(): void
    {
        $tree = $this->academicTree();
        $hodUser = $this->headOf($tree['department'], 'hod');
        $peerDepartment = Department::factory()->department()->under($tree['faculty'])->create(['name' => 'Physics']);
        $peerHod = $this->headOf($peerDepartment, 'hod');
        $this->headOf($tree['faculty'], 'dean');

        $this->applyFor($hodUser, $this->annualLeave());
        $application = LeaveApplication::first();

        $this->assertSame('hod', $application->currentStep()->stage);
        $this->assertSame($peerHod->id, $application->currentStep()->approver_user_id);
        $this->assertFalse($application->isActionableBy($hodUser), 'Nobody approves their own application.');
    }

    public function test_a_hod_with_no_peer_has_their_application_escalated_to_the_dean(): void
    {
        $tree = $this->academicTree();
        $hodUser = $this->headOf($tree['department'], 'hod');
        $deanUser = $this->headOf($tree['faculty'], 'dean');
        $this->headOf($tree['college'], 'provost');

        $this->applyFor($hodUser, $this->annualLeave());
        $application = LeaveApplication::first();

        $this->assertSame(['dean', 'provost', 'hr'], $application->stageChain());
        $this->assertTrue($application->isActionableBy($deanUser));
    }

    public function test_full_chain_approval_walks_hod_dean_provost_then_hr(): void
    {
        $tree = $this->academicTree();
        $hod = $this->headOf($tree['department'], 'hod');
        $dean = $this->headOf($tree['faculty'], 'dean');
        $provost = $this->headOf($tree['college'], 'provost');
        $hr = $this->userWithRole('hr');
        [$user] = $this->staffIn($tree['department']);

        $this->applyFor($user, $this->annualLeave());
        $application = LeaveApplication::first();

        $walk = [
            [$hod, 'pending_dean'],
            [$dean, 'pending_provost'],
            [$provost, 'pending_hr'],
            [$hr, LeaveApplication::STATUS_APPROVED],
        ];

        foreach ($walk as [$approver, $expectedStatus]) {
            $this->actingAs($approver)->post(route('leave.action', $application), ['decision' => 'approve'])
                ->assertRedirect(route('leave.queue'));

            $this->assertSame($expectedStatus, $application->fresh()->status);
        }

        $this->assertNotNull($application->fresh()->decided_at);
    }

    public function test_an_approver_further_down_the_chain_cannot_act_early(): void
    {
        $tree = $this->academicTree();
        $this->headOf($tree['department'], 'hod');
        $dean = $this->headOf($tree['faculty'], 'dean');
        [$user] = $this->staffIn($tree['department']);

        $this->applyFor($user, $this->annualLeave());
        $application = LeaveApplication::first();

        $this->actingAs($dean)->post(route('leave.action', $application), ['decision' => 'approve'])
            ->assertForbidden();
        $this->assertSame(LeaveApplication::STATUS_PENDING_HOD, $application->fresh()->status);
    }

    public function test_a_sub_approver_can_act_on_their_principals_queue(): void
    {
        $tree = $this->academicTree();
        $hod = $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['faculty'], 'dean');
        [$user] = $this->staffIn($tree['department']);
        $deputy = $this->userWithRole('staff');
        ApproverDelegate::factory()->create([
            'principal_user_id' => $hod->id,
            'delegate_user_id' => $deputy->id,
        ]);

        $this->applyFor($user, $this->annualLeave());
        $application = LeaveApplication::first();

        $this->actingAs($deputy)->post(route('leave.action', $application), ['decision' => 'approve'])
            ->assertRedirect(route('leave.queue'));

        $this->assertSame('pending_dean', $application->fresh()->status);
        $this->assertSame(
            $deputy->id,
            $application->approvalSteps()->where('stage', 'hod')->first()->acted_by_user_id,
            'The audit trail records who actually acted, not the principal.',
        );
    }

    public function test_an_hr_sub_approver_can_act_on_the_role_wide_hr_stage(): void
    {
        $tree = $this->academicTree();
        $hod = $this->headOf($tree['department'], 'hod');
        [$user] = $this->staffIn($tree['department']);
        $hr = $this->userWithRole('hr');
        $deputy = $this->userWithRole('staff');
        ApproverDelegate::factory()->create([
            'principal_user_id' => $hr->id,
            'delegate_user_id' => $deputy->id,
        ]);

        $this->applyFor($user, $this->annualLeave());
        $application = LeaveApplication::first();
        $this->actingAs($hod)->post(route('leave.action', $application), ['decision' => 'approve']);
        $this->assertSame(LeaveApplication::STATUS_PENDING_HR, $application->fresh()->status);

        /**
         * The HR step names nobody, so the deputy reaches it only by inheriting their
         * principal's role.
         */
        $this->actingAs($deputy)->post(route('leave.action', $application), ['decision' => 'approve'])
            ->assertRedirect(route('leave.queue'));

        $this->assertSame(LeaveApplication::STATUS_APPROVED, $application->fresh()->status);
        $this->assertSame(
            $deputy->id,
            $application->approvalSteps()->where('stage', 'hr')->first()->acted_by_user_id,
        );
    }

    public function test_an_inactive_delegation_grants_nothing(): void
    {
        $tree = $this->academicTree();
        $hod = $this->headOf($tree['department'], 'hod');
        [$user] = $this->staffIn($tree['department']);
        $deputy = $this->userWithRole('staff');
        ApproverDelegate::factory()->inactive()->create([
            'principal_user_id' => $hod->id,
            'delegate_user_id' => $deputy->id,
        ]);

        $this->applyFor($user, $this->annualLeave());

        $this->actingAs($deputy)->post(route('leave.action', LeaveApplication::first()), ['decision' => 'approve'])
            ->assertForbidden();
    }

    public function test_hr_can_insert_the_registrar_after_the_director_for_a_department(): void
    {
        $tree = $this->nonAcademicTree();
        $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['directorate'], 'director');
        $registrar = $this->headOf($tree['registry'], 'registrar');
        [$user] = $this->staffIn($tree['department']);

        ApprovalRouteRule::factory()
            ->forDepartment($tree['department'])
            ->insertingAfter('registrar', 'director')
            ->create();

        $this->applyFor($user, $this->annualLeave());
        $application = LeaveApplication::first();

        $this->assertSame(['hod', 'director', 'registrar', 'hr'], $application->stageChain());
        $this->assertSame(
            $registrar->id,
            $application->approvalSteps()->where('stage', 'registrar')->first()->approver_user_id,
            'An inserted stage with no pinned approver resolves to the head of that node.',
        );
    }

    public function test_hr_can_pin_a_specific_approver_in_place_of_the_derived_head(): void
    {
        $tree = $this->academicTree();
        $this->headOf($tree['department'], 'hod');
        $derivedDean = $this->headOf($tree['faculty'], 'dean');
        $this->headOf($tree['college'], 'provost');
        [$user] = $this->staffIn($tree['department']);
        $pinnedDean = $this->userWithRole('dean');

        ApprovalRouteRule::factory()
            ->forDepartment($tree['department'])
            ->replacing('dean', $pinnedDean)
            ->create();

        $this->applyFor($user, $this->annualLeave());
        $application = LeaveApplication::first();

        $deanStep = $application->approvalSteps()->where('stage', 'dean')->first();
        $this->assertSame($pinnedDean->id, $deanStep->approver_user_id);
        $this->assertNotSame($derivedDean->id, $deanStep->approver_user_id);
    }

    public function test_a_rule_scoped_to_a_job_position_beats_one_scoped_to_the_department(): void
    {
        $tree = $this->academicTree();
        $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['faculty'], 'dean');
        $this->headOf($tree['college'], 'provost');

        $user = $this->userWithRole('staff');
        $staff = Staff::factory()->inDepartment($tree['department'])->create(['user_id' => $user->id]);
        $position = JobPosition::factory()->create(['staff_group' => 'SS']);
        $staff->assignPosition($position);

        $byDepartment = $this->userWithRole('dean');
        $byJob = $this->userWithRole('dean');

        ApprovalRouteRule::factory()->forDepartment($tree['department'])->replacing('dean', $byDepartment)->create();
        ApprovalRouteRule::factory()
            ->forDepartment($tree['department'])
            ->forJobPosition($position)
            ->replacing('dean', $byJob)
            ->create();

        $this->applyFor($user, $this->annualLeave());

        $this->assertSame(
            $byJob->id,
            LeaveApplication::first()->approvalSteps()->where('stage', 'dean')->first()->approver_user_id,
        );
    }

    public function test_pinning_an_hr_approver_does_not_duplicate_the_hr_stage(): void
    {
        $tree = $this->academicTree();
        $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['faculty'], 'dean');
        $this->headOf($tree['college'], 'provost');
        [$user] = $this->staffIn($tree['department']);
        $namedHr = $this->userWithRole('hr');

        ApprovalRouteRule::factory()
            ->forDepartment($tree['department'])
            ->replacing('hr', $namedHr)
            ->create();

        $this->applyFor($user, $this->annualLeave());
        $application = LeaveApplication::first();

        $this->assertSame(['hod', 'dean', 'provost', 'hr'], $application->stageChain());
        $this->assertSame(
            $namedHr->id,
            $application->approvalSteps()->where('stage', 'hr')->first()->approver_user_id,
        );
    }

    public function test_a_head_of_two_peer_units_cannot_approve_their_own_application(): void
    {
        $tree = $this->academicTree();
        $secondDepartment = Department::factory()->department()->under($tree['faculty'])->create(['name' => 'Physics']);

        $hodUser = $this->headOf($tree['department'], 'hod');
        $secondDepartment->update(['head_staff_id' => $hodUser->staff->id]);
        $deanUser = $this->headOf($tree['faculty'], 'dean');

        $this->applyFor($hodUser, $this->annualLeave());
        $application = LeaveApplication::first();

        $this->assertFalse(
            $application->isActionableBy($hodUser),
            'Heading a peer unit must not make the applicant their own approver.',
        );
        $this->assertTrue($application->isActionableBy($deanUser));
    }

    public function test_a_head_without_a_login_is_skipped_rather_than_opened_to_every_holder_of_the_role(): void
    {
        $tree = $this->academicTree();
        $headWithoutLogin = Staff::factory()->inDepartment($tree['department'])->create(['user_id' => null]);
        $tree['department']->update(['head_staff_id' => $headWithoutLogin->id]);
        $dean = $this->headOf($tree['faculty'], 'dean');
        [$user] = $this->staffIn($tree['department']);

        $this->applyFor($user, $this->annualLeave());
        $application = LeaveApplication::first();

        $this->assertSame(['dean', 'hr'], $application->stageChain());
        $this->assertFalse(
            $application->isActionableBy($this->userWithRole('hod')),
            'An unrelated HOD must never inherit a headless stage.',
        );
        $this->assertTrue($application->isActionableBy($dean));
    }

    public function test_a_rule_scoped_to_a_faculty_covers_departments_beneath_it(): void
    {
        $tree = $this->academicTree();
        $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['faculty'], 'dean');
        $this->headOf($tree['college'], 'provost');
        [$user] = $this->staffIn($tree['department']);
        $pinned = $this->userWithRole('provost');

        ApprovalRouteRule::factory()
            ->forDepartment($tree['faculty'])
            ->replacing('provost', $pinned)
            ->create();

        $this->applyFor($user, $this->annualLeave());

        $this->assertSame(
            $pinned->id,
            LeaveApplication::first()->approvalSteps()->where('stage', 'provost')->first()->approver_user_id,
        );
    }

    public function test_a_rule_on_the_applicants_own_unit_beats_one_on_its_faculty(): void
    {
        $tree = $this->academicTree();
        $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['faculty'], 'dean');
        $this->headOf($tree['college'], 'provost');
        [$user] = $this->staffIn($tree['department']);

        $byFaculty = $this->userWithRole('provost');
        $byDepartment = $this->userWithRole('provost');

        ApprovalRouteRule::factory()->forDepartment($tree['faculty'])->replacing('provost', $byFaculty)->create();
        ApprovalRouteRule::factory()->forDepartment($tree['department'])->replacing('provost', $byDepartment)->create();

        $this->applyFor($user, $this->annualLeave());

        $this->assertSame(
            $byDepartment->id,
            LeaveApplication::first()->approvalSteps()->where('stage', 'provost')->first()->approver_user_id,
        );
    }

    public function test_the_chain_is_snapshotted_and_survives_a_later_change_of_head(): void
    {
        $tree = $this->academicTree();
        $originalHod = $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['faculty'], 'dean');
        [$user] = $this->staffIn($tree['department']);

        $this->applyFor($user, $this->annualLeave());
        $application = LeaveApplication::first();

        $replacementHod = $this->headOf($tree['department'], 'hod');

        $this->assertTrue(
            $application->isActionableBy($originalHod),
            'An in-flight application stays with the approver it was routed to.',
        );
        $this->assertFalse($application->isActionableBy($replacementHod));
    }

    public function test_staff_with_no_department_cannot_submit(): void
    {
        $user = $this->userWithRole('staff');
        $staff = Staff::factory()->create(['user_id' => $user->id, 'department_id' => null]);
        $staff->assignPosition(JobPosition::factory()->create(['staff_group' => 'SS']));

        $this->actingAs($user)->post('/staff/leaveapplication', [
            'leave_type_id' => $this->annualLeave()->id,
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-05',
        ])->assertSessionHasErrors('leave_type_id');

        $this->assertDatabaseCount('leave_applications', 0);
    }

    public function test_staff_can_submit_a_leave_application(): void
    {
        $tree = $this->academicTree();
        $this->headOf($tree['department'], 'hod');
        [$user, $staff] = $this->staffIn($tree['department'], 'SS');

        $this->applyFor($user, $this->annualLeave());

        $this->assertDatabaseHas('leave_applications', [
            'staff_id' => $staff->id,
            'days' => 5,
            'status' => LeaveApplication::STATUS_PENDING_HOD,
        ]);
    }

    public function test_senior_member_application_counts_weekends(): void
    {
        $tree = $this->academicTree();
        $this->headOf($tree['department'], 'hod');
        [$user, $staff] = $this->staffIn($tree['department'], 'SM');
        $type = $this->annualLeave();

        $this->actingAs($user)->post('/staff/leaveapplication', [
            'leave_type_id' => $type->id,
            'start_date' => '2026-06-01', // Monday
            'end_date' => '2026-06-07',   // Sunday => 7 calendar days
        ]);

        $this->assertDatabaseHas('leave_applications', ['staff_id' => $staff->id, 'days' => 7]);
    }

    public function test_application_exceeding_balance_is_rejected(): void
    {
        $tree = $this->academicTree();
        $this->headOf($tree['department'], 'hod');
        [$user] = $this->staffIn($tree['department'], 'SS');
        $type = LeaveType::factory()->create(['slug' => 'special', 'annual_entitlement_days' => 3]);

        $this->actingAs($user)->post('/staff/leaveapplication', [
            'leave_type_id' => $type->id,
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-05', // 5 working days > 3 entitlement
        ])->assertSessionHasErrors('leave_type_id');

        $this->assertDatabaseCount('leave_applications', 0);
    }

    public function test_approver_can_reject_with_reason(): void
    {
        $tree = $this->academicTree();
        $hod = $this->headOf($tree['department'], 'hod');
        [$user] = $this->staffIn($tree['department']);

        $this->applyFor($user, $this->annualLeave());
        $application = LeaveApplication::first();

        $this->actingAs($hod)->post(route('leave.action', $application), [
            'decision' => 'reject',
            'rejection_reason' => 'Understaffed that week',
        ]);

        $fresh = $application->fresh();
        $this->assertSame(LeaveApplication::STATUS_REJECTED, $fresh->status);
        $this->assertSame('Understaffed that week', $fresh->rejection_reason);
    }

    public function test_reject_requires_reason(): void
    {
        $tree = $this->academicTree();
        $hod = $this->headOf($tree['department'], 'hod');
        [$user] = $this->staffIn($tree['department']);

        $this->applyFor($user, $this->annualLeave());
        $application = LeaveApplication::first();

        $this->actingAs($hod)->post(route('leave.action', $application), ['decision' => 'reject'])
            ->assertSessionHasErrors('rejection_reason');
        $this->assertSame(LeaveApplication::STATUS_PENDING_HOD, $application->fresh()->status);
    }

    public function test_an_unrelated_staff_member_cannot_action_an_application(): void
    {
        $tree = $this->academicTree();
        $this->headOf($tree['department'], 'hod');
        [$user] = $this->staffIn($tree['department']);

        $this->applyFor($user, $this->annualLeave());

        $this->actingAs($this->userWithRole('staff'))
            ->post(route('leave.action', LeaveApplication::first()), ['decision' => 'approve'])
            ->assertForbidden();
    }

    public function test_guest_is_redirected_from_leave_pages(): void
    {
        $this->get('/staff/leaveapplication')->assertRedirect(route('login'));
    }

    public function test_staff_leave_page_renders_with_balances(): void
    {
        $tree = $this->academicTree();
        [$user] = $this->staffIn($tree['department']);
        $this->annualLeave();

        $this->actingAs($user)->get('/staff/leaveapplication')
            ->assertOk()
            ->assertSee('Apply for Leave')
            ->assertSee('Annual Leave');
    }

    public function test_approval_queue_shows_only_applications_awaiting_this_user(): void
    {
        $tree = $this->academicTree();
        $hod = $this->headOf($tree['department'], 'hod');
        [$applicant, $staff] = $this->staffIn($tree['department']);

        $otherDepartment = Department::factory()->department()->under($tree['faculty'])->create(['name' => 'Physics']);
        $otherHod = $this->headOf($otherDepartment, 'hod');
        [$otherApplicant] = $this->staffIn($otherDepartment);

        $type = $this->annualLeave();
        $this->applyFor($applicant, $type);
        $this->applyFor($otherApplicant, $type);

        $this->actingAs($hod)->get(route('leave.queue'))
            ->assertOk()
            ->assertSee('Leave Approval')
            ->assertSee($staff->staff_no)
            ->assertDontSee($otherHod->name);
    }
}
