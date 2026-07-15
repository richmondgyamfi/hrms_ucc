<?php

namespace Tests\Feature;

use App\Models\Appraisal;
use App\Models\AppraisalCompetency;
use App\Models\AppraisalCycle;
use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppraisalReviewTest extends TestCase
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

    private function appraisalInReview(): Appraisal
    {
        $cycle = AppraisalCycle::factory()->create();
        $appraisal = Appraisal::factory()->atStatus(Appraisal::STATUS_SUPERVISOR)->create([
            'appraisal_cycle_id' => $cycle->id,
            'staff_id' => Staff::factory()->create()->id,
            'self_score' => 4.0,
        ]);
        $comp = AppraisalCompetency::create(['name' => 'Teaching', 'active' => true]);
        $appraisal->goals()->create(['description' => 'G', 'weight' => 100, 'self_rating' => 4]);
        $appraisal->competencyRatings()->create(['appraisal_competency_id' => $comp->id, 'self_rating' => 4]);

        return $appraisal;
    }

    public function test_hod_can_submit_review_and_it_goes_to_staff_comment(): void
    {
        $appraisal = $this->appraisalInReview();
        $goal = $appraisal->goals()->first();
        $rating = $appraisal->competencyRatings()->first();
        $hod = $this->userWithRole('hod');

        $this->actingAs($hod)->post(route('appraisal.review.submit', $appraisal), [
            'supervisor_comment' => 'Strong performance.',
            'goals' => [$goal->id => ['supervisor_rating' => 5]],
            'competencies' => [$rating->appraisal_competency_id => ['supervisor_rating' => 5]],
        ])->assertRedirect(route('appraisal.staffappraisal'));

        $fresh = $appraisal->fresh();
        $this->assertSame(Appraisal::STATUS_STAFF_COMMENT, $fresh->status);
        $this->assertSame('5.00', $fresh->supervisor_score);
        $this->assertSame('5.00', $fresh->final_score);
        $this->assertSame($hod->id, $fresh->supervisor_id);
    }

    public function test_non_hod_cannot_access_review_queue(): void
    {
        $this->actingAs($this->userWithRole('staff'))->get('/managementstaffappraisal')->assertForbidden();
    }

    public function test_hr_and_dapqa_can_view_oversight_but_staff_cannot(): void
    {
        Appraisal::factory()->create(['staff_id' => Staff::factory()->create()->id]);

        $this->actingAs($this->userWithRole('hr'))->get('/hrstaffappraisal')->assertOk()->assertSee('Appraisal Oversight');
        $this->actingAs($this->userWithRole('dapqa'))->get('/hrstaffappraisal')->assertOk();
        $this->actingAs($this->userWithRole('staff'))->get('/hrstaffappraisal')->assertForbidden();
    }

    public function test_hr_can_create_and_toggle_a_cycle(): void
    {
        $hr = $this->userWithRole('hr');

        $this->actingAs($hr)->post(route('appraisal.cycles.store'), [
            'name' => 'Annual 2026/2027',
            'period' => '2026/2027',
        ])->assertRedirect();
        $cycle = AppraisalCycle::where('period', '2026/2027')->firstOrFail();
        $this->assertTrue($cycle->open);

        $this->actingAs($hr)->post(route('appraisal.cycles.toggle', $cycle));
        $this->assertFalse($cycle->fresh()->open);
    }

    public function test_dapqa_cannot_manage_cycles(): void
    {
        $cycle = AppraisalCycle::factory()->create();

        $this->actingAs($this->userWithRole('dapqa'))->post(route('appraisal.cycles.toggle', $cycle))->assertForbidden();
    }

    public function test_full_four_step_flow_end_to_end(): void
    {
        $staffUser = $this->userWithRole('staff');
        $staff = Staff::factory()->create(['user_id' => $staffUser->id]);
        $cycle = AppraisalCycle::factory()->create(['open' => true]);
        $comp = AppraisalCompetency::create(['name' => 'Research', 'active' => true]);

        // 1. Staff starts + submits self-assessment
        $this->actingAs($staffUser)->post('/staff/staffappraisal/start');
        $appraisal = $staff->appraisals()->firstOrFail();
        $this->actingAs($staffUser)->post("/staff/staffappraisal/{$appraisal->id}/self", [
            'goals' => [['description' => 'Publish', 'weight' => 100, 'self_rating' => 4]],
            'competencies' => [$comp->id => ['self_rating' => 4]],
        ]);
        $this->assertSame(Appraisal::STATUS_SUPERVISOR, $appraisal->fresh()->status);

        // 2. HOD reviews
        $goal = $appraisal->goals()->first();
        $this->actingAs($this->userWithRole('hod'))->post(route('appraisal.review.submit', $appraisal), [
            'supervisor_comment' => 'Agreed.',
            'goals' => [$goal->id => ['supervisor_rating' => 5]],
            'competencies' => [$comp->id => ['supervisor_rating' => 5]],
        ]);
        $this->assertSame(Appraisal::STATUS_STAFF_COMMENT, $appraisal->fresh()->status);

        // 3. Staff final comment -> completed
        $this->actingAs($staffUser)->post("/staff/staffappraisal/{$appraisal->id}/comment", [
            'staff_final_comment' => 'Thank you.',
        ]);
        $this->assertTrue($appraisal->fresh()->isCompleted());

        // 4. DAPQA can view the completed appraisal
        $this->actingAs($this->userWithRole('dapqa'))->get(route('appraisal.detail', $appraisal))
            ->assertOk()
            ->assertSee('Final');
    }
}
