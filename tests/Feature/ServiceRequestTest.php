<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceRequestTest extends TestCase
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

    /**
     * @return array{0: User, 1: Staff}
     */
    private function staffUser(): array
    {
        $user = User::factory()->create(['role' => 'staff']);
        $staff = Staff::factory()->create(['user_id' => $user->id, 'department' => 'Mathematics']);

        return [$user, $staff];
    }

    public function test_staff_can_submit_a_ticket(): void
    {
        [$user, $staff] = $this->staffUser();
        $category = ServiceCategory::factory()->withHandler('it')->create();

        $this->actingAs($user)->post('/staff/servicerequest', [
            'service_category_id' => $category->id,
            'title' => 'Laptop will not boot',
            'description' => 'Blue screen on startup.',
            'priority' => 'high',
        ])->assertRedirect(route('staff.servicerequest'));

        $ticket = ServiceRequest::where('staff_id', $staff->id)->firstOrFail();
        $this->assertSame('open', $ticket->status);
        $this->assertSame('personal', $ticket->scope);
        $this->assertStringStartsWith('SR-', $ticket->ticket_no);
    }

    public function test_department_request_sets_scope_and_department(): void
    {
        [$user, $staff] = $this->staffUser();
        $category = ServiceCategory::factory()->withHandler('procurement')->create();

        $this->actingAs($user)->post('/servicerequestdepartment', [
            'service_category_id' => $category->id,
            'title' => 'Bulk toner order',
            'description' => 'Need 20 cartridges.',
            'priority' => 'medium',
        ])->assertRedirect(route('staff.servicerequest'));

        $ticket = ServiceRequest::where('staff_id', $staff->id)->firstOrFail();
        $this->assertSame('department', $ticket->scope);
        $this->assertSame('Mathematics', $ticket->department);
    }

    public function test_handler_only_sees_tickets_in_their_category(): void
    {
        $itCat = ServiceCategory::factory()->withHandler('it')->create();
        $procCat = ServiceCategory::factory()->withHandler('procurement')->create();
        ServiceRequest::factory()->create(['service_category_id' => $itCat->id, 'title' => 'IT ticket']);
        ServiceRequest::factory()->create(['service_category_id' => $procCat->id, 'title' => 'Procurement ticket']);

        $this->actingAs($this->userWithRole('it'))->get('/servicerequestoverview')
            ->assertOk()
            ->assertSee('IT ticket')
            ->assertDontSee('Procurement ticket');
    }

    public function test_handler_can_progress_ticket_and_requester_closes(): void
    {
        [$requester, $staff] = $this->staffUser();
        $category = ServiceCategory::factory()->withHandler('it')->create();
        $ticket = ServiceRequest::factory()->create(['staff_id' => $staff->id, 'service_category_id' => $category->id]);
        $handler = $this->userWithRole('it');

        $this->actingAs($handler)->post(route('services.ticket.start', $ticket))->assertRedirect();
        $this->assertSame('in_progress', $ticket->fresh()->status);

        $this->actingAs($handler)->post(route('services.ticket.resolve', $ticket), ['note' => 'Reimaged.']);
        $this->assertSame('resolved', $ticket->fresh()->status);

        $this->actingAs($requester)->post(route('staff.servicerequest.close', $ticket));
        $this->assertSame('closed', $ticket->fresh()->status);
    }

    public function test_handler_cannot_act_on_other_category(): void
    {
        $procCat = ServiceCategory::factory()->withHandler('procurement')->create();
        $ticket = ServiceRequest::factory()->create(['service_category_id' => $procCat->id]);

        $this->actingAs($this->userWithRole('it'))->post(route('services.ticket.start', $ticket))
            ->assertForbidden();
    }

    public function test_reassign_reroutes_category(): void
    {
        $itCat = ServiceCategory::factory()->withHandler('it')->create();
        $maintCat = ServiceCategory::factory()->withHandler('maintenance')->create();
        $ticket = ServiceRequest::factory()->create(['service_category_id' => $itCat->id]);
        $handler = $this->userWithRole('it');

        $this->actingAs($handler)->post(route('services.ticket.reassign', $ticket), [
            'service_category_id' => $maintCat->id,
        ])->assertRedirect();

        $this->assertSame($maintCat->id, $ticket->fresh()->service_category_id);
    }

    public function test_requester_can_comment_and_cancel(): void
    {
        [$requester, $staff] = $this->staffUser();
        $ticket = ServiceRequest::factory()->create(['staff_id' => $staff->id]);

        $this->actingAs($requester)->post(route('staff.servicerequest.comment', $ticket), ['body' => 'Any update?']);
        $this->assertDatabaseHas('service_request_comments', ['service_request_id' => $ticket->id, 'body' => 'Any update?']);

        $this->actingAs($requester)->post(route('staff.servicerequest.cancel', $ticket));
        $this->assertSame('cancelled', $ticket->fresh()->status);
    }

    public function test_requester_cannot_view_others_ticket(): void
    {
        [$requester] = $this->staffUser();
        $ticket = ServiceRequest::factory()->create();

        $this->actingAs($requester)->get(route('staff.servicerequest.show', $ticket))->assertForbidden();
    }

    public function test_guest_redirected(): void
    {
        $this->get('/staff/servicerequest')->assertRedirect(route('login'));
    }
}
