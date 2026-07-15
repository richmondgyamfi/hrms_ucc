<?php

namespace Tests\Feature;

use App\Models\Appraisal;
use App\Models\AppraisalCompetency;
use App\Models\AppraisalCycle;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppraisalStaffTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: User, 1: Staff}
     */
    private function staffUser(): array
    {
        $user = User::factory()->create(['role' => 'staff']);
        $staff = Staff::factory()->create(['user_id' => $user->id]);

        return [$user, $staff];
    }

    public function test_staff_can_start_and_submit_self_assessment(): void
    {
        [$user, $staff] = $this->staffUser();
        $cycle = AppraisalCycle::factory()->create(['open' => true]);
        $competency = AppraisalCompetency::create(['name' => 'Teaching', 'active' => true]);

        $this->actingAs($user)->post('/staff/staffappraisal/start')->assertRedirect();
        $appraisal = $staff->appraisals()->firstOrFail();
        $this->assertSame($cycle->id, $appraisal->appraisal_cycle_id);

        $this->actingAs($user)->post("/staff/staffappraisal/{$appraisal->id}/self", [
            'self_overall_comment' => 'Productive year.',
            'goals' => [
                ['description' => 'Publish 2 papers', 'weight' => 60, 'self_rating' => 5],
                ['description' => 'Mentor students', 'weight' => 40, 'self_rating' => 4],
            ],
            'competencies' => [
                $competency->id => ['self_rating' => 4],
            ],
        ])->assertRedirect(route('staff.staffappraisal'));

        $appraisal->refresh();
        $this->assertSame(Appraisal::STATUS_SUPERVISOR, $appraisal->status);
        $this->assertCount(2, $appraisal->goals);
        $this->assertSame(1, $appraisal->competencyRatings()->count());
        // goals (60*5+40*4)/100 = 4.6; competency 4.0; overall (4.6+4)/2 = 4.30
        $this->assertSame('4.30', $appraisal->self_score);
    }

    public function test_self_assessment_requires_goals(): void
    {
        [$user, $staff] = $this->staffUser();
        AppraisalCycle::factory()->create(['open' => true]);
        $appraisal = $staff->appraisals()->create(['appraisal_cycle_id' => AppraisalCycle::first()->id, 'status' => Appraisal::STATUS_SELF]);

        $this->actingAs($user)->post("/staff/staffappraisal/{$appraisal->id}/self", [
            'goals' => [],
        ])->assertSessionHasErrors('goals');
    }

    public function test_staff_can_add_final_comment_to_complete(): void
    {
        [$user, $staff] = $this->staffUser();
        $cycle = AppraisalCycle::factory()->create(['open' => true]);
        $appraisal = $staff->appraisals()->create([
            'appraisal_cycle_id' => $cycle->id,
            'status' => Appraisal::STATUS_STAFF_COMMENT,
            'supervisor_score' => 4.5,
            'final_score' => 4.5,
        ]);

        $this->actingAs($user)->post("/staff/staffappraisal/{$appraisal->id}/comment", [
            'staff_final_comment' => 'I accept the assessment.',
        ])->assertRedirect(route('staff.staffappraisal'));

        $this->assertTrue($appraisal->fresh()->isCompleted());
    }

    public function test_cannot_submit_others_appraisal(): void
    {
        [$user] = $this->staffUser();
        $other = Appraisal::factory()->atStatus(Appraisal::STATUS_SELF)->create();

        $this->actingAs($user)->post("/staff/staffappraisal/{$other->id}/self", [
            'goals' => [['description' => 'X', 'weight' => 100, 'self_rating' => 5]],
        ])->assertForbidden();
    }

    public function test_page_renders(): void
    {
        [$user] = $this->staffUser();
        AppraisalCycle::factory()->create(['open' => true]);

        $this->actingAs($user)->get('/staff/staffappraisal')
            ->assertOk()
            ->assertSee('Performance Appraisal');
    }

    public function test_guest_redirected(): void
    {
        $this->get('/staff/staffappraisal')->assertRedirect(route('login'));
    }
}
