<?php

namespace Tests\Unit;

use App\Models\Holiday;
use App\Models\LeaveGroupRule;
use App\Services\LeaveDayCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Counting rules and the holiday calendar are HR configuration now, so these read the database
 * rather than a hardcoded rule.
 */
class LeaveDayCalculatorTest extends TestCase
{
    use RefreshDatabase;

    private LeaveDayCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new LeaveDayCalculator;

        // The rules the migration seeds are the behaviour that used to be hardcoded:
        // Senior Members are charged for weekends, other groups are not.
    }

    private function days(string $start, string $end, ?string $group): int
    {
        return $this->calculator->countDays(Carbon::parse($start), Carbon::parse($end), $group);
    }

    private function resumption(string $end): string
    {
        return $this->calculator->resumptionDate(Carbon::parse($end))->toDateString();
    }

    public function test_working_days_exclude_weekends_for_junior_and_senior_staff(): void
    {
        // Mon 2026-06-01 to Fri 2026-06-05.
        $this->assertSame(5, $this->days('2026-06-01', '2026-06-05', 'SS'));
        $this->assertSame(5, $this->days('2026-06-01', '2026-06-05', 'JS'));

        // Mon to Sun spans a weekend, which is not charged.
        $this->assertSame(5, $this->days('2026-06-01', '2026-06-07', 'SS'));
    }

    public function test_senior_members_are_charged_for_weekends(): void
    {
        $this->assertSame(7, $this->days('2026-06-01', '2026-06-07', 'SM'));
    }

    public function test_a_single_day_counts_as_one(): void
    {
        $this->assertSame(1, $this->days('2026-06-03', '2026-06-03', 'SS'));
    }

    public function test_a_weekend_only_range_costs_junior_staff_nothing(): void
    {
        $this->assertSame(0, $this->days('2026-06-06', '2026-06-07', 'JS'));
    }

    public function test_an_end_before_the_start_counts_nothing(): void
    {
        $this->assertSame(0, $this->days('2026-06-05', '2026-06-01', 'SS'));
    }

    public function test_an_unknown_group_is_not_charged_for_weekends(): void
    {
        $this->assertSame(5, $this->days('2026-06-01', '2026-06-07', null));
    }

    public function test_a_holiday_inside_the_period_is_not_charged(): void
    {
        Holiday::factory()->on('2026-06-03')->create(); // Wednesday

        $this->assertSame(4, $this->days('2026-06-01', '2026-06-05', 'SS'));
    }

    public function test_a_holiday_is_not_charged_to_senior_members_either(): void
    {
        Holiday::factory()->on('2026-06-03')->create();

        $this->assertSame(6, $this->days('2026-06-01', '2026-06-07', 'SM'));
    }

    public function test_a_holiday_hr_marked_as_not_deducted_is_still_charged(): void
    {
        Holiday::factory()->on('2026-06-03')->notDeducted()->create();

        $this->assertSame(5, $this->days('2026-06-01', '2026-06-05', 'SS'));
    }

    public function test_a_holiday_on_a_weekend_is_not_credited_twice(): void
    {
        Holiday::factory()->on('2026-06-06')->create(); // Saturday

        // The Saturday was never charged to SS, so the holiday changes nothing.
        $this->assertSame(5, $this->days('2026-06-01', '2026-06-07', 'SS'));

        // For SM the Saturday was charged, so the holiday takes it back.
        $this->assertSame(6, $this->days('2026-06-01', '2026-06-07', 'SM'));
    }

    public function test_holidays_outside_the_period_are_ignored(): void
    {
        Holiday::factory()->on('2026-07-01')->create();

        $this->assertSame(5, $this->days('2026-06-01', '2026-06-05', 'SS'));
    }

    public function test_counting_follows_hr_configuration(): void
    {
        LeaveGroupRule::where('staff_group', 'SS')->update(['counts_weekends' => true]);

        $this->assertSame(7, $this->days('2026-06-01', '2026-06-07', 'SS'));
    }

    public function test_resumption_is_the_next_working_day(): void
    {
        // Leave ends Wednesday, so back on Thursday.
        $this->assertSame('2026-06-04', $this->resumption('2026-06-03'));
    }

    public function test_resumption_after_a_friday_is_the_monday(): void
    {
        $this->assertSame('2026-06-08', $this->resumption('2026-06-05'));
    }

    public function test_resumption_never_lands_on_a_weekend_even_for_senior_members(): void
    {
        // Leave ends Saturday: a Senior Member is charged for it, but still resumes on Monday.
        $this->assertSame('2026-06-08', $this->resumption('2026-06-06'));
    }

    public function test_resumption_skips_past_a_holiday(): void
    {
        Holiday::factory()->on('2026-06-08')->create(); // the Monday

        $this->assertSame('2026-06-09', $this->resumption('2026-06-05'));
    }

    public function test_resumption_skips_a_run_of_holidays_and_a_weekend(): void
    {
        // Leave ends Thu 24 Dec; Christmas falls Friday, then the weekend, then a Monday holiday.
        Holiday::factory()->on('2026-12-25')->create();
        Holiday::factory()->on('2026-12-28')->create();

        $this->assertSame('2026-12-29', $this->resumption('2026-12-24'));
    }
}
