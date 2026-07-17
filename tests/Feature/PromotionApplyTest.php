<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\JobPosition;
use App\Models\PromotionApplication;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Concerns\BuildsOrgTree;
use Tests\TestCase;

class PromotionApplyTest extends TestCase
{
    use BuildsOrgTree, RefreshDatabase;

    /** @var array{college: Department, faculty: Department, department: Department} */
    private array $tree;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);

        // The chain is derived from the tree, so an applicant needs a unit with a head.
        $org = $this->headedAcademicTree();
        $this->tree = $org['tree'];
    }

    /**
     * @return array{0: User, 1: Staff}
     */
    private function staffWithRank(int $yearsAgo, int $rankYears = 3): array
    {
        [$user, $staff] = $this->staffIn($this->tree['department']);

        // Assigned after placement so the backdated start date is what counts towards the rank.
        $current = JobPosition::factory()->seniorMember()->create(['rank_years' => $rankYears, 'title' => 'Lecturer']);
        $staff->assignPosition($current, Carbon::now()->subYears($yearsAgo));

        return [$user, $staff];
    }

    public function test_eligible_staff_can_submit_promotion(): void
    {
        [$user, $staff] = $this->staffWithRank(yearsAgo: 5);
        $target = JobPosition::factory()->seniorMember()->create(['rank_years' => 4, 'title' => 'Senior Lecturer']);

        $response = $this->actingAs($user)->post('/staff/applypromotion', [
            'target_job_position_id' => $target->id,
            'justification' => 'Strong publication record.',
        ]);

        $response->assertRedirect(route('staff.promotiontracking'));
        $this->assertDatabaseHas('promotion_applications', [
            'staff_id' => $staff->id,
            'target_job_position_id' => $target->id,
            'status' => 'pending_hod',
            'years_in_rank' => 5,
        ]);
    }

    public function test_ineligible_staff_blocked_by_years_in_rank(): void
    {
        [$user] = $this->staffWithRank(yearsAgo: 1);
        $target = JobPosition::factory()->seniorMember()->create(['rank_years' => 4]);

        $response = $this->actingAs($user)->post('/staff/applypromotion', [
            'target_job_position_id' => $target->id,
        ]);

        $response->assertSessionHasErrors('target_job_position_id');
        $this->assertDatabaseCount('promotion_applications', 0);
    }

    public function test_cannot_have_two_open_applications(): void
    {
        [$user, $staff] = $this->staffWithRank(yearsAgo: 5);
        $target = JobPosition::factory()->create(['rank_years' => 1]);
        PromotionApplication::factory()->create(['staff_id' => $staff->id, 'status' => 'pending_dean']);

        $response = $this->actingAs($user)->post('/staff/applypromotion', [
            'target_job_position_id' => $target->id,
        ]);

        $response->assertSessionHasErrors('target_job_position_id');
    }

    public function test_apply_page_renders(): void
    {
        [$user] = $this->staffWithRank(yearsAgo: 5);
        JobPosition::factory()->create(['title' => 'Senior Lecturer']);

        $this->actingAs($user)->get('/staff/applypromotion')
            ->assertOk()
            ->assertSee('Apply for Promotion')
            ->assertSee('Current Rank');
    }

    public function test_tracking_page_renders_applications(): void
    {
        [$user, $staff] = $this->staffWithRank(yearsAgo: 5);
        PromotionApplication::factory()->create(['staff_id' => $staff->id]);

        $this->actingAs($user)->get('/staff/promotiontracking')
            ->assertOk()
            ->assertSee('Track Your Promotions');
    }

    public function test_guest_redirected_from_promotion_pages(): void
    {
        $this->get('/staff/applypromotion')->assertRedirect(route('login'));
    }
}
