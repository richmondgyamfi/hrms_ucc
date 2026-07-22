<?php

namespace Tests\Unit;

use App\Models\Staff;
use App\Models\Ward;
use App\Services\DependantRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DependantRegistryTest extends TestCase
{
    use RefreshDatabase;

    private DependantRegistry $registry;

    private Staff $staff;

    protected function setUp(): void
    {
        parent::setUp();
        $this->registry = new DependantRegistry;
        $this->staff = Staff::factory()->create(['staff_no' => 'UCC/1234']);
    }

    /**
     * Register a dependant the way the form does: take the next number, then write the row.
     */
    private function register(string $relationship, array $state = []): Ward
    {
        return $this->staff->wards()->create(array_merge([
            'full_name' => fake()->name(),
            'dependant_no' => $this->registry->nextNumberFor($this->staff, $relationship),
            'date_of_birth' => '2015-01-01',
            'relationship' => $relationship,
            'gender' => 'female',
            'status' => Ward::STATUS_VERIFIED,
        ], $state));
    }

    public function test_the_spouse_takes_the_staff_number_with_an_a(): void
    {
        $this->assertSame('UCC/1234A', $this->register(Ward::RELATIONSHIP_SPOUSE)->dependant_no);
    }

    public function test_children_are_lettered_from_b_in_the_order_they_are_added(): void
    {
        $this->register(Ward::RELATIONSHIP_SPOUSE);

        $this->assertSame('UCC/1234B', $this->register(Ward::RELATIONSHIP_CHILD)->dependant_no);
        $this->assertSame('UCC/1234C', $this->register(Ward::RELATIONSHIP_CHILD)->dependant_no);
        $this->assertSame('UCC/1234D', $this->register(Ward::RELATIONSHIP_CHILD)->dependant_no);
    }

    public function test_a_child_registered_before_the_spouse_still_starts_at_b(): void
    {
        // "A" belongs to the spouse whether or not one has been registered yet.
        $this->assertSame('UCC/1234B', $this->register(Ward::RELATIONSHIP_CHILD)->dependant_no);
        $this->assertSame('UCC/1234A', $this->register(Ward::RELATIONSHIP_SPOUSE)->dependant_no);
    }

    public function test_wards_and_parents_share_the_same_letter_sequence_as_children(): void
    {
        $this->register(Ward::RELATIONSHIP_CHILD);

        $this->assertSame('UCC/1234C', $this->register(Ward::RELATIONSHIP_WARD)->dependant_no);
        $this->assertSame('UCC/1234D', $this->register(Ward::RELATIONSHIP_PARENT)->dependant_no);
    }

    public function test_a_replacement_spouse_takes_aa(): void
    {
        $first = $this->register(Ward::RELATIONSHIP_SPOUSE);
        $first->update(['deceased_on' => '2026-01-01']);

        $second = $this->register(Ward::RELATIONSHIP_SPOUSE);

        $this->assertSame('UCC/1234AA', $second->dependant_no);
        $this->assertSame('UCC/1234A', $first->fresh()->dependant_no, 'The first spouse keeps their number.');
    }

    public function test_a_third_spouse_takes_aaa(): void
    {
        $this->register(Ward::RELATIONSHIP_SPOUSE, ['deceased_on' => '2026-01-01']);
        $this->register(Ward::RELATIONSHIP_SPOUSE, ['deceased_on' => '2026-02-01']);

        $this->assertSame('UCC/1234AAA', $this->register(Ward::RELATIONSHIP_SPOUSE)->dependant_no);
    }

    public function test_a_rejected_registration_releases_its_number(): void
    {
        $rejected = $this->register(Ward::RELATIONSHIP_SPOUSE);
        $rejected->reject(\App\Models\User::factory()->create(), 'Wrong person');

        // The mistyped attempt must not push the real spouse to "AA".
        $this->assertNull($rejected->fresh()->dependant_no);
        $this->assertSame('UCC/1234A', $this->register(Ward::RELATIONSHIP_SPOUSE)->dependant_no);
    }

    public function test_a_number_is_never_reused_after_a_rejection_further_down_the_sequence(): void
    {
        $b = $this->register(Ward::RELATIONSHIP_CHILD);
        $this->register(Ward::RELATIONSHIP_CHILD); // C
        $b->reject(\App\Models\User::factory()->create(), 'Duplicate');

        // Counting would hand out "C" again; the sequence continues past the highest in use.
        $this->assertSame('UCC/1234D', $this->register(Ward::RELATIONSHIP_CHILD)->dependant_no);
    }

    public function test_a_deceased_dependants_number_is_not_handed_on(): void
    {
        $this->register(Ward::RELATIONSHIP_CHILD, ['deceased_on' => '2026-01-01']); // B

        $this->assertSame('UCC/1234C', $this->register(Ward::RELATIONSHIP_CHILD)->dependant_no);
    }

    public function test_the_letter_sequence_skips_runs_of_a_reserved_for_spouses(): void
    {
        // Force the highest letter to Z; the next must not collide with a spouse's "AA".
        $this->staff->wards()->create([
            'full_name' => 'Edge Case',
            'dependant_no' => 'UCC/1234Z',
            'date_of_birth' => '2015-01-01',
            'relationship' => Ward::RELATIONSHIP_CHILD,
            'gender' => 'male',
            'status' => Ward::STATUS_VERIFIED,
        ]);

        $this->assertSame('UCC/1234AB', $this->register(Ward::RELATIONSHIP_CHILD)->dependant_no);
    }

    public function test_one_spouse_at_a_time(): void
    {
        $this->register(Ward::RELATIONSHIP_SPOUSE);

        $this->assertNotNull($this->registry->blockedReason($this->staff, Ward::RELATIONSHIP_SPOUSE));
        $this->assertStringContainsString(
            'already have a registered spouse',
            $this->registry->blockedReason($this->staff, Ward::RELATIONSHIP_SPOUSE),
        );
    }

    public function test_a_deceased_spouse_frees_the_slot(): void
    {
        $this->register(Ward::RELATIONSHIP_SPOUSE, ['deceased_on' => '2026-01-01']);

        $this->assertNull($this->registry->blockedReason($this->staff, Ward::RELATIONSHIP_SPOUSE));
    }

    public function test_a_rejected_spouse_never_took_the_slot(): void
    {
        $this->register(Ward::RELATIONSHIP_SPOUSE, ['status' => Ward::STATUS_REJECTED]);

        $this->assertNull($this->registry->blockedReason($this->staff, Ward::RELATIONSHIP_SPOUSE));
    }

    public function test_four_biological_children_is_the_limit(): void
    {
        for ($i = 0; $i < 4; $i++) {
            $this->register(Ward::RELATIONSHIP_CHILD);
        }

        $this->assertNull($this->registry->blockedReason($this->staff, Ward::RELATIONSHIP_WARD));
        $this->assertStringContainsString(
            'maximum of 4 biological children',
            (string) $this->registry->blockedReason($this->staff, Ward::RELATIONSHIP_CHILD),
        );
    }

    public function test_two_wards_is_the_limit(): void
    {
        $this->register(Ward::RELATIONSHIP_WARD);
        $this->register(Ward::RELATIONSHIP_WARD);

        $this->assertStringContainsString(
            'maximum of 2 wards',
            (string) $this->registry->blockedReason($this->staff, Ward::RELATIONSHIP_WARD),
        );
        $this->assertNull($this->registry->blockedReason($this->staff, Ward::RELATIONSHIP_CHILD));
    }

    public function test_children_and_wards_together_stop_at_six(): void
    {
        for ($i = 0; $i < 4; $i++) {
            $this->register(Ward::RELATIONSHIP_CHILD);
        }
        $this->register(Ward::RELATIONSHIP_WARD);
        $this->register(Ward::RELATIONSHIP_WARD);

        $this->assertSame(6, $this->registry->countActive($this->staff, [Ward::RELATIONSHIP_CHILD, Ward::RELATIONSHIP_WARD]));
        $this->assertNotNull($this->registry->blockedReason($this->staff, Ward::RELATIONSHIP_CHILD));
        $this->assertNotNull($this->registry->blockedReason($this->staff, Ward::RELATIONSHIP_WARD));
    }

    public function test_a_deceased_child_frees_a_slot(): void
    {
        for ($i = 0; $i < 4; $i++) {
            $this->register(Ward::RELATIONSHIP_CHILD);
        }
        $this->assertNotNull($this->registry->blockedReason($this->staff, Ward::RELATIONSHIP_CHILD));

        Ward::where('staff_id', $this->staff->id)->first()->update(['deceased_on' => '2026-01-01']);

        $this->assertNull($this->registry->blockedReason($this->staff, Ward::RELATIONSHIP_CHILD));
    }

    public function test_parents_are_uncapped_and_do_not_use_child_or_ward_slots(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->register(Ward::RELATIONSHIP_PARENT);
        }

        $this->assertNull($this->registry->blockedReason($this->staff, Ward::RELATIONSHIP_PARENT));
        $this->assertSame(
            ['spouse' => 1, 'child' => 4, 'legal_ward' => 2],
            $this->registry->remainingSlots($this->staff),
        );
    }

    public function test_remaining_slots_are_squeezed_by_the_combined_limit(): void
    {
        for ($i = 0; $i < 4; $i++) {
            $this->register(Ward::RELATIONSHIP_CHILD);
        }
        $this->register(Ward::RELATIONSHIP_WARD);

        // Five of six used, so only one ward slot is really left even though the ward cap allows one.
        $this->assertSame(
            ['spouse' => 1, 'child' => 0, 'legal_ward' => 1],
            $this->registry->remainingSlots($this->staff),
        );
    }
}
