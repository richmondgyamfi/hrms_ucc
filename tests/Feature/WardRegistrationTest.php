<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WardRegistrationTest extends TestCase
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

    /**
     * @return array{0: User, 1: Staff}
     */
    private function staffUser(): array
    {
        $user = User::factory()->create(['role' => 'staff']);
        $staff = Staff::factory()->create(['user_id' => $user->id, 'staff_no' => 'UCC/'.fake()->unique()->numerify('####')]);

        return [$user, $staff];
    }

    /**
     * @return \Illuminate\Testing\TestResponse
     */
    private function registerDependant(User $user, string $relationship, string $name = 'Dependant Name')
    {
        return $this->actingAs($user)->post('/staff/wardregistrationapplication', [
            'full_name' => $name,
            'date_of_birth' => '2015-05-10',
            'relationship' => $relationship,
            'gender' => 'male',
        ]);
    }

    public function test_staff_can_register_a_ward(): void
    {
        [$user, $staff] = $this->staffUser();

        $this->actingAs($user)->post('/staff/wardregistrationapplication', [
            'full_name' => 'Johnathan Doe Junior',
            'date_of_birth' => '2015-05-10',
            'relationship' => 'child',
            'gender' => 'male',
            'health_notes' => 'Mild asthma.',
        ])->assertRedirect(route('staff.wardregistrationlist'));

        $ward = Ward::where('staff_id', $staff->id)->firstOrFail();
        $this->assertSame('pending', $ward->status);
        $this->assertSame('child', $ward->relationship);
    }

    public function test_registration_validation(): void
    {
        [$user] = $this->staffUser();

        $this->actingAs($user)->post('/staff/wardregistrationapplication', [
            'full_name' => '',
            'date_of_birth' => now()->addYear()->toDateString(), // future
            'relationship' => 'cousin',
            'gender' => 'x',
        ])->assertSessionHasErrors(['full_name', 'date_of_birth', 'relationship', 'gender']);
    }

    public function test_staff_can_withdraw_pending_ward_but_not_verified(): void
    {
        [$user, $staff] = $this->staffUser();
        $pending = Ward::factory()->create(['staff_id' => $staff->id, 'status' => 'pending']);
        $verified = Ward::factory()->verified()->create(['staff_id' => $staff->id]);

        $this->actingAs($user)->delete(route('staff.ward.destroy', $pending))->assertRedirect();
        $this->assertModelMissing($pending);

        $this->actingAs($user)->delete(route('staff.ward.destroy', $verified))->assertStatus(422);
    }

    public function test_hr_can_verify_and_reject_wards(): void
    {
        [, $staff] = $this->staffUser();
        $ward = Ward::factory()->create(['staff_id' => $staff->id, 'status' => 'pending']);
        $hr = $this->userWithRole('hr');

        $this->actingAs($hr)->post(route('wardregistration.verify', $ward))->assertRedirect();
        $this->assertTrue($ward->fresh()->isVerified());
        $this->assertSame($hr->id, $ward->fresh()->verified_by);

        $ward2 = Ward::factory()->create(['staff_id' => $staff->id, 'status' => 'pending']);
        $this->actingAs($hr)->post(route('wardregistration.reject', $ward2), ['reason' => 'Illegible document']);
        $this->assertTrue($ward2->fresh()->isRejected());
        $this->assertSame('Illegible document', $ward2->fresh()->rejection_reason);
    }

    public function test_reject_requires_reason(): void
    {
        $ward = Ward::factory()->create(['staff_id' => Staff::factory()->create()->id]);

        $this->actingAs($this->userWithRole('hr'))->post(route('wardregistration.reject', $ward))
            ->assertSessionHasErrors('reason');
    }

    public function test_non_hr_cannot_access_verification(): void
    {
        Ward::factory()->create(['staff_id' => Staff::factory()->create()->id]);

        $this->actingAs($this->userWithRole('staff'))->get('/wardapproval')->assertForbidden();
    }

    public function test_hr_verification_queue_lists_pending(): void
    {
        Ward::factory()->create(['staff_id' => Staff::factory()->create()->id, 'full_name' => 'Pending Kid', 'status' => 'pending']);

        $this->actingAs($this->userWithRole('hr'))->get('/wardapproval')
            ->assertOk()
            ->assertSee('Pending Kid');
    }

    public function test_guest_redirected(): void
    {
        $this->get('/staff/wardregistrationlist')->assertRedirect(route('login'));
    }

    public function test_registering_assigns_the_dependant_number(): void
    {
        [$user, $staff] = $this->staffUser();

        $this->registerDependant($user, Ward::RELATIONSHIP_SPOUSE, 'Mary Doe');
        $this->registerDependant($user, Ward::RELATIONSHIP_CHILD, 'Junior Doe');

        $this->assertSame(
            $staff->staff_no.'A',
            Ward::where('full_name', 'Mary Doe')->value('dependant_no'),
        );
        $this->assertSame(
            $staff->staff_no.'B',
            Ward::where('full_name', 'Junior Doe')->value('dependant_no'),
        );
    }

    public function test_a_second_spouse_is_refused_while_the_first_is_alive(): void
    {
        [$user] = $this->staffUser();
        $this->registerDependant($user, Ward::RELATIONSHIP_SPOUSE, 'First Spouse');

        $this->registerDependant($user, Ward::RELATIONSHIP_SPOUSE, 'Second Spouse')
            ->assertSessionHasErrors('relationship');

        $this->assertDatabaseMissing('wards', ['full_name' => 'Second Spouse']);
    }

    public function test_a_fifth_biological_child_is_refused(): void
    {
        [$user, $staff] = $this->staffUser();

        for ($i = 1; $i <= 4; $i++) {
            $this->registerDependant($user, Ward::RELATIONSHIP_CHILD, "Child {$i}");
        }

        $this->registerDependant($user, Ward::RELATIONSHIP_CHILD, 'Child 5')
            ->assertSessionHasErrors('relationship');

        $this->assertSame(4, $staff->wards()->where('relationship', Ward::RELATIONSHIP_CHILD)->count());
    }

    public function test_a_third_ward_is_refused_but_children_are_unaffected(): void
    {
        [$user] = $this->staffUser();
        $this->registerDependant($user, Ward::RELATIONSHIP_WARD, 'Ward 1');
        $this->registerDependant($user, Ward::RELATIONSHIP_WARD, 'Ward 2');

        $this->registerDependant($user, Ward::RELATIONSHIP_WARD, 'Ward 3')
            ->assertSessionHasErrors('relationship');
        $this->registerDependant($user, Ward::RELATIONSHIP_CHILD, 'Child 1')
            ->assertSessionHasNoErrors();
    }

    public function test_parents_do_not_use_up_child_or_ward_slots(): void
    {
        [$user, $staff] = $this->staffUser();

        for ($i = 1; $i <= 3; $i++) {
            $this->registerDependant($user, Ward::RELATIONSHIP_PARENT, "Parent {$i}")->assertSessionHasNoErrors();
        }

        $this->registerDependant($user, Ward::RELATIONSHIP_CHILD, 'Child 1')->assertSessionHasNoErrors();
        $this->assertSame(4, $staff->wards()->count());
    }

    public function test_hr_records_a_death_which_lets_the_staff_register_another_spouse(): void
    {
        [$user, $staff] = $this->staffUser();
        $this->registerDependant($user, Ward::RELATIONSHIP_SPOUSE, 'First Spouse');
        $first = Ward::where('full_name', 'First Spouse')->firstOrFail();

        $this->actingAs($this->userWithRole('hr'))
            ->post(route('wardregistration.deceased', $first), ['deceased_on' => '2026-02-01'])
            ->assertRedirect();

        $this->assertNotNull($first->fresh()->deceased_on);

        $this->registerDependant($user, Ward::RELATIONSHIP_SPOUSE, 'Second Spouse')->assertSessionHasNoErrors();

        $this->assertSame($staff->staff_no.'AA', Ward::where('full_name', 'Second Spouse')->value('dependant_no'));
        $this->assertSame($staff->staff_no.'A', $first->fresh()->dependant_no);
    }

    public function test_a_death_cannot_be_recorded_before_the_dependant_was_born(): void
    {
        [$user] = $this->staffUser();
        $this->registerDependant($user, Ward::RELATIONSHIP_CHILD, 'Junior');
        $ward = Ward::where('full_name', 'Junior')->firstOrFail();

        $this->actingAs($this->userWithRole('hr'))
            ->post(route('wardregistration.deceased', $ward), ['deceased_on' => '2010-01-01'])
            ->assertSessionHasErrors('deceased_on');
    }

    public function test_a_death_cannot_be_recorded_twice(): void
    {
        $ward = Ward::factory()->verified()->deceased()->create(['staff_id' => Staff::factory()->create()->id]);

        $this->actingAs($this->userWithRole('hr'))
            ->post(route('wardregistration.deceased', $ward), ['deceased_on' => '2026-02-01'])
            ->assertStatus(422);
    }

    public function test_only_hr_can_record_a_death(): void
    {
        [$user, $staff] = $this->staffUser();
        $ward = Ward::factory()->verified()->create(['staff_id' => $staff->id]);

        $this->actingAs($user)
            ->post(route('wardregistration.deceased', $ward), ['deceased_on' => '2026-02-01'])
            ->assertForbidden();
    }

    public function test_a_chit_prints_once_the_registration_is_verified(): void
    {
        [$user, $staff] = $this->staffUser();
        $this->registerDependant($user, Ward::RELATIONSHIP_CHILD, 'Junior Doe');
        $ward = Ward::where('full_name', 'Junior Doe')->firstOrFail();

        // Not yet verified.
        $this->actingAs($user)->get(route('staff.ward.chit', $ward))->assertStatus(422);

        $this->actingAs($this->userWithRole('hr'))->post(route('wardregistration.verify', $ward));

        $this->actingAs($user)->get(route('staff.ward.chit', $ward))
            ->assertOk()
            ->assertSee('Dependant Chit')
            ->assertSee($staff->staff_no.'B')
            ->assertSee('Junior Doe')
            ->assertSee('hospital services');
    }

    public function test_hr_can_print_the_same_chit(): void
    {
        [, $staff] = $this->staffUser();
        $ward = Ward::factory()->verified()->child()->numbered()->create([
            'staff_id' => $staff->id,
            'full_name' => 'Junior Doe',
        ]);

        $this->actingAs($this->userWithRole('hr'))->get(route('wardregistration.chit', $ward))
            ->assertOk()
            ->assertSee('Junior Doe');
    }

    public function test_a_deceased_dependants_chit_no_longer_prints(): void
    {
        [$user, $staff] = $this->staffUser();
        $ward = Ward::factory()->verified()->child()->numbered()->deceased()->create(['staff_id' => $staff->id]);

        $this->actingAs($user)->get(route('staff.ward.chit', $ward))->assertStatus(422);
    }

    public function test_a_staff_member_cannot_print_another_staffs_chit(): void
    {
        [$user] = $this->staffUser();
        $other = Ward::factory()->verified()->child()->numbered()->create([
            'staff_id' => Staff::factory()->create()->id,
        ]);

        $this->actingAs($user)->get(route('staff.ward.chit', $other))->assertForbidden();
    }

    public function test_the_register_shows_hr_the_whole_family(): void
    {
        [$user, $staff] = $this->staffUser();
        $this->registerDependant($user, Ward::RELATIONSHIP_SPOUSE, 'Mary Doe');
        $this->registerDependant($user, Ward::RELATIONSHIP_CHILD, 'Junior Doe');

        $this->actingAs($this->userWithRole('hr'))->get(route('wardregistration.register', $staff))
            ->assertOk()
            ->assertSee('Mary Doe')
            ->assertSee('Junior Doe')
            ->assertSee($staff->staff_no.'A')
            ->assertSee($staff->staff_no.'B');
    }

    public function test_the_registration_form_renders_and_marks_exhausted_relationships(): void
    {
        [$user] = $this->staffUser();
        $this->registerDependant($user, Ward::RELATIONSHIP_SPOUSE, 'Only Spouse');

        $this->actingAs($user)->get('/staff/wardregistrationapplication')
            ->assertOk()
            ->assertSee('Register a Dependant')
            ->assertSee('Biological Child')
            // The spouse slot is used, so that option is offered but not selectable.
            ->assertSee('no slots left');
    }

    public function test_the_dependant_list_shows_remaining_slots(): void
    {
        [$user] = $this->staffUser();
        $this->registerDependant($user, Ward::RELATIONSHIP_CHILD, 'Child 1');

        $this->actingAs($user)->get('/staff/wardregistrationlist')
            ->assertOk()
            ->assertSee('Biological children')
            ->assertSee('1/4')
            ->assertSee('3 slots remaining');
    }
}
