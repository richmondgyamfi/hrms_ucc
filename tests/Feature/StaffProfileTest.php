<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\JobPosition;
use App\Models\Staff;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Concerns\BuildsOrgTree;
use Tests\TestCase;

class StaffProfileTest extends TestCase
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

    public function test_a_guest_cannot_see_a_profile(): void
    {
        $this->get('/staffprofile')->assertRedirect(route('login'));
    }

    public function test_a_user_with_no_staff_record_is_refused(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'staff']))
            ->get('/staffprofile')
            ->assertForbidden();
    }

    public function test_the_profile_shows_the_staff_details(): void
    {
        $user = $this->userWithRole('staff');
        $staff = Staff::factory()->inDepartment($this->tree['department'])->create([
            'user_id' => $user->id,
            'fname' => 'Ada',
            'lname' => 'Lovelace',
            'staff_no' => 'UCC/9001',
            'email' => 'ada@ucc.edu.gh',
            'phone' => '+233200000000',
            'employment_type' => 'Permanent',
            'hire_date' => '2019-03-01',
            'status' => 'Active',
        ]);
        $staff->assignPosition(JobPosition::factory()->create(['staff_group' => 'SM']));

        $this->actingAs($user)->get('/staffprofile')
            ->assertOk()
            ->assertSee('Ada Lovelace')
            ->assertSee('UCC/9001')
            ->assertSee('ada@ucc.edu.gh')
            ->assertSee('+233200000000')
            ->assertSee('Permanent')
            ->assertSee('Mathematics')
            ->assertSee('Senior Members')
            ->assertSee('01 Mar 2019');
    }

    public function test_the_profile_shows_the_current_position_and_time_in_rank(): void
    {
        [$user, $staff] = $this->staffIn($this->tree['department']);
        $position = JobPosition::factory()->create(['title' => 'Senior Lecturer', 'type' => 'ACADEMIC', 'staff_group' => 'SM']);
        $staff->assignPosition($position, Carbon::now()->subYears(4));

        $this->actingAs($user)->get('/staffprofile')
            ->assertOk()
            ->assertSee('Current Position')
            ->assertSee('Senior Lecturer')
            ->assertSee('Academic')
            ->assertSee('4 years in rank');
    }

    public function test_the_profile_lists_previously_held_positions(): void
    {
        [$user, $staff] = $this->staffIn($this->tree['department']);
        $staff->assignPosition(
            JobPosition::factory()->create(['title' => 'Lecturer']),
            Carbon::parse('2018-01-01'),
        );
        $staff->assignPosition(
            JobPosition::factory()->create(['title' => 'Senior Lecturer']),
            Carbon::parse('2023-01-01'),
        );

        $this->actingAs($user)->get('/staffprofile')
            ->assertOk()
            ->assertSee('Position History')
            ->assertSee('Lecturer')
            ->assertSee('01 Jan 2018');
    }

    public function test_the_profile_shows_the_spouse_children_wards_and_parents(): void
    {
        [$user, $staff] = $this->staffIn($this->tree['department']);

        foreach ([
            [Ward::RELATIONSHIP_SPOUSE, 'Akosua Mensah'],
            [Ward::RELATIONSHIP_CHILD, 'Kwame Mensah'],
            [Ward::RELATIONSHIP_WARD, 'Kojo Boateng'],
            [Ward::RELATIONSHIP_PARENT, 'Yaa Mensah'],
        ] as [$relationship, $name]) {
            Ward::factory()->verified()->numbered()->relationship($relationship)->create([
                'staff_id' => $staff->id,
                'full_name' => $name,
            ]);
        }

        $this->actingAs($user)->get('/staffprofile')
            ->assertOk()
            ->assertSee('Family &amp; Dependants', false)
            ->assertSeeInOrder(['Spouse', 'Akosua Mensah', 'Children', 'Kwame Mensah', 'Wards', 'Kojo Boateng', 'Parents', 'Yaa Mensah'])
            ->assertSee($staff->staff_no.'A');
    }

    public function test_a_rejected_registration_is_not_shown_as_a_dependant(): void
    {
        [$user, $staff] = $this->staffIn($this->tree['department']);
        Ward::factory()->rejected()->child()->create([
            'staff_id' => $staff->id,
            'full_name' => 'Rejected Person',
        ]);

        $this->actingAs($user)->get('/staffprofile')
            ->assertOk()
            ->assertDontSee('Rejected Person')
            ->assertSee('No dependants registered');
    }

    public function test_a_deceased_dependant_is_still_listed(): void
    {
        [$user, $staff] = $this->staffIn($this->tree['department']);
        Ward::factory()->verified()->numbered()->spouse()->deceased()->create([
            'staff_id' => $staff->id,
            'full_name' => 'Abena Mensah',
        ]);

        $this->actingAs($user)->get('/staffprofile')
            ->assertOk()
            ->assertSee('Abena Mensah')
            ->assertSee('Deceased');
    }

    public function test_the_profile_shows_the_reporting_line_from_the_org_tree(): void
    {
        [$user] = $this->staffIn($this->tree['department']);

        $this->actingAs($user)->get('/staffprofile')
            ->assertOk()
            ->assertSee('Reporting Line')
            ->assertSeeInOrder([
                $this->hod->staff->full_name,
                'Head of Department',
                $this->dean->staff->full_name,
                'Dean',
                $this->provost->staff->full_name,
                'Provost',
                'Human Resource',
            ]);
    }

    public function test_a_head_does_not_report_to_themselves(): void
    {
        // The HOD's own line starts at their Dean.
        $this->actingAs($this->hod)->get('/staffprofile')
            ->assertOk()
            ->assertSee('Reporting Line')
            ->assertSee($this->dean->staff->full_name)
            ->assertSee('Also heads')
            ->assertSee('Head of Department, Mathematics');
    }

    public function test_an_unappointed_head_is_flagged_in_the_reporting_line(): void
    {
        $bare = Department::factory()->college()->create(['name' => 'College of Health']);
        $faculty = Department::factory()->faculty()->under($bare)->create(['name' => 'Faculty of Nursing']);
        [$user] = $this->staffIn($faculty);

        $this->actingAs($user)->get('/staffprofile')
            ->assertOk()
            ->assertSee('Not appointed')
            ->assertSee('Skipped until HR appoints a head');
    }

    public function test_staff_with_no_unit_are_warned_they_cannot_submit_anything(): void
    {
        $user = $this->userWithRole('staff');
        $staff = Staff::factory()->create(['user_id' => $user->id, 'department_id' => null]);
        $staff->assignPosition(JobPosition::factory()->create());

        $this->actingAs($user)->get('/staffprofile')
            ->assertOk()
            ->assertSee('You are not attached to a unit')
            ->assertSee('nobody to route requests to');
    }

    public function test_the_profile_shows_a_current_contract_when_there_is_one(): void
    {
        [$user, $staff] = $this->staffIn($this->tree['department']);
        \App\Models\Contract::factory()->expiringInMonths(3)->create(['staff_id' => $staff->id]);

        $this->actingAs($user)->get('/staffprofile')
            ->assertOk()
            ->assertSee('Current Contract')
            ->assertSee('Expires');
    }

    public function test_a_staff_member_without_a_position_is_told_rather_than_shown_a_blank(): void
    {
        $user = $this->userWithRole('staff');
        Staff::factory()->inDepartment($this->tree['department'])->create(['user_id' => $user->id]);

        $this->actingAs($user)->get('/staffprofile')
            ->assertOk()
            ->assertSee('No position assigned');
    }
}
