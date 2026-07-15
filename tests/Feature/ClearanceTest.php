<?php

namespace Tests\Feature;

use App\Models\Clearance;
use App\Models\ClearanceUnit;
use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClearanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
        $this->seed(\Database\Seeders\ClearanceUnitSeeder::class);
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

    public function test_staff_can_initiate_clearance_and_items_are_created(): void
    {
        [$user, $staff] = $this->staffUser();

        $this->actingAs($user)->post('/staff/staffclearance', [
            'type' => 'resignation',
            'reason' => 'Relocating abroad.',
            'forwarding_address' => 'Accra',
        ])->assertRedirect(route('staff.staffclearance'));

        $clearance = $staff->clearances()->firstOrFail();
        $this->assertSame(ClearanceUnit::where('active', true)->count(), $clearance->items()->count());
    }

    public function test_cannot_have_two_active_clearances(): void
    {
        [$user, $staff] = $this->staffUser();
        Clearance::factory()->create(['staff_id' => $staff->id, 'status' => Clearance::STATUS_IN_PROGRESS]);

        $this->actingAs($user)->post('/staff/staffclearance', ['type' => 'transfer'])
            ->assertSessionHasErrors('type');
    }

    public function test_library_officer_only_sees_library_items(): void
    {
        [, $staff] = $this->staffUser();
        $clearance = Clearance::factory()->create(['staff_id' => $staff->id]);
        $clearance->seedItems();

        $this->actingAs($this->userWithRole('library'))->get('/hrclearance')
            ->assertOk()
            ->assertSee('University Library')
            ->assertDontSee('ICT Directorate');
    }

    public function test_unit_can_clear_and_flag_items(): void
    {
        [, $staff] = $this->staffUser();
        $clearance = Clearance::factory()->create(['staff_id' => $staff->id]);
        $clearance->seedItems();
        $libraryItem = $clearance->items()->whereHas('unit', fn ($q) => $q->where('clearing_role', 'library'))->firstOrFail();

        // Wrong role cannot act.
        $this->actingAs($this->userWithRole('it'))->post(route('clearance.item.clear', $libraryItem))->assertForbidden();

        // Library flags then clears.
        $this->actingAs($this->userWithRole('library'))->post(route('clearance.item.flag', $libraryItem), ['note' => 'Books outstanding']);
        $this->assertTrue($libraryItem->fresh()->isFlagged());

        $this->actingAs($this->userWithRole('library'))->post(route('clearance.item.clear', $libraryItem));
        $this->assertTrue($libraryItem->fresh()->isCleared());
    }

    public function test_all_units_clear_completes_and_certificate_downloadable(): void
    {
        [$staffUserOwner, $staff] = $this->staffUser();
        $clearance = Clearance::factory()->create(['staff_id' => $staff->id]);
        $clearance->seedItems();

        foreach ($clearance->items as $item) {
            $role = $item->unit->clearing_role;
            $this->actingAs($this->userWithRole($role))->post(route('clearance.item.clear', $item));
        }

        $clearance->refresh();
        $this->assertTrue($clearance->isCompleted());

        // Owner can view the certificate.
        $this->actingAs($staffUserOwner)->get(route('staff.staffclearance.certificate', $clearance))
            ->assertOk()
            ->assertSee($clearance->certificate_no);
    }

    public function test_certificate_not_available_before_completion(): void
    {
        [$user, $staff] = $this->staffUser();
        $clearance = Clearance::factory()->create(['staff_id' => $staff->id, 'status' => Clearance::STATUS_IN_PROGRESS]);

        $this->actingAs($user)->get(route('staff.staffclearance.certificate', $clearance))->assertNotFound();
    }

    public function test_guest_redirected(): void
    {
        $this->get('/staff/staffclearance')->assertRedirect(route('login'));
    }
}
