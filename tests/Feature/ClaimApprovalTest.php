<?php

namespace Tests\Feature;

use App\Models\ApprovalRouteRule;
use App\Models\ApproverDelegate;
use App\Models\Department;
use App\Models\PartTimeClaim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsOrgTree;
use Tests\TestCase;

class ClaimApprovalTest extends TestCase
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

    private function claim(string $stage = 'hod'): PartTimeClaim
    {
        [, $staff] = $this->staffIn($this->tree['department']);

        return PartTimeClaim::factory()
            ->routedAtStage($stage)
            ->create(['staff_id' => $staff->id, 'total_amount' => 1600]);
    }

    public function test_full_chain_hod_dean_provost_provc_finance_pays(): void
    {
        $claim = $this->claim('hod');
        $provc = $this->userWithRole('provc');
        $finance = $this->userWithRole('finance');

        $walk = [
            [$this->hod, 'pending_dean'],
            [$this->dean, 'pending_provost'],
            [$this->provost, 'pending_provc'],
            [$provc, 'pending_finance'],
            [$finance, PartTimeClaim::STATUS_PAID],
        ];

        foreach ($walk as [$approver, $expected]) {
            $this->actingAs($approver)
                ->post(route('claim.action', $claim), ['decision' => 'approve'])
                ->assertRedirect(route('claim.queue'));

            $this->assertSame($expected, $claim->fresh()->status);
        }

        $fresh = $claim->fresh();
        $this->assertTrue($fresh->isPaid());
        $this->assertSame($finance->id, $fresh->paid_by);
        $this->assertNotNull($fresh->paid_at);
    }

    public function test_non_academic_claim_reaches_finance_via_the_director(): void
    {
        $tree = $this->nonAcademicTree();
        $hod = $this->headOf($tree['department'], 'hod');
        $director = $this->headOf($tree['directorate'], 'director');
        [, $staff] = $this->staffIn($tree['department']);
        $claim = PartTimeClaim::factory()->routed()->create(['staff_id' => $staff->id]);

        $this->actingAs($hod)->post(route('claim.action', $claim), ['decision' => 'approve']);
        $this->assertSame('pending_director', $claim->fresh()->status);

        $this->actingAs($this->provost)
            ->post(route('claim.action', $claim), ['decision' => 'approve'])
            ->assertForbidden();

        $this->actingAs($director)->post(route('claim.action', $claim), ['decision' => 'approve']);
        $this->assertSame('pending_provc', $claim->fresh()->status, 'A non-academic claim clears the Pro-VC too.');

        $this->actingAs($this->userWithRole('provc'))
            ->post(route('claim.action', $claim), ['decision' => 'approve']);
        $this->assertSame('pending_finance', $claim->fresh()->status);

        $this->actingAs($this->userWithRole('finance'))
            ->post(route('claim.action', $claim), ['decision' => 'approve']);
        $this->assertTrue($claim->fresh()->isPaid());
    }

    public function test_the_provc_clears_a_claim_before_finance_can_pay_it(): void
    {
        $claim = $this->claim('provc');

        // Finance cannot reach past the Pro-VC to authorise payment early.
        $this->actingAs($this->userWithRole('finance'))
            ->post(route('claim.action', $claim), ['decision' => 'approve'])
            ->assertForbidden();
        $this->assertFalse($claim->fresh()->isPaid());

        $this->actingAs($this->userWithRole('provc'))
            ->post(route('claim.action', $claim), ['decision' => 'approve']);

        $fresh = $claim->fresh();
        $this->assertSame('pending_finance', $fresh->status);
        $this->assertFalse($fresh->isPaid(), 'Clearing the Pro-VC stage is not payment.');
    }

    public function test_the_provc_can_reject_a_claim_outright(): void
    {
        $claim = $this->claim('provc');

        $this->actingAs($this->userWithRole('provc'))
            ->post(route('claim.action', $claim), ['decision' => 'reject', 'comment' => 'Outside budget']);

        $this->assertTrue($claim->fresh()->isRejected());
        $this->assertNull($claim->fresh()->paid_at);
    }

    public function test_a_provc_cannot_act_on_another_modules_application(): void
    {
        // The role is new, so confirm it grants nothing beyond claims.
        $tree = $this->tree;
        [, $staff] = $this->staffIn($tree['department']);
        $leave = \App\Models\LeaveApplication::factory()->create([
            'staff_id' => $staff->id,
            'leave_type_id' => \App\Models\LeaveType::factory()->create()->id,
        ]);
        $leave->buildApprovalChain();

        $this->actingAs($this->userWithRole('provc'))
            ->post(route('leave.action', $leave), ['decision' => 'approve'])
            ->assertForbidden();
    }

    public function test_an_approver_from_another_department_cannot_action(): void
    {
        $claim = $this->claim('hod');
        $otherDepartment = Department::factory()->department()->under($this->tree['faculty'])->create();
        $otherHod = $this->headOf($otherDepartment, 'hod');

        $this->actingAs($otherHod)
            ->post(route('claim.action', $claim), ['decision' => 'approve'])
            ->assertForbidden();
    }

    public function test_an_approver_further_down_the_chain_cannot_act_early(): void
    {
        $claim = $this->claim('hod');

        $this->actingAs($this->provost)
            ->post(route('claim.action', $claim), ['decision' => 'approve'])
            ->assertForbidden();
    }

    public function test_a_sub_approver_can_authorise_payment_for_finance(): void
    {
        $claim = $this->claim('finance');
        $finance = $this->userWithRole('finance');
        $deputy = $this->userWithRole('staff');
        ApproverDelegate::factory()->create([
            'principal_user_id' => $finance->id,
            'delegate_user_id' => $deputy->id,
            'module' => ApprovalRouteRule::MODULE_CLAIM,
        ]);

        /**
         * Finance names nobody on the step, so the deputy can only reach it by inheriting
         * their principal's role.
         */
        $this->actingAs($deputy)
            ->post(route('claim.action', $claim), ['decision' => 'approve'])
            ->assertRedirect(route('claim.queue'));

        $fresh = $claim->fresh();
        $this->assertTrue($fresh->isPaid());
        $this->assertSame($deputy->id, $fresh->paid_by, 'Payment is recorded against whoever actually authorised it.');
    }

    public function test_a_stranger_still_cannot_authorise_payment(): void
    {
        $claim = $this->claim('finance');

        $this->actingAs($this->userWithRole('staff'))
            ->post(route('claim.action', $claim), ['decision' => 'approve'])
            ->assertForbidden();
    }

    public function test_a_sub_approver_for_another_module_cannot_authorise_payment(): void
    {
        $claim = $this->claim('finance');
        $finance = $this->userWithRole('finance');
        $deputy = $this->userWithRole('staff');
        ApproverDelegate::factory()->create([
            'principal_user_id' => $finance->id,
            'delegate_user_id' => $deputy->id,
            'module' => ApprovalRouteRule::MODULE_LEAVE,
        ]);

        $this->actingAs($deputy)
            ->post(route('claim.action', $claim), ['decision' => 'approve'])
            ->assertForbidden();
    }

    public function test_hr_can_pin_a_specific_approver_for_a_departments_claims(): void
    {
        $pinnedDean = $this->userWithRole('dean');
        ApprovalRouteRule::factory()
            ->forModule(ApprovalRouteRule::MODULE_CLAIM)
            ->forDepartment($this->tree['department'])
            ->replacing('dean', $pinnedDean)
            ->create();

        $claim = $this->claim('dean');

        $this->actingAs($this->dean)
            ->post(route('claim.action', $claim), ['decision' => 'approve'])
            ->assertForbidden();

        $this->actingAs($pinnedDean)->post(route('claim.action', $claim), ['decision' => 'approve']);
        $this->assertSame('pending_provost', $claim->fresh()->status);
    }

    public function test_an_inserted_approver_lands_before_the_provc_not_between_it_and_finance(): void
    {
        // The anchor is absent from a non-academic chain, so the rule has nowhere obvious to go.
        $tree = $this->nonAcademicTree();
        $this->headOf($tree['department'], 'hod');
        $this->headOf($tree['directorate'], 'director');
        [, $staff] = $this->staffIn($tree['department']);

        ApprovalRouteRule::factory()
            ->forModule(ApprovalRouteRule::MODULE_CLAIM)
            ->forDepartment($tree['department'])
            ->insertingAfter('registrar', 'dean')
            ->create();

        $claim = PartTimeClaim::factory()->routed()->create(['staff_id' => $staff->id]);

        $this->assertSame(
            ['hod', 'director', 'registrar', 'provc', 'finance'],
            $claim->stageChain(),
            'Finance must stay last so payment is never authorised before an approver has seen it.',
        );
    }

    public function test_hr_can_pin_a_particular_provc(): void
    {
        $namedProvc = $this->userWithRole('provc');
        ApprovalRouteRule::factory()
            ->forModule(ApprovalRouteRule::MODULE_CLAIM)
            ->forDepartment($this->tree['department'])
            ->replacing('provc', $namedProvc)
            ->create();

        $claim = $this->claim('provc');

        $this->assertSame(
            ['hod', 'dean', 'provost', 'provc', 'finance'],
            $claim->stageChain(),
            'Pinning an approver must not duplicate the stage.',
        );

        // Another Pro-VC no longer qualifies, because the step now names someone.
        $this->actingAs($this->userWithRole('provc'))
            ->post(route('claim.action', $claim), ['decision' => 'approve'])
            ->assertForbidden();

        $this->actingAs($namedProvc)->post(route('claim.action', $claim), ['decision' => 'approve']);
        $this->assertSame('pending_finance', $claim->fresh()->status);
    }

    public function test_reject_requires_comment_and_is_terminal(): void
    {
        $claim = $this->claim('dean');

        $this->actingAs($this->dean)
            ->post(route('claim.action', $claim), ['decision' => 'reject'])
            ->assertSessionHasErrors('comment');

        $this->actingAs($this->dean)
            ->post(route('claim.action', $claim), ['decision' => 'reject', 'comment' => 'Over cap']);
        $this->assertTrue($claim->fresh()->isRejected());
    }

    public function test_queue_shows_only_claims_awaiting_this_user(): void
    {
        $mine = $this->claim('hod');
        $notMine = $this->claim('provost');

        $this->actingAs($this->hod)->get(route('claim.queue'))
            ->assertOk()
            ->assertSee('Claim Approval')
            ->assertSee($mine->staff->staff_no)
            ->assertDontSee($notMine->staff->staff_no);
    }

    public function test_stage_queue_aliases_still_resolve(): void
    {
        $this->claim('finance');

        $this->actingAs($this->userWithRole('finance'))->get('/financeclaimapproval')
            ->assertOk()
            ->assertSee('Claim Approval');

        $this->actingAs($this->hod)->get('/hodclaimapproval')->assertOk();
    }
}
