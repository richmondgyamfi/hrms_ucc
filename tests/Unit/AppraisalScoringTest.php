<?php

namespace Tests\Unit;

use App\Models\Appraisal;
use App\Models\AppraisalCompetency;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppraisalScoringTest extends TestCase
{
    use RefreshDatabase;

    private function appraisal(string $status = Appraisal::STATUS_SELF): Appraisal
    {
        return Appraisal::factory()->atStatus($status)->create(['staff_id' => Staff::factory()->create()->id]);
    }

    public function test_weighted_goal_score(): void
    {
        $appraisal = $this->appraisal();
        $appraisal->goals()->createMany([
            ['description' => 'Publish papers', 'weight' => 70, 'self_rating' => 5],
            ['description' => 'Committee work', 'weight' => 30, 'self_rating' => 3],
        ]);
        $appraisal->load('goals', 'competencyRatings');

        // (70*5 + 30*3) / 100 = 4.4, no competencies -> overall 4.4
        $this->assertSame(4.4, $appraisal->computeScore('self_rating'));
    }

    public function test_blends_goals_and_competencies(): void
    {
        $appraisal = $this->appraisal();
        $comp = AppraisalCompetency::create(['name' => 'Teaching', 'active' => true]);
        $appraisal->goals()->create(['description' => 'G', 'weight' => 100, 'self_rating' => 4]);
        $appraisal->competencyRatings()->create(['appraisal_competency_id' => $comp->id, 'self_rating' => 2]);
        $appraisal->load('goals', 'competencyRatings');

        // goals 4.0, competencies 2.0 -> (4+2)/2 = 3.0
        $this->assertSame(3.0, $appraisal->computeScore('self_rating'));
    }

    public function test_full_four_step_workflow(): void
    {
        $appraisal = $this->appraisal();
        $comp = AppraisalCompetency::create(['name' => 'Research', 'active' => true]);
        $appraisal->goals()->create(['description' => 'G', 'weight' => 100, 'self_rating' => 4, 'supervisor_rating' => 5]);
        $appraisal->competencyRatings()->create(['appraisal_competency_id' => $comp->id, 'self_rating' => 4, 'supervisor_rating' => 5]);
        $appraisal->load('goals', 'competencyRatings');

        $appraisal->submitSelf();
        $this->assertSame(Appraisal::STATUS_SUPERVISOR, $appraisal->fresh()->status);
        $this->assertSame('4.00', $appraisal->fresh()->self_score);

        $supervisor = User::factory()->create();
        $appraisal->load('goals', 'competencyRatings');
        $appraisal->submitSupervisorReview($supervisor, 'Excellent year.');
        $fresh = $appraisal->fresh();
        $this->assertSame(Appraisal::STATUS_STAFF_COMMENT, $fresh->status);
        $this->assertSame('5.00', $fresh->supervisor_score);
        $this->assertSame('5.00', $fresh->final_score);
        $this->assertSame($supervisor->id, $fresh->supervisor_id);

        $appraisal->submitStaffComment('I agree with the assessment.');
        $this->assertTrue($appraisal->fresh()->isCompleted());
        $this->assertNotNull($appraisal->fresh()->completed_at);
    }

    public function test_score_null_when_nothing_rated(): void
    {
        $appraisal = $this->appraisal();
        $appraisal->load('goals', 'competencyRatings');

        $this->assertNull($appraisal->computeScore('self_rating'));
    }
}
