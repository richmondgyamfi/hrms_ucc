<?php

namespace Tests\Feature\Legacy;

use App\Models\Legacy\Job;
use App\Models\Legacy\LeaveBalance;
use App\Models\Legacy\LeaveType;
use App\Models\Legacy\Scale;
use App\Models\Legacy\Staff;
use App\Models\Legacy\StaffRelative;
use App\Models\Legacy\Title;
use App\Models\Legacy\Unit;
use App\Models\Legacy\User;
use Tests\LegacyTestCase;

/**
 * The legacy models map onto the real production schema, so the joins are on the natural keys
 * (staff_no, not id) and the fixtures use synthetic identities — never real staff data.
 */
class LegacyModelTest extends LegacyTestCase
{
    public function test_staff_resolve_their_unit_job_scale_and_title(): void
    {
        $unit = Unit::create(['long_name' => 'Department of Mathematics', 'short_name' => 'MATHS', 'level' => '3']);
        $job = Job::create(['title' => 'Senior Lecturer', 'type' => 'ACADEMIC', 'staff_group' => 'SM']);
        $scale = Scale::create(['grade' => 'S5', 'notch' => 3, 'notch_amount' => 4200.50, 'staff_group' => 'SM']);
        $title = Title::create(['name' => 'Professor', 'slug' => 'prof', 'title_weight' => 1]);

        $staff = Staff::create([
            'staff_no' => 900001,
            'fname' => 'Ama', 'mname' => 'Serwaa', 'lname' => 'Mensah',
            'staff_group' => 'SM', 'dob' => '1980-04-15',
            'unit_id' => $unit->id, 'job_id' => $job->id, 'scale_id' => $scale->id, 'title_id' => $title->id,
        ]);

        $this->assertSame('Ama Serwaa Mensah', $staff->fullName());
        $this->assertSame('Department of Mathematics', $staff->unit->long_name);
        $this->assertTrue($staff->job->isAcademic());
        $this->assertSame(4200.50, $staff->scale->notch_amount);
        $this->assertSame('Professor', $staff->titleRef->name);
        $this->assertInstanceOf(\Carbon\CarbonInterface::class, $staff->dob);
        $this->assertSame('1980-04-15', $staff->dob->format('Y-m-d'));
    }

    public function test_a_unit_finds_its_head_by_staff_number_not_id(): void
    {
        $head = Staff::create(['staff_no' => 900002, 'fname' => 'Kwesi', 'lname' => 'Owusu']);
        // A deliberately different id from the staff_no proves the join is on staff_no.
        $unit = Unit::create(['long_name' => 'Faculty of Science', 'level' => '2', 'unit_head' => 900002]);

        $this->assertNotSame($head->id, $head->staff_no);
        $this->assertSame('Kwesi Owusu', $unit->head->fullName());
        $this->assertTrue($head->headedUnits->contains($unit));
    }

    public function test_the_unit_tree_walks_parent_and_children(): void
    {
        $college = Unit::create(['long_name' => 'College of Science', 'level' => '1']);
        $faculty = Unit::create(['long_name' => 'Faculty of Physical Sciences', 'level' => '2', 'parent_id' => $college->id]);

        $this->assertSame('College of Science', $faculty->parent->long_name);
        $this->assertTrue($college->children->contains($faculty));
    }

    public function test_a_login_account_links_to_its_staff_by_staff_number(): void
    {
        $staff = Staff::create(['staff_no' => 900003, 'fname' => 'Efua', 'lname' => 'Danso']);
        $user = User::create(['staff_no' => 900003, 'username' => 'edanso', 'role' => '04', 'roles' => '04,08', 'active' => '1']);

        $this->assertSame('Efua Danso', $user->staff->fullName());
        $this->assertSame('edanso', $staff->account->username);
        $this->assertTrue($user->isActive());
        $this->assertSame(['04', '08'], $user->roleCodes());
    }

    public function test_relatives_and_leave_balances_join_on_staff_number(): void
    {
        $staff = Staff::create(['staff_no' => 900004, 'fname' => 'Yaw', 'lname' => 'Boateng']);

        StaffRelative::create(['staff_no' => 900004, 'fname' => 'Akua', 'lname' => 'Boateng', 'relation' => 'SPOUSE', 'active' => '1', 'kin' => '1']);
        StaffRelative::create(['staff_no' => 900004, 'fname' => 'Kofi', 'lname' => 'Boateng', 'relation' => 'CHILD', 'active' => '0']);
        LeaveBalance::create(['staff_no' => 900004, 'weight' => 22, 'year' => 2026, 'active' => '1']);

        $this->assertCount(2, $staff->relatives);
        $this->assertCount(1, $staff->relatives()->active()->get());
        $this->assertSame(22, $staff->leaveBalances()->forYear(2026)->first()->weight);
    }

    public function test_leave_type_active_scope_and_boolean_cast(): void
    {
        LeaveType::create(['title' => 'ANNUAL', 'active' => 1]);
        LeaveType::create(['title' => 'CASUAL', 'active' => 0]);

        $active = LeaveType::active()->get();

        $this->assertSame(['ANNUAL'], $active->pluck('title')->all());
        $this->assertIsBool($active->first()->active);
        $this->assertTrue($active->first()->active);
    }

    public function test_the_user_role_code_is_the_primary_key(): void
    {
        $role = \App\Models\Legacy\UserRole::create(['role' => '04', 'desc' => 'UNIT HEAD']);

        $this->assertSame('04', $role->getKey());
        $this->assertSame('UNIT HEAD', \App\Models\Legacy\UserRole::find('04')->desc);
    }
}
