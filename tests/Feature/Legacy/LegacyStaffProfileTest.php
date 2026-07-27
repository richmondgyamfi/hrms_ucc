<?php

namespace Tests\Feature\Legacy;

use App\Models\Legacy\Job;
use App\Models\Legacy\LeaveBalance;
use App\Models\Legacy\Staff;
use App\Models\Legacy\StaffRelative;
use App\Models\Legacy\Unit;
use App\Models\Legacy\User;
use Tests\LegacyTestCase;

/**
 * A staff member's self-service view of their own record. Open to any signed-in user (not only
 * HR). Fixtures are synthetic — never real staff.
 */
class LegacyStaffProfileTest extends LegacyTestCase
{
    /**
     * A signed-in unit-staff (role 03) account with a linked staff record. bcrypt password so the
     * force-reset middleware doesn't intercept.
     */
    private function signedInStaff(array $staffOverrides = []): Staff
    {
        $no = 950000 + random_int(1, 49999);

        User::create([
            'staff_no' => $no, 'username' => (string) $no,
            'password' => password_hash('secret', PASSWORD_BCRYPT),
            'active' => '1', 'role' => User::ROLE_UNIT_STAFF,
        ]);

        $staff = Staff::create(array_merge(['staff_no' => $no, 'fname' => 'Adwoa', 'lname' => 'Owusu'], $staffOverrides));

        $this->be(User::where('staff_no', $no)->first(), 'web');

        return $staff;
    }

    public function test_a_guest_is_sent_to_login(): void
    {
        $this->get(route('legacy.profile'))->assertRedirect(route('login'));
    }

    public function test_a_regular_staff_member_can_see_their_own_profile(): void
    {
        $this->signedInStaff(['fname' => 'Adwoa', 'lname' => 'Owusu', 'email' => 'adwoa@ucc.edu.gh', 'ssnit' => 'C123456']);

        $this->get(route('legacy.profile'))
            ->assertOk()
            ->assertSee('My Profile')
            ->assertSee('Adwoa Owusu')
            ->assertSee('adwoa@ucc.edu.gh')
            ->assertSee('C123456'); // a staff member may see their own SSNIT
    }

    public function test_the_profile_shows_placement_relatives_and_leave_balance(): void
    {
        $unit = Unit::create(['long_name' => 'Department of Chemistry', 'level' => '3']);
        $job = Job::create(['title' => 'Lecturer', 'type' => 'ACADEMIC', 'staff_group' => 'SM']);
        $staff = $this->signedInStaff(['unit_id' => $unit->id, 'job_id' => $job->id, 'staff_group' => 'SM']);

        StaffRelative::create(['staff_no' => $staff->staff_no, 'fname' => 'Kwame', 'lname' => 'Owusu', 'relation' => 'CHILD', 'active' => '1']);
        LeaveBalance::create(['staff_no' => $staff->staff_no, 'weight' => 22, 'year' => now()->year, 'active' => '1']);

        $this->get(route('legacy.profile'))
            ->assertOk()
            ->assertSee('Department of Chemistry')
            ->assertSee('Lecturer')
            ->assertSee('Kwame Owusu')
            ->assertSee('22'); // leave balance days for the current year
    }

    public function test_only_the_current_years_leave_balance_is_shown(): void
    {
        $staff = $this->signedInStaff();
        LeaveBalance::create(['staff_no' => $staff->staff_no, 'weight' => 30, 'year' => now()->year - 1, 'active' => '1']);

        // No current-year row, so the section reports none rather than last year's 30.
        $this->get(route('legacy.profile'))
            ->assertOk()
            ->assertSee('No balance recorded');
    }

    public function test_a_staff_member_does_not_see_another_persons_record(): void
    {
        $other = Staff::create(['staff_no' => 959001, 'fname' => 'Someone', 'lname' => 'Else', 'ssnit' => 'OTHERSSN']);
        $this->signedInStaff(['fname' => 'Adwoa', 'lname' => 'Owusu']);

        $this->get(route('legacy.profile'))
            ->assertOk()
            ->assertSee('Adwoa Owusu')
            ->assertDontSee('OTHERSSN');
    }

    public function test_an_account_with_no_staff_record_is_told_to_contact_hr(): void
    {
        $no = 958000;
        User::create([
            'staff_no' => $no, 'username' => (string) $no,
            'password' => password_hash('secret', PASSWORD_BCRYPT), 'active' => '1', 'role' => User::ROLE_UNIT_STAFF,
        ]);
        $this->be(User::where('staff_no', $no)->first(), 'web');

        $this->get(route('legacy.profile'))
            ->assertOk()
            ->assertSee('not linked to a staff record');
    }
}
