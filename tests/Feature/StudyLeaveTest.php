<?php

namespace Tests\Feature;

use App\Models\JobPosition;
use App\Models\Role;
use App\Models\Staff;
use App\Models\StudyLeaveApplication;
use App\Models\StudyLeaveIntention;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyLeaveTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    /**
     * @return array{0: User, 1: Staff}
     */
    private function staffUser(string $positionType = 'ACADEMIC'): array
    {
        $user = User::factory()->create(['role' => 'staff']);
        $staff = Staff::factory()->create(['user_id' => $user->id]);
        $staff->assignPosition(JobPosition::factory()->create(['type' => $positionType]));

        return [$user, $staff];
    }

    private function userWithRole(string $slug): User
    {
        $user = User::factory()->create(['role' => $slug]);
        $user->roles()->attach(Role::where('slug', $slug)->first());

        return $user;
    }

    public function test_academic_staff_intention_is_flagged_academic(): void
    {
        [$user, $staff] = $this->staffUser('ACADEMIC');

        $this->actingAs($user)->post('/staff/studyleaveintension', [
            'research_area' => 'Quantum Computing',
            'institution' => 'MIT',
            'duration_months' => 24,
            'rationale' => 'Aligned with department goals.',
        ])->assertRedirect(route('staff.studyleaveintension'));

        $intention = StudyLeaveIntention::where('staff_id', $staff->id)->firstOrFail();
        $this->assertTrue($intention->academic);
        $this->assertSame('pending_hod', $intention->status);
    }

    public function test_non_academic_staff_intention_uses_director_route(): void
    {
        [$user, $staff] = $this->staffUser('NON-ACADEMIC');

        $this->actingAs($user)->post('/staff/studyleaveintension', [
            'research_area' => 'Public Administration',
            'institution' => 'GIMPA',
            'duration_months' => 12,
        ]);

        $intention = StudyLeaveIntention::where('staff_id', $staff->id)->firstOrFail();
        $this->assertFalse($intention->academic);
        $this->assertSame(['hod', 'director', 'hr'], $intention->stageChain());
    }

    public function test_cannot_submit_second_open_intention(): void
    {
        [$user, $staff] = $this->staffUser();
        StudyLeaveIntention::factory()->create(['staff_id' => $staff->id, 'status' => 'pending_dean']);

        $this->actingAs($user)->post('/staff/studyleaveintension', [
            'research_area' => 'X',
            'institution' => 'Y',
            'duration_months' => 6,
        ])->assertSessionHasErrors('research_area');
    }

    public function test_application_requires_approved_intention(): void
    {
        [$user] = $this->staffUser();

        $this->actingAs($user)->post('/staff/studyleaveform', [
            'program' => 'PhD Physics',
            'institution' => 'MIT',
            'start_date' => '2026-09-01',
            'end_date' => '2028-08-31',
            'funding_type' => 'full',
        ])->assertSessionHasErrors('program');

        $this->assertDatabaseCount('study_leave_applications', 0);
    }

    public function test_application_computes_bond_as_twice_study_years(): void
    {
        [$user, $staff] = $this->staffUser();
        StudyLeaveIntention::factory()->approved()->create(['staff_id' => $staff->id]);

        $this->actingAs($user)->post('/staff/studyleaveform', [
            'program' => 'PhD Physics',
            'institution' => 'MIT',
            'start_date' => '2026-09-01',
            'end_date' => '2028-08-31', // ~24 months => 2 study years => bond 4
            'funding_type' => 'full',
        ])->assertRedirect(route('staff.studyleaveform'));

        $app = StudyLeaveApplication::where('staff_id', $staff->id)->firstOrFail();
        $this->assertSame(4, $app->bond_years);
    }

    public function test_academic_intention_full_chain(): void
    {
        [, $staff] = $this->staffUser('ACADEMIC');
        $intention = StudyLeaveIntention::factory()->create(['staff_id' => $staff->id, 'academic' => true, 'status' => 'pending_hod']);

        foreach (['hod', 'dean', 'provost', 'hr'] as $stage) {
            $this->actingAs($this->userWithRole($stage))
                ->post(route('studyleave.action', ['intention', $intention->id]), ['decision' => 'approve']);
        }

        $this->assertTrue($intention->fresh()->isApproved());
    }

    public function test_non_academic_intention_skips_dean_and_provost(): void
    {
        [, $staff] = $this->staffUser('NON-ACADEMIC');
        $intention = StudyLeaveIntention::factory()->create(['staff_id' => $staff->id, 'academic' => false, 'status' => 'pending_hod']);

        // Dean cannot act on a non-academic record (stage is director, not dean).
        $this->actingAs($this->userWithRole('hod'))
            ->post(route('studyleave.action', ['intention', $intention->id]), ['decision' => 'approve']);
        $this->assertSame('pending_director', $intention->fresh()->status);

        $this->actingAs($this->userWithRole('dean'))
            ->post(route('studyleave.action', ['intention', $intention->id]), ['decision' => 'approve'])
            ->assertForbidden();

        $this->actingAs($this->userWithRole('director'))
            ->post(route('studyleave.action', ['intention', $intention->id]), ['decision' => 'approve']);
        $this->assertSame('pending_hr', $intention->fresh()->status);
    }

    public function test_intention_queue_page_renders(): void
    {
        [, $staff] = $this->staffUser('ACADEMIC');
        StudyLeaveIntention::factory()->create(['staff_id' => $staff->id, 'academic' => true, 'status' => 'pending_hod']);

        $this->actingAs($this->userWithRole('hod'))->get(route('studyleave.queue', ['intention', 'hod']))
            ->assertOk()
            ->assertSee('Study Intention Approval');
    }

    public function test_guest_redirected(): void
    {
        $this->get('/staff/studyleaveintension')->assertRedirect(route('login'));
    }
}
