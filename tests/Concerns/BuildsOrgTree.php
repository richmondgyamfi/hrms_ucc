<?php

namespace Tests\Concerns;

use App\Models\Department;
use App\Models\JobPosition;
use App\Models\Role;
use App\Models\Staff;
use App\Models\User;

/**
 * Org-tree scaffolding for tests. Approval chains are derived from the tree, so any test that
 * submits an application for approval has to place its staff on a node and give the units heads.
 */
trait BuildsOrgTree
{
    /**
     * College -> Faculty -> Department.
     *
     * @return array{college: Department, faculty: Department, department: Department}
     */
    protected function academicTree(): array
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
    protected function nonAcademicTree(): array
    {
        $registry = Department::factory()->registry()->create(['name' => "Registrar's Department"]);
        $directorate = Department::factory()->directorate()->under($registry)->create(['name' => 'Directorate of ICT']);
        $department = Department::factory()->department()->under($directorate)->create(['name' => 'Network Unit']);

        return compact('registry', 'directorate', 'department');
    }

    /**
     * A staff member on a node, with a login and a job position.
     *
     * @return array{0: User, 1: Staff}
     */
    protected function staffIn(Department $department, string $group = 'SS', string $role = 'staff', ?JobPosition $position = null): array
    {
        $user = $this->userWithRole($role);
        $staff = Staff::factory()->inDepartment($department)->create(['user_id' => $user->id]);
        $staff->assignPosition($position ?? JobPosition::factory()->create(['staff_group' => $group]));

        return [$user, $staff->fresh()];
    }

    /**
     * Appoint a staff member as head of a node, returning their login.
     */
    protected function headOf(Department $department, string $role): User
    {
        [$user, $staff] = $this->staffIn($department, 'SM', $role);
        $department->update(['head_staff_id' => $staff->id]);

        return $user;
    }

    protected function userWithRole(string $slug): User
    {
        $user = User::factory()->create(['role' => $slug]);
        $user->roles()->attach(Role::where('slug', $slug)->first());

        return $user;
    }

    /**
     * A fully-headed academic tree, plus the heads of each tier.
     *
     * @return array{tree: array{college: Department, faculty: Department, department: Department}, hod: User, dean: User, provost: User}
     */
    protected function headedAcademicTree(): array
    {
        $tree = $this->academicTree();

        return [
            'tree' => $tree,
            'hod' => $this->headOf($tree['department'], 'hod'),
            'dean' => $this->headOf($tree['faculty'], 'dean'),
            'provost' => $this->headOf($tree['college'], 'provost'),
        ];
    }
}
