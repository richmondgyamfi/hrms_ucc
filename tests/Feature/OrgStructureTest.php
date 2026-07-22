<?php

namespace Tests\Feature;

use App\Models\ApprovalRouteRule;
use App\Models\ApproverDelegate;
use App\Models\Department;
use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrgStructureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    private function userWithRole(string $slug): User
    {
        $user = User::factory()->create(['role' => $slug]);
        $user->roles()->attach(Role::where('slug', $slug)->first());

        return $user;
    }

    private function hr(): User
    {
        return $this->userWithRole('hr');
    }

    public function test_a_units_head_role_follows_from_its_type(): void
    {
        $this->assertSame('provost', Department::factory()->college()->create()->headRole());
        $this->assertSame('dean', Department::factory()->faculty()->create()->headRole());
        $this->assertSame('registrar', Department::factory()->registry()->create()->headRole());
        $this->assertSame('director', Department::factory()->directorate()->create()->headRole());
        $this->assertSame('hod', Department::factory()->department()->create()->headRole());
    }

    public function test_branch_is_decided_by_the_root_of_the_tree(): void
    {
        $college = Department::factory()->college()->create();
        $faculty = Department::factory()->faculty()->under($college)->create();
        $academicDepartment = Department::factory()->department()->under($faculty)->create();

        $registry = Department::factory()->registry()->create();
        $directorate = Department::factory()->directorate()->under($registry)->create();
        $adminDepartment = Department::factory()->department()->under($directorate)->create();

        $this->assertTrue($academicDepartment->isAcademicBranch());
        $this->assertFalse($adminDepartment->isAcademicBranch());
    }

    public function test_level_is_kept_in_step_with_type(): void
    {
        $this->assertSame(1, Department::factory()->college()->create()->level);
        $this->assertSame(2, Department::factory()->directorate()->create()->level);
        $this->assertSame(3, Department::factory()->department()->create()->level);
    }

    public function test_ancestry_chain_survives_a_cyclic_parent(): void
    {
        $a = Department::factory()->faculty()->create();
        $b = Department::factory()->department()->under($a)->create();
        $a->update(['parent_id' => $b->id]);

        $this->assertCount(2, $b->fresh()->ancestryChain());
    }

    public function test_hr_can_create_a_unit_and_assign_its_head(): void
    {
        $college = Department::factory()->college()->create();
        $head = Staff::factory()->create(['status' => 'Active']);

        $this->actingAs($this->hr())->post(route('admin.departmentmanagement.store'), [
            'name' => 'Faculty of Arts',
            'short_name' => 'ARTS',
            'type' => 'faculty',
            'parent_id' => $college->id,
            'head_staff_id' => $head->id,
        ])->assertRedirect(route('admin.departmentmanagement'));

        $this->assertDatabaseHas('departments', [
            'name' => 'Faculty of Arts',
            'type' => 'faculty',
            'level' => 2,
            'head_staff_id' => $head->id,
        ]);
    }

    public function test_a_top_level_unit_saves_when_the_form_omits_parent_id_entirely(): void
    {
        // The modal disables the parent select for top-level types, so the field is not submitted.
        $this->actingAs($this->hr())->post(route('admin.departmentmanagement.store'), [
            'name' => 'College of Health',
            'type' => 'college',
        ])->assertRedirect(route('admin.departmentmanagement'));

        $this->assertDatabaseHas('departments', ['name' => 'College of Health', 'parent_id' => null]);
    }

    public function test_same_named_units_can_exist_under_different_parents(): void
    {
        $college = Department::factory()->college()->create();
        $arts = Department::factory()->faculty()->under($college)->create(['name' => 'Faculty of Arts']);
        $science = Department::factory()->faculty()->under($college)->create(['name' => 'Faculty of Science']);

        Department::factory()->department()->under($arts)->create(['name' => 'Administration']);

        $this->actingAs($this->hr())->post(route('admin.departmentmanagement.store'), [
            'name' => 'Administration',
            'type' => 'department',
            'parent_id' => $science->id,
        ])->assertRedirect(route('admin.departmentmanagement'));

        $this->assertSame(2, Department::where('name', 'Administration')->count());
    }

    public function test_a_faculty_cannot_be_placed_under_a_registry(): void
    {
        $registry = Department::factory()->registry()->create();

        $this->actingAs($this->hr())->post(route('admin.departmentmanagement.store'), [
            'name' => 'Faculty of Arts',
            'type' => 'faculty',
            'parent_id' => $registry->id,
        ])->assertSessionHasErrors('parent_id');

        $this->assertDatabaseMissing('departments', ['name' => 'Faculty of Arts']);
    }

    public function test_a_department_cannot_be_created_without_a_parent(): void
    {
        $this->actingAs($this->hr())->post(route('admin.departmentmanagement.store'), [
            'name' => 'Orphan Unit',
            'type' => 'department',
            'parent_id' => null,
        ])->assertSessionHasErrors('parent_id');
    }

    public function test_a_college_cannot_be_given_a_parent(): void
    {
        $other = Department::factory()->college()->create();

        $this->actingAs($this->hr())->post(route('admin.departmentmanagement.store'), [
            'name' => 'College of Health',
            'type' => 'college',
            'parent_id' => $other->id,
        ])->assertSessionHasErrors('parent_id');
    }

    public function test_a_unit_cannot_be_moved_inside_itself(): void
    {
        $college = Department::factory()->college()->create();
        $faculty = Department::factory()->faculty()->under($college)->create();
        $department = Department::factory()->department()->under($faculty)->create();

        $this->actingAs($this->hr())->put(route('admin.departmentmanagement.update', $faculty), [
            'name' => $faculty->name,
            'type' => 'faculty',
            'parent_id' => $department->id,
        ])->assertSessionHasErrors('parent_id');
    }

    public function test_hr_can_add_a_route_rule(): void
    {
        $department = Department::factory()->department()->create();

        $this->actingAs($this->hr())->post(route('admin.approverrules.store'), [
            'module' => 'leave',
            'department_id' => $department->id,
            'stage' => 'registrar',
            'mode' => 'insert_after',
            'anchor_stage' => 'director',
        ])->assertRedirect(route('admin.hrsetapprovers'));

        $this->assertDatabaseHas('approval_route_rules', [
            'module' => 'leave',
            'stage' => 'registrar',
            'anchor_stage' => 'director',
            'active' => true,
        ]);
    }

    public function test_an_insert_rule_requires_an_anchor(): void
    {
        $this->actingAs($this->hr())->post(route('admin.approverrules.store'), [
            'module' => 'leave',
            'stage' => 'registrar',
            'mode' => 'insert_after',
        ])->assertSessionHasErrors('anchor_stage');

        $this->assertDatabaseCount('approval_route_rules', 0);
    }

    public function test_a_stage_cannot_be_inserted_against_itself(): void
    {
        $this->actingAs($this->hr())->post(route('admin.approverrules.store'), [
            'module' => 'leave',
            'stage' => 'dean',
            'mode' => 'insert_after',
            'anchor_stage' => 'dean',
        ])->assertSessionHasErrors('anchor_stage');
    }

    public function test_hr_can_add_a_sub_approver(): void
    {
        $principal = $this->userWithRole('hod');
        $deputy = $this->userWithRole('staff');

        $this->actingAs($this->hr())->post(route('admin.approverdelegates.store'), [
            'principal_user_id' => $principal->id,
            'delegate_user_id' => $deputy->id,
            'module' => 'leave',
        ])->assertRedirect(route('admin.hrsetapprovers'));

        $this->assertDatabaseHas('approver_delegates', [
            'principal_user_id' => $principal->id,
            'delegate_user_id' => $deputy->id,
            'module' => 'leave',
            'active' => true,
        ]);
    }

    public function test_an_approver_cannot_be_their_own_sub_approver(): void
    {
        $user = $this->userWithRole('hod');

        $this->actingAs($this->hr())->post(route('admin.approverdelegates.store'), [
            'principal_user_id' => $user->id,
            'delegate_user_id' => $user->id,
        ])->assertSessionHasErrors('delegate_user_id');
    }

    public function test_non_hr_cannot_reach_the_approver_admin(): void
    {
        $this->actingAs($this->userWithRole('staff'))
            ->get(route('admin.hrsetapprovers'))
            ->assertForbidden();
    }

    public function test_approver_admin_page_renders_for_hr(): void
    {
        ApprovalRouteRule::factory()->create(['module' => 'leave', 'stage' => 'dean']);
        ApproverDelegate::factory()->create();

        $this->actingAs($this->hr())->get(route('admin.hrsetapprovers'))
            ->assertOk()
            ->assertSee('Approver Rules')
            ->assertSee('Sub-approvers');
    }

    public function test_department_management_page_shows_units_missing_a_head(): void
    {
        Department::factory()->college()->create(['name' => 'College of Science']);

        $this->actingAs($this->hr())->get(route('admin.departmentmanagement'))
            ->assertOk()
            ->assertSee('College of Science')
            ->assertSee('No Provost assigned');
    }
}
