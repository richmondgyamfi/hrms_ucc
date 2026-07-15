<?php

namespace Tests\Unit;

use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceRequestLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private function ticket(string $status = ServiceRequest::STATUS_OPEN): ServiceRequest
    {
        return ServiceRequest::factory()->create([
            'staff_id' => Staff::factory()->create()->id,
            'service_category_id' => ServiceCategory::factory()->withHandler('it')->create()->id,
            'status' => $status,
        ]);
    }

    public function test_ticket_number_is_generated(): void
    {
        $ticket = $this->ticket();

        $this->assertStringStartsWith('SR-', $ticket->ticket_no);
    }

    public function test_full_lifecycle_open_to_closed(): void
    {
        $ticket = $this->ticket();
        $handler = User::factory()->create();
        $requester = User::factory()->create();

        $ticket->start($handler);
        $this->assertSame(ServiceRequest::STATUS_IN_PROGRESS, $ticket->fresh()->status);
        $this->assertSame($handler->id, $ticket->fresh()->assigned_to);

        $ticket->resolve($handler, 'Replaced the cable.');
        $this->assertSame(ServiceRequest::STATUS_RESOLVED, $ticket->fresh()->status);
        $this->assertNotNull($ticket->fresh()->resolved_at);

        $ticket->close($requester);
        $this->assertSame(ServiceRequest::STATUS_CLOSED, $ticket->fresh()->status);
        $this->assertNotNull($ticket->fresh()->closed_at);

        // Each transition logs a status-change comment.
        $this->assertSame(3, $ticket->comments()->whereNotNull('status_change')->count());
    }

    public function test_reject_and_cancel(): void
    {
        $rejected = $this->ticket();
        $rejected->reject(User::factory()->create(), 'Out of scope');
        $this->assertSame(ServiceRequest::STATUS_REJECTED, $rejected->fresh()->status);

        $cancelled = $this->ticket();
        $cancelled->cancel(User::factory()->create());
        $this->assertSame(ServiceRequest::STATUS_CANCELLED, $cancelled->fresh()->status);
    }

    public function test_reassign_changes_category_and_assignee(): void
    {
        $ticket = $this->ticket();
        $newCategory = ServiceCategory::factory()->withHandler('maintenance')->create();
        $assignee = User::factory()->create();

        $ticket->reassign(User::factory()->create(), $assignee->id, $newCategory->id);

        $this->assertSame($newCategory->id, $ticket->fresh()->service_category_id);
        $this->assertSame($assignee->id, $ticket->fresh()->assigned_to);
    }

    public function test_add_comment(): void
    {
        $ticket = $this->ticket();
        $ticket->addComment(User::factory()->create(), 'Any update?');

        $this->assertSame('Any update?', $ticket->comments()->whereNull('status_change')->first()->body);
    }
}
