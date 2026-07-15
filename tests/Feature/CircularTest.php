<?php

namespace Tests\Feature;

use App\Models\Circular;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CircularTest extends TestCase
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

    public function test_hr_can_publish_a_circular(): void
    {
        $this->actingAs($this->userWithRole('hr'))->post(route('circular.store'), [
            'title' => 'Holiday Notice',
            'category' => 'Administrative',
            'body' => 'The university will be closed on Friday.',
            'publish' => '1',
        ])->assertRedirect(route('circular.circular'));

        $this->assertDatabaseHas('circulars', ['title' => 'Holiday Notice', 'is_published' => true]);
    }

    public function test_non_hr_cannot_publish(): void
    {
        $this->actingAs($this->userWithRole('staff'))->post(route('circular.store'), [
            'title' => 'X', 'body' => 'Y',
        ])->assertForbidden();
    }

    public function test_staff_feed_shows_only_published(): void
    {
        Circular::factory()->create(['title' => 'Published One']);
        Circular::factory()->draft()->create(['title' => 'Draft One']);

        $this->actingAs($this->userWithRole('staff'))->get('/staff/circular')
            ->assertOk()
            ->assertSee('Published One')
            ->assertDontSee('Draft One');
    }

    public function test_viewing_a_circular_marks_it_read(): void
    {
        $user = $this->userWithRole('staff');
        $circular = Circular::factory()->create();

        $this->assertFalse($circular->isReadBy($user));

        $this->actingAs($user)->get(route('staff.circular.show', $circular))->assertOk();

        $this->assertTrue($circular->fresh()->isReadBy($user));
    }

    public function test_cannot_view_unpublished_circular(): void
    {
        $circular = Circular::factory()->draft()->create();

        $this->actingAs($this->userWithRole('staff'))->get(route('staff.circular.show', $circular))->assertNotFound();
    }

    public function test_hr_can_toggle_and_delete(): void
    {
        $hr = $this->userWithRole('hr');
        $circular = Circular::factory()->create();

        $this->actingAs($hr)->post(route('circular.toggle', $circular));
        $this->assertFalse($circular->fresh()->is_published);

        $this->actingAs($hr)->delete(route('circular.destroy', $circular));
        $this->assertModelMissing($circular);
    }

    public function test_circularview_nav_redirects_to_feed(): void
    {
        $this->actingAs($this->userWithRole('staff'))->get('/staff/circularview')
            ->assertRedirect(route('staff.circular'));
    }
}
