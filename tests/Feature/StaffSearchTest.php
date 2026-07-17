<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Staff;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    private function mathematics(): Department
    {
        return Department::factory()->department()->create(['name' => 'Mathematics']);
    }

    /**
     * Ada Lovelace, staff AA-100, in Mathematics.
     */
    private function ada(?Department $unit = null): Staff
    {
        return Staff::factory()
            ->inDepartment($unit ?? $this->mathematics())
            ->create([
                'staff_no' => 'AA-100',
                'fname' => 'Ada',
                'lname' => 'Lovelace',
                'email' => 'ada@ucc.edu.gh',
                'position' => 'Senior Lecturer',
                'status' => 'Active',
            ]);
    }

    private function grace(?Department $unit = null): Staff
    {
        return Staff::factory()
            ->inDepartment($unit ?? Department::factory()->department()->create(['name' => 'Physics']))
            ->create([
                'staff_no' => 'BB-200',
                'fname' => 'Grace',
                'lname' => 'Hopper',
                'email' => 'grace@ucc.edu.gh',
                'position' => 'Professor',
                'status' => 'Retired',
            ]);
    }

    public function test_search_matches_a_staff_number(): void
    {
        $this->ada();
        $this->grace();

        $this->get('/staffmanagement?search=AA-100')
            ->assertOk()
            ->assertSee('Ada')
            ->assertDontSee('BB-200');
    }

    public function test_search_matches_a_first_or_last_name(): void
    {
        $this->ada();
        $this->grace();

        $this->get('/staffmanagement?search=Lovelace')->assertOk()->assertSee('AA-100')->assertDontSee('BB-200');
        $this->get('/staffmanagement?search=Grace')->assertOk()->assertSee('BB-200')->assertDontSee('AA-100');
    }

    public function test_search_matches_a_full_name(): void
    {
        $this->ada();
        $this->grace();

        $this->get('/staffmanagement?search=Ada Lovelace')
            ->assertOk()
            ->assertSee('AA-100')
            ->assertDontSee('BB-200');
    }

    public function test_search_matches_an_email(): void
    {
        $this->ada();
        $this->grace();

        $this->get('/staffmanagement?search=ada@ucc.edu.gh')
            ->assertOk()
            ->assertSee('AA-100')
            ->assertDontSee('BB-200');
    }

    public function test_search_matches_a_position(): void
    {
        $this->ada();
        $this->grace();

        $this->get('/staffmanagement?search=Professor')
            ->assertOk()
            ->assertSee('BB-200')
            ->assertDontSee('AA-100');
    }

    public function test_search_matches_the_unit_a_staff_member_is_placed_in(): void
    {
        $this->ada();
        $this->grace();

        $this->get('/staffmanagement?search=Mathematics')
            ->assertOk()
            ->assertSee('AA-100')
            ->assertDontSee('BB-200');
    }

    public function test_search_is_case_insensitive(): void
    {
        $this->ada();

        $this->get('/staffmanagement?search=lovelace')->assertOk()->assertSee('AA-100');
    }

    public function test_a_search_with_no_matches_offers_to_clear_the_filters(): void
    {
        $this->ada();

        $this->get('/staffmanagement?search=nobodyhere')
            ->assertOk()
            ->assertSee('No staff match your filters')
            ->assertSee('Clear filters')
            ->assertDontSee('AA-100');
    }

    public function test_wildcards_in_the_term_are_treated_as_text(): void
    {
        $this->ada();

        // An unescaped % would match every row.
        $this->get('/staffmanagement?search=%')
            ->assertOk()
            ->assertSee('No staff match your filters')
            ->assertDontSee('AA-100');
    }

    public function test_an_underscore_in_the_term_still_finds_the_record(): void
    {
        Staff::factory()->inDepartment($this->mathematics())->create([
            'staff_no' => 'CC-300',
            'fname' => 'Ada',
            'lname' => 'Byron',
            'email' => 'ada_l@ucc.edu.gh',
        ]);

        // Underscores are ordinary characters in an email, not single-character wildcards.
        $this->get('/staffmanagement?search=ada_l')->assertOk()->assertSee('CC-300');
    }

    public function test_an_underscore_is_not_treated_as_a_wildcard(): void
    {
        $this->ada();

        // "Ad_" would match "Ada" if the underscore reached the database unescaped.
        $this->get('/staffmanagement?search=Ad_')
            ->assertOk()
            ->assertSee('No staff match your filters')
            ->assertDontSee('AA-100');
    }

    public function test_the_list_can_be_filtered_by_status(): void
    {
        $this->ada();
        $this->grace();

        $this->get('/staffmanagement?status=Retired')
            ->assertOk()
            ->assertSee('BB-200')
            ->assertDontSee('AA-100');
    }

    public function test_the_list_can_be_filtered_by_unit(): void
    {
        $maths = $this->mathematics();
        $this->ada($maths);
        $this->grace();

        $this->get('/staffmanagement?department_id='.$maths->id)
            ->assertOk()
            ->assertSee('AA-100')
            ->assertDontSee('BB-200');
    }

    public function test_filters_combine(): void
    {
        $this->ada();
        $this->grace();

        // Grace is Retired, so an Active + "Professor" search matches nobody.
        $this->get('/staffmanagement?search=Professor&status=Active')
            ->assertOk()
            ->assertDontSee('BB-200');
    }

    public function test_an_unknown_status_is_ignored_rather_than_filtering_everything_out(): void
    {
        $this->ada();

        $this->get('/staffmanagement?status=Bogus')->assertOk()->assertSee('AA-100');
    }

    public function test_the_list_can_be_sorted(): void
    {
        $this->ada();
        $this->grace();

        $ascending = $this->get('/staffmanagement?sort=staff_no&dir=asc')->assertOk()->getContent();
        $descending = $this->get('/staffmanagement?sort=staff_no&dir=desc')->assertOk()->getContent();

        $this->assertLessThan(
            strpos($ascending, 'BB-200'),
            strpos($ascending, 'AA-100'),
            'Ascending puts AA-100 first.',
        );
        $this->assertLessThan(
            strpos($descending, 'AA-100'),
            strpos($descending, 'BB-200'),
            'Descending puts BB-200 first.',
        );
    }

    public function test_an_unknown_sort_column_falls_back_instead_of_erroring(): void
    {
        $this->ada();

        // A hand-edited URL must not reach the query builder as a column name.
        $this->get('/staffmanagement?sort=staff.password&dir=drop')->assertOk()->assertSee('AA-100');
    }

    public function test_sorting_keeps_the_active_search(): void
    {
        $this->ada();
        $this->grace();

        $this->get('/staffmanagement?search=Lovelace&sort=staff_no&dir=asc')
            ->assertOk()
            ->assertSee('AA-100')
            ->assertDontSee('BB-200');
    }

    public function test_pagination_keeps_the_active_search(): void
    {
        Staff::factory()->count(20)->create(['status' => 'Active', 'fname' => 'Zulu']);
        $this->ada();

        $this->get('/staffmanagement?search=Zulu&page=2')
            ->assertOk()
            ->assertSee('search=Zulu')
            ->assertDontSee('AA-100');
    }
}
