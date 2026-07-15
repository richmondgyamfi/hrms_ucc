<?php

namespace Tests\Unit;

use App\Models\Clearance;
use App\Models\ClearanceUnit;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClearanceWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\ClearanceUnitSeeder::class);
    }

    private function clearance(): Clearance
    {
        $clearance = Clearance::factory()->create(['staff_id' => Staff::factory()->create()->id]);
        $clearance->seedItems();

        return $clearance;
    }

    public function test_seed_items_creates_one_item_per_active_unit(): void
    {
        $clearance = $this->clearance();

        $this->assertSame(ClearanceUnit::where('active', true)->count(), $clearance->items()->count());
    }

    public function test_clearing_all_items_completes_and_issues_certificate(): void
    {
        $clearance = $this->clearance();
        $actor = User::factory()->create();

        foreach ($clearance->items as $item) {
            $clearance->clearItem($item, $actor);
        }

        $fresh = $clearance->fresh();
        $this->assertTrue($fresh->isCompleted());
        $this->assertNotNull($fresh->completed_at);
        $this->assertStringStartsWith('UCC-CLR-', $fresh->certificate_no);
    }

    public function test_flag_blocks_completion(): void
    {
        $clearance = $this->clearance();
        $actor = User::factory()->create();
        $items = $clearance->items;

        // Clear all but flag one.
        $clearance->flagItem($items->first(), $actor, 'Two library books outstanding');
        foreach ($items->slice(1) as $item) {
            $clearance->clearItem($item, $actor);
        }

        $this->assertFalse($clearance->fresh()->isCompleted());
        $this->assertTrue($items->first()->fresh()->isFlagged());
    }

    public function test_reclearing_flagged_item_then_completes(): void
    {
        $clearance = $this->clearance();
        $actor = User::factory()->create();
        $items = $clearance->items;

        $clearance->flagItem($items->first(), $actor, 'Outstanding debt');
        foreach ($items->slice(1) as $item) {
            $clearance->clearItem($item, $actor);
        }
        $this->assertFalse($clearance->fresh()->isCompleted());

        // Issue resolved -> unit re-clears.
        $clearance->clearItem($items->first()->fresh(), $actor);

        $this->assertTrue($clearance->fresh()->isCompleted());
    }

    public function test_completed_clearance_not_re_certified(): void
    {
        $clearance = $this->clearance();
        $actor = User::factory()->create();
        foreach ($clearance->items as $item) {
            $clearance->clearItem($item, $actor);
        }
        $firstCert = $clearance->fresh()->certificate_no;

        // Clearing again shouldn't change the certificate.
        $clearance->clearItem($clearance->items->first()->fresh(), $actor);

        $this->assertSame($firstCert, $clearance->fresh()->certificate_no);
    }
}
