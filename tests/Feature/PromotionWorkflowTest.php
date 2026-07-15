<?php

namespace Tests\Feature;

use App\Mail\PromotionAssessorInvitation;
use App\Models\JobPosition;
use App\Models\PromotionApplication;
use App\Models\PromotionAssessor;
use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PromotionWorkflowTest extends TestCase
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

    private function application(string $status = 'pending_hod'): PromotionApplication
    {
        return PromotionApplication::factory()->create([
            'staff_id' => Staff::factory()->create()->id,
            'target_job_position_id' => JobPosition::factory()->seniorMember()->create()->id,
            'status' => $status,
        ]);
    }

    public function test_each_stage_role_can_approve_and_advance(): void
    {
        $app = $this->application('pending_hod');

        $this->actingAs($this->userWithRole('hod'))
            ->post(route('promotion.action', $app), ['decision' => 'approve'])
            ->assertRedirect(route('promotion.queue', 'hod'));
        $this->assertSame('pending_dean', $app->fresh()->status);

        $this->actingAs($this->userWithRole('dean'))
            ->post(route('promotion.action', $app), ['decision' => 'approve']);
        $this->assertSame('pending_provost', $app->fresh()->status);

        $this->actingAs($this->userWithRole('provost'))
            ->post(route('promotion.action', $app), ['decision' => 'approve']);
        $this->assertSame('pending_hr', $app->fresh()->status);

        $this->actingAs($this->userWithRole('hr'))
            ->post(route('promotion.action', $app), ['decision' => 'approve']);
        $this->assertTrue($app->fresh()->isApproved());
    }

    public function test_non_academic_chain_routes_through_director_and_registrar(): void
    {
        $app = PromotionApplication::factory()->nonAcademic()->create([
            'staff_id' => Staff::factory()->create()->id,
            'target_job_position_id' => JobPosition::factory()->create()->id,
            'status' => 'pending_hod',
        ]);

        $this->actingAs($this->userWithRole('hod'))
            ->post(route('promotion.action', $app), ['decision' => 'approve']);
        $this->assertSame('pending_director', $app->fresh()->status);

        // A Dean cannot act on a non-academic application.
        $this->actingAs($this->userWithRole('dean'))
            ->post(route('promotion.action', $app), ['decision' => 'approve'])
            ->assertForbidden();

        $this->actingAs($this->userWithRole('director'))
            ->post(route('promotion.action', $app), ['decision' => 'approve']);
        $this->assertSame('pending_registrar', $app->fresh()->status);

        $this->actingAs($this->userWithRole('registrar'))
            ->post(route('promotion.action', $app), ['decision' => 'approve']);
        $this->assertSame('pending_hr', $app->fresh()->status);

        $this->actingAs($this->userWithRole('hr'))
            ->post(route('promotion.action', $app), ['decision' => 'approve']);
        $this->assertTrue($app->fresh()->isApproved());
    }

    public function test_final_approval_assigns_new_rank(): void
    {
        $app = $this->application('pending_hr');

        $this->actingAs($this->userWithRole('hr'))
            ->post(route('promotion.action', $app), ['decision' => 'approve']);

        $this->assertSame($app->target_job_position_id, $app->staff->fresh()->currentPosition->job_position_id);
    }

    public function test_wrong_role_cannot_action_a_stage(): void
    {
        $app = $this->application('pending_dean');

        $this->actingAs($this->userWithRole('hod'))
            ->post(route('promotion.action', $app), ['decision' => 'approve'])
            ->assertForbidden();
    }

    public function test_reject_requires_comment(): void
    {
        $app = $this->application('pending_hod');

        $this->actingAs($this->userWithRole('hod'))
            ->post(route('promotion.action', $app), ['decision' => 'reject'])
            ->assertSessionHasErrors('comment');
    }

    public function test_return_to_applicant_then_staff_resubmits(): void
    {
        $user = User::factory()->create(['role' => 'staff']);
        $staff = Staff::factory()->create(['user_id' => $user->id]);
        $app = PromotionApplication::factory()->create([
            'staff_id' => $staff->id,
            'target_job_position_id' => JobPosition::factory()->create()->id,
            'status' => 'pending_dean',
        ]);

        $this->actingAs($this->userWithRole('dean'))
            ->post(route('promotion.action', $app), ['decision' => 'return_applicant', 'comment' => 'Add evidence']);
        $this->assertTrue($app->fresh()->isReturned());

        $this->actingAs($user)
            ->post(route('staff.promotion.resubmit', $app), ['justification' => 'Updated'])
            ->assertRedirect(route('staff.promotiontracking'));
        $this->assertSame('pending_dean', $app->fresh()->status);
    }

    public function test_return_a_stage_moves_back(): void
    {
        $app = $this->application('pending_provost');

        $this->actingAs($this->userWithRole('provost'))
            ->post(route('promotion.action', $app), ['decision' => 'return_stage', 'comment' => 'Re-check']);

        $this->assertSame('pending_dean', $app->fresh()->status);
    }

    public function test_provost_can_assign_assessor_and_email_is_sent(): void
    {
        Mail::fake();
        $app = $this->application('pending_provost');

        $this->actingAs($this->userWithRole('provost'))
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
        $app = $this->application('pending_hod');

        $this->actingAs($this->userWithRole('hod'))
            ->post(route('promotion.assessors.store', $app), ['name' => 'X', 'email' => 'x@y.com'])
            ->assertForbidden();
    }

    public function test_assessor_can_submit_review_via_public_token_link(): void
    {
        $app = $this->application('pending_provost');
        $assessor = PromotionAssessor::create([
            'promotion_application_id' => $app->id,
            'name' => 'Prof. External',
            'email' => 'assessor@other.edu',
        ]);

        // Public GET (no auth) renders the form.
        $this->get(route('promotion.assessment', $assessor->token))
            ->assertOk()
            ->assertSee('Promotion Assessment');

        // Public POST records the review.
        $this->post(route('promotion.assessment.submit', $assessor->token), [
            'recommendation' => 'recommend',
            'review' => 'Excellent candidate with strong output.',
        ])->assertOk();

        $assessor->refresh();
        $this->assertSame('recommend', $assessor->recommendation);
        $this->assertNotNull($assessor->reviewed_at);
    }

    public function test_hr_queue_page_renders(): void
    {
        $this->application('pending_hr');

        $this->actingAs($this->userWithRole('hr'))->get('/hrpromotionapproval')
            ->assertOk()
            ->assertSee('HR Promotion Approval');
    }
}
