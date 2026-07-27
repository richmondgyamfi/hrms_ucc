<?php

namespace Tests\Feature\Legacy;

use App\Models\Legacy\Job;
use App\Models\Legacy\Staff;
use App\Models\Legacy\StaffRelative;
use App\Models\Legacy\Unit;
use App\Models\Legacy\User;
use Tests\LegacyTestCase;

/**
 * The HR staff directory over the legacy `staff` table. Fixtures are synthetic — never real staff.
 */
class LegacyStaffDirectoryTest extends LegacyTestCase
{
    private function actor(string $role = User::ROLE_HR_ADMIN): User
    {
        $no = 930000 + random_int(1, 69999);

        // A bcrypt password, so the force-reset middleware doesn't bounce the actor mid-test.
        return User::create([
            'staff_no' => $no, 'username' => (string) $no,
            'password' => password_hash('secret', PASSWORD_BCRYPT),
            'active' => '1', 'role' => $role,
        ]);
    }

    private function staff(array $overrides = []): Staff
    {
        return Staff::create(array_merge([
            'staff_no' => 940000 + random_int(1, 59999),
            'fname' => 'Ama', 'lname' => 'Mensah', 'staff_group' => 'SS',
        ], $overrides));
    }

    public function test_a_guest_is_sent_to_login(): void
    {
        $this->get(route('legacy.staff.index'))->assertRedirect(route('login'));
    }

    public function test_a_non_hr_user_is_forbidden(): void
    {
        $this->actingAs($this->actor(User::ROLE_UNIT_STAFF), 'web')
            ->get(route('legacy.staff.index'))
            ->assertForbidden();
    }

    public function test_hr_staff_can_list_the_directory(): void
    {
        $this->staff(['fname' => 'Kwabena', 'lname' => 'Osei']);

        $this->actingAs($this->actor(), 'web')
            ->get(route('legacy.staff.index'))
            ->assertOk()
            ->assertSee('Staff Directory')
            ->assertSee('Kwabena Osei');
    }

    public function test_a_super_admin_also_has_access(): void
    {
        $this->actingAs($this->actor(User::ROLE_SUPER_ADMIN), 'web')
            ->get(route('legacy.staff.index'))
            ->assertOk();
    }

    public function test_the_directory_can_be_searched_by_name_number_and_unit(): void
    {
        $unit = Unit::create(['long_name' => 'Directorate of Finance', 'level' => '1']);
        $target = $this->staff(['staff_no' => 945001, 'fname' => 'Yaa', 'lname' => 'Boateng', 'unit_id' => $unit->id]);
        $other = $this->staff(['staff_no' => 945002, 'fname' => 'Kojo', 'lname' => 'Antwi']);
        $actor = $this->actor();

        $this->actingAs($actor, 'web')->get(route('legacy.staff.index', ['search' => 'Boateng']))
            ->assertOk()->assertSee('Yaa Boateng')->assertDontSee('Kojo Antwi');

        $this->actingAs($actor, 'web')->get(route('legacy.staff.index', ['search' => '945001']))
            ->assertOk()->assertSee('Yaa Boateng')->assertDontSee('Kojo Antwi');

        $this->actingAs($actor, 'web')->get(route('legacy.staff.index', ['search' => 'Directorate of Finance']))
            ->assertOk()->assertSee('Yaa Boateng')->assertDontSee('Kojo Antwi');
    }

    public function test_deleted_staff_are_excluded(): void
    {
        $this->staff(['fname' => 'Live', 'lname' => 'Person', 'flag_delete' => 0]);
        $this->staff(['fname' => 'Gone', 'lname' => 'Person', 'flag_delete' => 1]);

        $this->actingAs($this->actor(), 'web')->get(route('legacy.staff.index'))
            ->assertOk()
            ->assertSee('Live Person')
            ->assertDontSee('Gone Person');
    }

    public function test_a_staff_record_shows_placement_and_relatives(): void
    {
        $unit = Unit::create(['long_name' => 'Department of Physics', 'level' => '3']);
        $job = Job::create(['title' => 'Senior Lecturer', 'type' => 'ACADEMIC', 'staff_group' => 'SM']);
        $member = $this->staff(['fname' => 'Efua', 'lname' => 'Danso', 'unit_id' => $unit->id, 'job_id' => $job->id, 'email' => 'efua@ucc.edu.gh']);
        StaffRelative::create(['staff_no' => $member->staff_no, 'fname' => 'Kofi', 'lname' => 'Danso', 'relation' => 'CHILD', 'active' => '1']);

        $this->actingAs($this->actor(), 'web')->get(route('legacy.staff.show', $member))
            ->assertOk()
            ->assertSee('Efua Danso')
            ->assertSee('Department of Physics')
            ->assertSee('Senior Lecturer')
            ->assertSee('Kofi Danso');
    }
}
