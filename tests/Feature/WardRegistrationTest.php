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
        $staff = Staff::factory()->create(['user_id' => $user->id]);

        return [$user, $staff];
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
}
