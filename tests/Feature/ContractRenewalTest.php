<?php

namespace Tests\Feature;

use App\Models\ApprovalRouteRule;
use App\Models\ApproverDelegate;
use App\Models\Contract;
use App\Models\ContractRenewal;
use App\Models\Department;
use App\Models\JobPosition;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsOrgTree;
use Tests\TestCase;

class ContractRenewalTest extends TestCase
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

    /**
     * A contract staff member in the academic department, with a contract near expiry.
     *
     * @return array{0: User, 1: Staff, 2: Contract}
     */
    private function contractStaff(int $expiresInMonths = 3, string $positionType = 'ACADEMIC', ?Department $unit = null): array
    {
        $user = $this->userWithRole('staff');
        $staff = Staff::factory()
            ->inDepartment($unit ?? $this->tree['department'])
            ->create(['user_id' => $user->id, 'employment_type' => 'Contract']);
        $staff->assignPosition(JobPosition::factory()->create(['type' => $positionType]));
        $contract = Contract::factory()->expiringInMonths($expiresInMonths)->create(['staff_id' => $staff->id]);

        return [$user, $staff->fresh(), $contract];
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

        $renewal = ContractRenewal::where('staff_id', $staff->id)->firstOrFail();
        $this->assertSame(['hod', 'dean', 'provost', 'hr'], $renewal->stageChain());
        $this->assertTrue($renewal->isActionableBy($this->hod));
    }

    public function test_permanent_staff_cannot_apply(): void
    {
        $user = $this->userWithRole('staff');
        $staff = Staff::factory()->inDepartment($this->tree['department'])
            ->create(['user_id' => $user->id, 'employment_type' => 'Permanent']);
        Contract::factory()->expiringInMonths(2)->create(['staff_id' => $staff->id]);

        $this->actingAs($user)->post('/staff/contractrenewal', ['requested_term_years' => 1])
            ->assertSessionHasErrors('requested_term_years');
        $this->assertDatabaseCount('contract_renewals', 0);
    }

    public function test_cannot_apply_when_contract_not_near_expiry(): void
    {
        $user = $this->userWithRole('staff');
        $staff = Staff::factory()->inDepartment($this->tree['department'])
            ->create(['user_id' => $user->id, 'employment_type' => 'Contract']);
        Contract::factory()->expiringInYears(3)->create(['staff_id' => $staff->id]);

        $this->actingAs($user)->post('/staff/contractrenewal', ['requested_term_years' => 1])
            ->assertSessionHasErrors('requested_term_years');
    }

    public function test_staff_with_no_department_cannot_apply(): void
    {
        $user = $this->userWithRole('staff');
        $staff = Staff::factory()->create([
            'user_id' => $user->id,
            'employment_type' => 'Contract',
            'department_id' => null,
        ]);
        Contract::factory()->expiringInMonths(2)->create(['staff_id' => $staff->id]);

        $this->actingAs($user)->post('/staff/contractrenewal', ['requested_term_years' => 1])
            ->assertSessionHasErrors('requested_term_years');
        $this->assertDatabaseCount('contract_renewals', 0);
    }

    public function test_non_academic_renewal_goes_hod_director_then_hr(): void
    {
        $tree = $this->nonAcademicTree();
        $hod = $this->headOf($tree['department'], 'hod');
        $director = $this->headOf($tree['directorate'], 'director');
        $registrar = $this->headOf($tree['registry'], 'registrar');
        [, $staff, $contract] = $this->contractStaff(positionType: 'NON-ACADEMIC', unit: $tree['department']);

        $renewal = ContractRenewal::factory()->nonAcademic()->routed()->create([
            'staff_id' => $staff->id,
            'contract_id' => $contract->id,
        ]);

        $this->actingAs($hod)->post(route('contract.action', $renewal), ['decision' => 'approve']);
        $this->assertSame('pending_director', $renewal->fresh()->status);

        $this->actingAs($registrar)
            ->post(route('contract.action', $renewal), ['decision' => 'approve'])
            ->assertForbidden();

        $this->actingAs($director)->post(route('contract.action', $renewal), ['decision' => 'approve']);
        $this->assertSame('pending_hr', $renewal->fresh()->status);
    }

    public function test_hr_can_route_a_units_renewals_through_the_registrar(): void
    {
        $tree = $this->nonAcademicTree();
        $hod = $this->headOf($tree['department'], 'hod');
        $director = $this->headOf($tree['directorate'], 'director');
        $registrar = $this->headOf($tree['registry'], 'registrar');
        [, $staff, $contract] = $this->contractStaff(positionType: 'NON-ACADEMIC', unit: $tree['department']);

        ApprovalRouteRule::factory()
            ->forModule(ApprovalRouteRule::MODULE_CONTRACT)
            ->forDepartment($tree['department'])
            ->insertingAfter('registrar', 'director')
            ->create();

        $renewal = ContractRenewal::factory()->nonAcademic()->routed()->create([
            'staff_id' => $staff->id,
            'contract_id' => $contract->id,
        ]);

        $this->assertSame(['hod', 'director', 'registrar', 'hr'], $renewal->stageChain());

        $this->actingAs($hod)->post(route('contract.action', $renewal), ['decision' => 'approve']);
        $this->actingAs($director)->post(route('contract.action', $renewal), ['decision' => 'approve']);
        $this->assertSame('pending_registrar', $renewal->fresh()->status);
        $this->assertTrue($renewal->fresh()->isActionableBy($registrar));
    }

    public function test_final_hr_approval_extends_contract(): void
    {
        [, $staff, $contract] = $this->contractStaff();
        $oldEnd = $contract->end_date->copy();
        $renewal = ContractRenewal::factory()->routedAtStage('hr')->create([
            'staff_id' => $staff->id,
            'contract_id' => $contract->id,
            'requested_term_years' => 2,
        ]);

        $this->actingAs($this->userWithRole('hr'))
            ->post(route('contract.action', $renewal), ['decision' => 'approve']);

        $this->assertTrue($renewal->fresh()->isApproved());
        $this->assertSame(Contract::STATUS_RENEWED, $contract->fresh()->status);
        $newContract = $staff->contracts()->where('status', Contract::STATUS_ACTIVE)->latest('id')->first();
        $this->assertSame($oldEnd->copy()->addYears(2)->toDateString(), $newContract->end_date->toDateString());
    }

    public function test_an_approver_from_another_department_cannot_act(): void
    {
        [, $staff, $contract] = $this->contractStaff();
        $renewal = ContractRenewal::factory()->routed()->create([
            'staff_id' => $staff->id,
            'contract_id' => $contract->id,
        ]);
        $otherDepartment = Department::factory()->department()->under($this->tree['faculty'])->create();
        $otherHod = $this->headOf($otherDepartment, 'hod');

        $this->actingAs($otherHod)
            ->post(route('contract.action', $renewal), ['decision' => 'approve'])
            ->assertForbidden();
    }

    public function test_a_sub_approver_can_act_for_their_principal(): void
    {
        [, $staff, $contract] = $this->contractStaff();
        $renewal = ContractRenewal::factory()->routedAtStage('dean')->create([
            'staff_id' => $staff->id,
            'contract_id' => $contract->id,
        ]);
        $deputy = $this->userWithRole('staff');
        ApproverDelegate::factory()->create([
            'principal_user_id' => $this->dean->id,
            'delegate_user_id' => $deputy->id,
            'module' => ApprovalRouteRule::MODULE_CONTRACT,
        ]);

        $this->actingAs($deputy)->post(route('contract.action', $renewal), ['decision' => 'approve'])
            ->assertRedirect(route('contract.queue'));

        $this->assertSame('pending_provost', $renewal->fresh()->status);
        $this->assertSame(
            $deputy->id,
            $renewal->approvalSteps()->where('stage', 'dean')->first()->acted_by_user_id,
        );
    }

    public function test_return_to_applicant_then_resubmit(): void
    {
        [$user, $staff, $contract] = $this->contractStaff();
        $renewal = ContractRenewal::factory()->routedAtStage('dean')->create([
            'staff_id' => $staff->id,
            'contract_id' => $contract->id,
        ]);

        $this->actingAs($this->dean)
            ->post(route('contract.action', $renewal), ['decision' => 'return_applicant', 'comment' => 'Add detail']);
        $this->assertTrue($renewal->fresh()->isReturned());
        $this->assertFalse(
            $renewal->fresh()->isActionableBy($this->dean),
            'While it sits with the applicant it must leave the Dean‘s queue.',
        );

        $this->actingAs($user)
            ->post(route('staff.contractrenewal.resubmit', $renewal), ['justification' => 'Updated'])
            ->assertRedirect(route('staff.contractrenewal'));

        $this->assertSame('pending_dean', $renewal->fresh()->status);
        $this->assertTrue($renewal->fresh()->isActionableBy($this->dean));
    }

    public function test_queue_shows_only_renewals_awaiting_this_user(): void
    {
        [, $mineStaff, $mineContract] = $this->contractStaff();
        ContractRenewal::factory()->routed()->create(['staff_id' => $mineStaff->id, 'contract_id' => $mineContract->id]);

        [, $otherStaff, $otherContract] = $this->contractStaff();
        ContractRenewal::factory()->routedAtStage('provost')->create(['staff_id' => $otherStaff->id, 'contract_id' => $otherContract->id]);

        $this->actingAs($this->hod)->get(route('contract.queue'))
            ->assertOk()
            ->assertSee('Contract Renewal Approval')
            ->assertSee($mineStaff->staff_no)
            ->assertDontSee($otherStaff->staff_no);
    }

    public function test_stage_queue_aliases_still_resolve(): void
    {
        $this->actingAs($this->userWithRole('hr'))->get('/hrcontractapproval')
            ->assertOk()
            ->assertSee('Contract Renewal Approval');

        $this->actingAs($this->hod)->get('/hodcontractapproval')->assertOk();
    }

    public function test_guest_redirected(): void
    {
        $this->get('/staff/contractrenewal')->assertRedirect(route('login'));
    }
}
