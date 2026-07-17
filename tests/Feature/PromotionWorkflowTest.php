<?php

namespace Tests\Feature;

use App\Mail\PromotionAssessorInvitation;
use App\Models\ApprovalRouteRule;
use App\Models\ApproverDelegate;
use App\Models\Department;
use App\Models\JobPosition;
use App\Models\PromotionApplication;
use App\Models\PromotionAssessor;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\BuildsOrgTree;
use Tests\TestCase;

class PromotionWorkflowTest extends TestCase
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
     * An application from the academic department, wound forward to the given stage.
     */
    private function application(string $stage = 'hod'): PromotionApplication
    {
        [, $staff] = $this->staffIn($this->tree['department']);

        return PromotionApplication::factory()
            ->routedAtStage($stage)
            ->create([
                'staff_id' => $staff->id,
                'target_job_position_id' => JobPosition::factory()->seniorMember()->create()->id,
            ]);
    }

    public function test_each_approver_in_the_chain_can_approve_and_advance(): void
    {
        $app = $this->application('hod');
        $hr = $this->userWithRole('hr');

        $walk = [
            [$this->hod, 'pending_dean'],
            [$this->dean, 'pending_provost'],
            [$this->provost, 'pending_hr'],
            [$hr, PromotionApplication::STATUS_APPROVED],
        ];

        foreach ($walk as [$approver, $expected]) {
            $this->actingAs($approver)
                ->post(route('promotion.action', $app), ['decision' => 'approve'])
                ->assertRedirect(route('promotion.queue'));

            $this->assertSame($expected, $app->fresh()->status);
        }
    }

    public function test_non_academic_chain_stops_at_the_director(): void
    {
        $tree = $this->nonAcademicTree();
        $hod = $this->headOf($tree['department'], 'hod');
        $director = $this->headOf($tree['directorate'], 'director');
        $registrar = $this->headOf($tree['registry'], 'registrar');
        [, $staff] = $this->staffIn($tree['department']);

        $app = PromotionApplication::factory()->nonAcademic()->routed()->create([
            'staff_id' => $staff->id,
            'target_job_position_id' => JobPosition::factory()->create()->id,
        ]);

        $this->actingAs($hod)->post(route('promotion.action', $app), ['decision' => 'approve']);
        $this->assertSame('pending_director', $app->fresh()->status);

        $this->actingAs($this->dean)
            ->post(route('promotion.action', $app), ['decision' => 'approve'])
            ->assertForbidden();

        $this->actingAs($registrar)
            ->post(route('promotion.action', $app), ['decision' => 'approve'])
            ->assertForbidden();

        $this->actingAs($director)->post(route('promotion.action', $app), ['decision' => 'approve']);
        $this->assertSame('pending_hr', $app->fresh()->status);
    }

    public function test_hr_can_route_a_departments_promotions_through_the_registrar(): void
    {
        $tree = $this->nonAcademicTree();
        $hod = $this->headOf($tree['department'], 'hod');
        $director = $this->headOf($tree['directorate'], 'director');
        $registrar = $this->headOf($tree['registry'], 'registrar');
        [, $staff] = $this->staffIn($tree['department']);

        ApprovalRouteRule::factory()
            ->forModule(ApprovalRouteRule::MODULE_PROMOTION)
            ->forDepartment($tree['department'])
            ->insertingAfter('registrar', 'director')
            ->create();

        $app = PromotionApplication::factory()->nonAcademic()->routed()->create([
            'staff_id' => $staff->id,
            'target_job_position_id' => JobPosition::factory()->create()->id,
        ]);

        $this->assertSame(['hod', 'director', 'registrar', 'hr'], $app->stageChain());

        $this->actingAs($hod)->post(route('promotion.action', $app), ['decision' => 'approve']);
        $this->actingAs($director)->post(route('promotion.action', $app), ['decision' => 'approve']);
        $this->assertSame('pending_registrar', $app->fresh()->status);

        $this->actingAs($registrar)->post(route('promotion.action', $app), ['decision' => 'approve']);
        $this->assertSame('pending_hr', $app->fresh()->status);
    }

    public function test_an_approver_from_another_department_cannot_act(): void
    {
        $app = $this->application('hod');
        $otherDepartment = Department::factory()->department()->under($this->tree['faculty'])->create();
        $otherHod = $this->headOf($otherDepartment, 'hod');

        $this->actingAs($otherHod)
            ->post(route('promotion.action', $app), ['decision' => 'approve'])
            ->assertForbidden();
    }

    public function test_a_sub_approver_can_act_for_their_principal(): void
    {
        $app = $this->application('dean');
        $deputy = $this->userWithRole('staff');
        ApproverDelegate::factory()->create([
            'principal_user_id' => $this->dean->id,
            'delegate_user_id' => $deputy->id,
            'module' => ApprovalRouteRule::MODULE_PROMOTION,
        ]);

        $this->actingAs($deputy)->post(route('promotion.action', $app), ['decision' => 'approve'])
            ->assertRedirect(route('promotion.queue'));

        $this->assertSame('pending_provost', $app->fresh()->status);
        $this->assertSame(
            $deputy->id,
            $app->approvalSteps()->where('stage', 'dean')->first()->acted_by_user_id,
        );
    }

    public function test_a_delegation_for_another_module_grants_nothing_here(): void
    {
        $app = $this->application('dean');
        $deputy = $this->userWithRole('staff');
        ApproverDelegate::factory()->create([
            'principal_user_id' => $this->dean->id,
            'delegate_user_id' => $deputy->id,
            'module' => ApprovalRouteRule::MODULE_LEAVE,
        ]);

        $this->actingAs($deputy)->post(route('promotion.action', $app), ['decision' => 'approve'])
            ->assertForbidden();
    }

    public function test_final_approval_assigns_new_rank(): void
    {
        $app = $this->application('hr');

        $this->actingAs($this->userWithRole('hr'))
            ->post(route('promotion.action', $app), ['decision' => 'approve']);

        $this->assertSame($app->target_job_position_id, $app->staff->fresh()->currentPosition->job_position_id);
    }

    public function test_an_earlier_approver_cannot_act_once_the_chain_has_moved_on(): void
    {
        $app = $this->application('dean');

        $this->actingAs($this->hod)
            ->post(route('promotion.action', $app), ['decision' => 'approve'])
            ->assertForbidden();
    }

    public function test_reject_requires_comment(): void
    {
        $app = $this->application('hod');

        $this->actingAs($this->hod)
            ->post(route('promotion.action', $app), ['decision' => 'reject'])
            ->assertSessionHasErrors('comment');
    }

    public function test_return_to_applicant_then_staff_resubmits(): void
    {
        [$applicant, $staff] = $this->staffIn($this->tree['department']);
        $app = PromotionApplication::factory()->routedAtStage('dean')->create([
            'staff_id' => $staff->id,
            'target_job_position_id' => JobPosition::factory()->create()->id,
        ]);

        $this->actingAs($this->dean)
            ->post(route('promotion.action', $app), ['decision' => 'return_applicant', 'comment' => 'Add evidence']);
        $this->assertTrue($app->fresh()->isReturned());
        $this->assertFalse(
            $app->fresh()->isActionableBy($this->dean),
            'While it sits with the applicant it must leave the Dean‘s queue.',
        );

        $this->actingAs($applicant)
            ->post(route('staff.promotion.resubmit', $app), ['justification' => 'Updated'])
            ->assertRedirect(route('staff.promotiontracking'));

        $this->assertSame('pending_dean', $app->fresh()->status);
        $this->assertTrue($app->fresh()->isActionableBy($this->dean));
    }

    public function test_return_a_stage_moves_back(): void
    {
        $app = $this->application('provost');

        $this->actingAs($this->provost)
            ->post(route('promotion.action', $app), ['decision' => 'return_stage', 'comment' => 'Re-check']);

        $this->assertSame('pending_dean', $app->fresh()->status);
        $this->assertTrue($app->fresh()->isActionableBy($this->dean));
    }

    public function test_the_first_stage_cannot_be_returned_to_an_earlier_one(): void
    {
        $app = $this->application('hod');

        $this->actingAs($this->hod)
            ->post(route('promotion.action', $app), ['decision' => 'return_stage', 'comment' => 'Nope'])
            ->assertStatus(422);
    }

    public function test_provost_can_assign_assessor_and_email_is_sent(): void
    {
        Mail::fake();
        $app = $this->application('provost');

        $this->actingAs($this->provost)
            ->post(route('promotion.assessors.store', $app), [
                'name' => 'Prof. External',
                'email' => 'assessor@other.edu',
            ]);

        $this->assertDatabaseHas('promotion_assessors', [
            'promotion_application_id' => $app->id,
            'email' => 'assessor@other.edu',
        ]);
        Mail::assertSent(PromotionAssessorInvitation::class, fn ($m) => $m->hasTo('assessor@other.edu'));
    }

    public function test_hod_cannot_assign_assessors(): void
    {
        $app = $this->application('hod');

        $this->actingAs($this->hod)
            ->post(route('promotion.assessors.store', $app), ['name' => 'X', 'email' => 'x@y.com'])
            ->assertForbidden();
    }

    public function test_a_provost_from_another_college_cannot_assign_assessors(): void
    {
        $app = $this->application('provost');
        $otherCollege = Department::factory()->college()->create(['name' => 'College of Health']);
        $otherProvost = $this->headOf($otherCollege, 'provost');

        $this->actingAs($otherProvost)
            ->post(route('promotion.assessors.store', $app), ['name' => 'X', 'email' => 'x@y.com'])
            ->assertForbidden();

        $this->assertDatabaseCount('promotion_assessors', 0);
    }

    public function test_assessor_can_submit_review_via_public_token_link(): void
    {
        $app = $this->application('provost');
        $assessor = PromotionAssessor::create([
            'promotion_application_id' => $app->id,
            'name' => 'Prof. External',
            'email' => 'assessor@other.edu',
        ]);

        $this->get(route('promotion.assessment', $assessor->token))
            ->assertOk()
            ->assertSee('Promotion Assessment');

        $this->post(route('promotion.assessment.submit', $assessor->token), [
            'recommendation' => 'recommend',
            'review' => 'Excellent candidate with strong output.',
        ])->assertOk();

        $assessor->refresh();
        $this->assertSame('recommend', $assessor->recommendation);
        $this->assertNotNull($assessor->reviewed_at);
    }

    public function test_queue_shows_only_applications_awaiting_this_user(): void
    {
        $mine = $this->application('hod');
        $notMine = $this->application('provost');

        $this->actingAs($this->hod)->get(route('promotion.queue'))
            ->assertOk()
            ->assertSee('Promotion Approval')
            ->assertSee($mine->staff->staff_no)
            ->assertDontSee($notMine->staff->staff_no);
    }

    public function test_hr_queue_alias_still_resolves(): void
    {
        $this->application('hr');

        $this->actingAs($this->userWithRole('hr'))->get('/hrpromotionapproval')
            ->assertOk()
            ->assertSee('Promotion Approval');
    }

    public function test_staff_with_no_department_cannot_submit(): void
    {
        $user = $this->userWithRole('staff');
        $staff = Staff::factory()->create(['user_id' => $user->id, 'department_id' => null]);
        $staff->assignPosition(JobPosition::factory()->create(['staff_group' => 'SS', 'rank_years' => 0]));

        $this->actingAs($user)->post(route('staff.applypromotion.store'), [
            'target_job_position_id' => JobPosition::factory()->seniorMember()->create(['rank_years' => 0])->id,
        ])->assertSessionHasErrors('target_job_position_id');

        $this->assertDatabaseCount('promotion_applications', 0);
    }
}
