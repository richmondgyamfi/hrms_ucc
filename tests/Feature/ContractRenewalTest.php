<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\ContractRenewal;
use App\Models\JobPosition;
use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContractRenewalTest extends TestCase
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
     * @return array{0: User, 1: Staff, 2: Contract}
     */
    private function contractStaff(int $expiresInMonths = 3, string $positionType = 'ACADEMIC'): array
    {
        $user = User::factory()->create(['role' => 'staff']);
        $staff = Staff::factory()->create(['user_id' => $user->id, 'employment_type' => 'Contract']);
        $staff->assignPosition(JobPosition::factory()->create(['type' => $positionType]));
        $contract = Contract::factory()->expiringInMonths($expiresInMonths)->create(['staff_id' => $staff->id]);

        return [$user, $staff, $contract];
    }

    public function test_contract_staff_near_expiry_can_apply(): void
    {
        [$user, $staff] = $this->contractStaff(expiresInMonths: 3);

        $this->actingAs($user)->post('/staff/contractrenewal', [
            'requested_term_years' => 2,
            'justification' => 'Strong performance.',
        ])->assertRedirect(route('staff.contractrenewal'));

        $this->assertDatabaseHas('contract_renewals', [
            'staff_id' => $staff->id,
            'requested_term_years' => 2,
            'status' => 'pending_hod',
            'academic' => true,
        ]);
    }

    public function test_permanent_staff_cannot_apply(): void
    {
        $user = User::factory()->create(['role' => 'staff']);
        $staff = Staff::factory()->create(['user_id' => $user->id, 'employment_type' => 'Permanent']);
        Contract::factory()->expiringInMonths(2)->create(['staff_id' => $staff->id]);

        $this->actingAs($user)->post('/staff/contractrenewal', ['requested_term_years' => 1])
            ->assertSessionHasErrors('requested_term_years');
        $this->assertDatabaseCount('contract_renewals', 0);
    }

    public function test_cannot_apply_when_contract_not_near_expiry(): void
    {
        $user = User::factory()->create(['role' => 'staff']);
        $staff = Staff::factory()->create(['user_id' => $user->id, 'employment_type' => 'Contract']);
        Contract::factory()->expiringInYears(3)->create(['staff_id' => $staff->id]);

        $this->actingAs($user)->post('/staff/contractrenewal', ['requested_term_years' => 1])
            ->assertSessionHasErrors('requested_term_years');
    }

    public function test_non_academic_renewal_routes_through_director_and_registrar(): void
    {
        [, $staff, $contract] = $this->contractStaff(positionType: 'NON-ACADEMIC');
        $renewal = ContractRenewal::factory()->nonAcademic()->create([
            'staff_id' => $staff->id,
            'contract_id' => $contract->id,
            'status' => 'pending_hod',
        ]);

        $this->actingAs($this->userWithRole('hod'))
            ->post(route('contract.action', $renewal), ['decision' => 'approve']);
        $this->assertSame('pending_director', $renewal->fresh()->status);

        $this->actingAs($this->userWithRole('director'))
            ->post(route('contract.action', $renewal), ['decision' => 'approve']);
        $this->assertSame('pending_registrar', $renewal->fresh()->status);
    }

    public function test_final_hr_approval_extends_contract(): void
    {
        [, $staff, $contract] = $this->contractStaff();
        $oldEnd = $contract->end_date->copy();
        $renewal = ContractRenewal::factory()->create([
            'staff_id' => $staff->id,
            'contract_id' => $contract->id,
            'academic' => true,
            'requested_term_years' => 2,
            'status' => 'pending_hr',
        ]);

        $this->actingAs($this->userWithRole('hr'))
            ->post(route('contract.action', $renewal), ['decision' => 'approve']);

        $this->assertTrue($renewal->fresh()->isApproved());
        $this->assertSame(Contract::STATUS_RENEWED, $contract->fresh()->status);
        $newContract = $staff->contracts()->where('status', Contract::STATUS_ACTIVE)->latest('id')->first();
        $this->assertSame($oldEnd->copy()->addYears(2)->toDateString(), $newContract->end_date->toDateString());
    }

    public function test_return_to_applicant_then_resubmit(): void
    {
        [$user, $staff, $contract] = $this->contractStaff();
        $renewal = ContractRenewal::factory()->create([
            'staff_id' => $staff->id,
            'contract_id' => $contract->id,
            'status' => 'pending_dean',
        ]);

        $this->actingAs($this->userWithRole('dean'))
            ->post(route('contract.action', $renewal), ['decision' => 'return_applicant', 'comment' => 'Add detail']);
        $this->assertTrue($renewal->fresh()->isReturned());

        $this->actingAs($user)
            ->post(route('staff.contractrenewal.resubmit', $renewal), ['justification' => 'Updated'])
            ->assertRedirect(route('staff.contractrenewal'));
        $this->assertSame('pending_dean', $renewal->fresh()->status);
    }

    public function test_hr_queue_renders(): void
    {
        [, $staff, $contract] = $this->contractStaff();
        ContractRenewal::factory()->create(['staff_id' => $staff->id, 'contract_id' => $contract->id, 'status' => 'pending_hr']);

        $this->actingAs($this->userWithRole('hr'))->get('/hrcontractapproval')
            ->assertOk()
            ->assertSee('HR Contract Renewal Approval');
    }

    public function test_guest_redirected(): void
    {
        $this->get('/staff/contractrenewal')->assertRedirect(route('login'));
    }
}
