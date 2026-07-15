<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceRequestHandlerController extends Controller
{
    /**
     * Category ids the user is entitled to handle (admins handle all).
     *
     * @return array<int, int>
     */
    private function handledCategoryIds(User $user): array
    {
        if (in_array('admin', $user->roleSlugs(), true)) {
            return ServiceCategory::pluck('id')->all();
        }

        return ServiceCategory::whereIn('handler_role', $user->roleSlugs())->pluck('id')->all();
    }

    private function authorizeHandler(User $user, ServiceRequest $ticket): void
    {
        abort_unless(in_array($ticket->service_category_id, $this->handledCategoryIds($user), true), 403);
    }

    public function queue(Request $request): View
    {
        $user = $request->user();
        $categoryIds = $this->handledCategoryIds($user);

        $tickets = ServiceRequest::with(['category', 'staff', 'assignee'])
            ->whereIn('service_category_id', $categoryIds)
            ->active()
            ->orderByRaw("case priority when 'urgent' then 0 when 'high' then 1 when 'medium' then 2 else 3 end")
            ->latest()
            ->paginate(20);

        return view('services.servicerequestoverview', compact('tickets'));
    }

    public function show(Request $request, ServiceRequest $serviceRequest): View
    {
        $this->authorizeHandler($request->user(), $serviceRequest);

        $serviceRequest->load(['category', 'staff', 'assignee', 'comments.user']);
        $categories = ServiceCategory::where('active', true)->orderBy('name')->get();

        return view('services.ticket', ['ticket' => $serviceRequest, 'viewerRole' => 'handler', 'categories' => $categories]);
    }

    public function start(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $this->authorizeHandler($request->user(), $serviceRequest);
        abort_unless($serviceRequest->status === ServiceRequest::STATUS_OPEN, 422);

        $serviceRequest->start($request->user());

        return back()->with('success', 'Ticket moved to In Progress.');
    }

    public function resolve(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $this->authorizeHandler($request->user(), $serviceRequest);
        abort_unless(in_array($serviceRequest->status, [ServiceRequest::STATUS_OPEN, ServiceRequest::STATUS_IN_PROGRESS], true), 422);

        $validated = $request->validate(['note' => ['nullable', 'string', 'max:2000']]);
        $serviceRequest->resolve($request->user(), $validated['note'] ?? null);

        return back()->with('success', 'Ticket resolved.');
    }

    public function reject(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $this->authorizeHandler($request->user(), $serviceRequest);
        abort_unless($serviceRequest->isActive(), 422);

        $validated = $request->validate(['reason' => ['required', 'string', 'max:2000']]);
        $serviceRequest->reject($request->user(), $validated['reason']);

        return back()->with('success', 'Ticket rejected.');
    }

    public function reassign(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $this->authorizeHandler($request->user(), $serviceRequest);

        $validated = $request->validate([
            'service_category_id' => ['nullable', 'integer', 'exists:service_categories,id'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $serviceRequest->reassign($request->user(), $validated['assigned_to'] ?? null, $validated['service_category_id'] ?? null);

        return back()->with('success', 'Ticket reassigned.');
    }

    public function comment(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $this->authorizeHandler($request->user(), $serviceRequest);

        $validated = $request->validate(['body' => ['required', 'string', 'max:2000']]);
        $serviceRequest->addComment($request->user(), $validated['body']);

        return back()->with('success', 'Comment added.');
    }
}
