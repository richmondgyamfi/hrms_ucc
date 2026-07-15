<?php

namespace Tests\Feature;

use App\Models\PartTimeClaim;
use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClaimApprovalTest extends TestCase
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

    private function claim(string $status = 'pending_hod'): PartTimeClaim
    {
        return PartTimeClaim::factory()->create([
            'staff_id' => Staff::factory()->create()->id,
            'status' => $status,
            'total_amount' => 1600,
        ]);
    }

    public function test_full_chain_hod_dean_provost_finance_pays(): void
    {
        $claim = $this->claim('pending_hod');

        $this->actingAs($this->userWithRole('hod'))
            ->post(route('claim.action', $claim), ['decision' => 'approve'])
            ->assertRedirect(route('claim.queue', 'hod'));
        $this->assertSame('pending_dean', $claim->fresh()->status);

        $this->actingAs($this->userWithRole('dean'))
            ->post(route('claim.action', $claim), ['decision' => 'approve']);
        $this->assertSame('pending_provost', $claim->fresh()->status);

        $this->actingAs($this->userWithRole('provost'))
            ->post(route('claim.action', $claim), ['decision' => 'approve']);
        $this->assertSame('pending_finance', $claim->fresh()->status);

        $finance = $this->userWithRole('finance');
        $this->actingAs($finance)->post(route('claim.action', $claim), ['decision' => 'approve']);

        $fresh = $claim->fresh();
        $this->assertTrue($fresh->isPaid());
        $this->assertSame($finance->id, $fresh->paid_by);
        $this->assertNotNull($fresh->paid_at);
    }

    public function test_wrong_role_cannot_action_stage(): void
    {
        $claim = $this->claim('pending_finance');

        $this->actingAs($this->userWithRole('hod'))
            ->post(route('claim.action', $claim), ['decision' => 'approve'])
            ->assertForbidden();
    }

    public function test_reject_requires_comment_and_is_terminal(): void
    {
        $claim = $this->claim('pending_dean');

        $this->actingAs($this->userWithRole('dean'))
            ->post(route('claim.action', $claim), ['decision' => 'reject'])
            ->assertSessionHasErrors('comment');

        $this->actingAs($this->userWithRole('dean'))
            ->post(route('claim.action', $claim), ['decision' => 'reject', 'comment' => 'Over cap']);
        $this->assertTrue($claim->fresh()->isRejected());
    }

    public function test_finance_queue_page_renders(): void
    {
        $this->claim('pending_finance');

        $this->actingAs($this->userWithRole('finance'))->get('/financeclaimapproval')
            ->assertOk()
            ->assertSee('Finance Claim Approval');
    }

    public function test_hod_queue_page_renders(): void
    {
        $this->claim('pending_hod');

        $this->actingAs($this->userWithRole('hod'))->get('/hodclaimapproval')
            ->assertOk()
            ->assertSee('HOD Claim Approval');
    }
}
