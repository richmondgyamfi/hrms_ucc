<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\JobPosition;
use App\Models\PartTimeClaim;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsOrgTree;
use Tests\TestCase;

class ClaimSubmissionTest extends TestCase
{
    use BuildsOrgTree, RefreshDatabase;

    /** @var array{college: Department, faculty: Department, department: Department} */
    private array $tree;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);

        // The chain is derived from the tree, so a claimant needs a unit with a head.
        $this->tree = $this->headedAcademicTree()['tree'];
    }

    /**
     * @return array{0: User, 1: Staff}
     */
    private function staffUser(): array
    {
        return $this->staffIn($this->tree['department']);
    }

    public function test_staff_can_submit_a_claim_with_computed_total(): void
    {
        [$user, $staff] = $this->staffUser();

        $response = $this->actingAs($user)->post('/staff/claimsform', [
            'title' => 'Part-time teaching Sem 1',
            'period' => '2025/2026 Sem 1',
            'items' => [
                ['description' => 'MTH101', 'hours' => 20, 'rate' => 50],
                ['description' => 'MTH102', 'hours' => 10, 'rate' => 60],
            ],
        ]);

        $response->assertRedirect(route('staff.claimsform'));

        $claim = PartTimeClaim::where('staff_id', $staff->id)->firstOrFail();
        $this->assertSame('1600.00', $claim->total_amount);
        $this->assertSame('pending_hod', $claim->status);
        $this->assertCount(2, $claim->items);
        $this->assertSame('1000.00', $claim->items->firstWhere('description', 'MTH101')->amount);
    }

    public function test_claim_requires_at_least_one_item(): void
    {
        [$user] = $this->staffUser();

        $this->actingAs($user)->post('/staff/claimsform', [
            'title' => 'Empty claim',
            'items' => [],
        ])->assertSessionHasErrors('items');
    }

    public function test_item_hours_and_rate_are_validated(): void
    {
        [$user] = $this->staffUser();

        $this->actingAs($user)->post('/staff/claimsform', [
            'title' => 'Bad claim',
            'items' => [
                ['description' => 'MTH101', 'hours' => 0, 'rate' => -5],
            ],
        ])->assertSessionHasErrors(['items.0.hours', 'items.0.rate']);
    }

    public function test_claim_page_lists_own_claims(): void
    {
        [$user, $staff] = $this->staffUser();
        PartTimeClaim::factory()->create(['staff_id' => $staff->id, 'title' => 'Visible Claim', 'total_amount' => 500]);

        $this->actingAs($user)->get('/staff/claimsform')
            ->assertOk()
            ->assertSee('Part-time Teaching Claim')
            ->assertSee('Visible Claim');
    }

    public function test_submitting_snapshots_the_approval_chain(): void
    {
        [$user, $staff] = $this->staffUser();

        $this->actingAs($user)->post('/staff/claimsform', [
            'title' => 'Part-time teaching Sem 1',
            'items' => [['description' => 'MTH101', 'hours' => 20, 'rate' => 50]],
        ]);

        $claim = PartTimeClaim::where('staff_id', $staff->id)->firstOrFail();
        $this->assertSame(['hod', 'dean', 'provost', 'provc', 'finance'], $claim->stageChain());
        $this->assertSame('hod', $claim->currentStep()->stage);
    }

    public function test_staff_with_no_department_cannot_submit(): void
    {
        $user = $this->userWithRole('staff');
        $staff = Staff::factory()->create(['user_id' => $user->id, 'department_id' => null]);
        $staff->assignPosition(JobPosition::factory()->create());

        $this->actingAs($user)->post('/staff/claimsform', [
            'title' => 'Part-time teaching Sem 1',
            'items' => [['description' => 'MTH101', 'hours' => 20, 'rate' => 50]],
        ])->assertSessionHasErrors('title');

        $this->assertDatabaseCount('part_time_claims', 0);
    }

    public function test_guest_redirected(): void
    {
        $this->get('/staff/claimsform')->assertRedirect(route('login'));
    }
}
