<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffServiceRequestController extends Controller
{
    private function staffOrFail(Request $request)
    {
        $staff = $request->user()->staff;

        abort_if($staff === null, 403, 'Your account is not linked to a staff profile.');

        return $staff;
    }

    public function index(Request $request): View
    {
        $staff = $this->staffOrFail($request);

        $categories = ServiceCategory::where('active', true)->orderBy('name')->get();
        $tickets = $staff->serviceRequests()->with('category')->latest()->get();

        return view('staff.servicerequest', compact('staff', 'categories', 'tickets'));
    }

    public function store(Request $request): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        $validated = $this->validateTicket($request);

        $staff->serviceRequests()->create([
            'service_category_id' => $validated['service_category_id'],
            'scope' => 'personal',
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => ServiceRequest::STATUS_OPEN,
        ]);

        return redirect()->route('staff.servicerequest')->with('success', 'Service request submitted.');
    }

    public function departmentCreate(Request $request): View
    {
        $staff = $this->staffOrFail($request);
        $categories = ServiceCategory::where('active', true)->orderBy('name')->get();

        return view('services.servicerequestdepartment', compact('staff', 'categories'));
    }

    public function departmentStore(Request $request): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        $validated = $this->validateTicket($request);

        $staff->serviceRequests()->create([
            'service_category_id' => $validated['service_category_id'],
            'scope' => 'department',
            'department' => $staff->department,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => ServiceRequest::STATUS_OPEN,
        ]);

        return redirect()->route('staff.servicerequest')->with('success', 'Departmental request submitted.');
    }

    public function show(Request $request, ServiceRequest $serviceRequest): View
    {
        $staff = $this->staffOrFail($request);

        abort_if($serviceRequest->staff_id !== $staff->id, 403);

        $serviceRequest->load(['category', 'assignee', 'comments.user']);

        return view('services.ticket', ['ticket' => $serviceRequest, 'viewerRole' => 'requester']);
    }

    public function comment(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        abort_if($serviceRequest->staff_id !== $staff->id, 403);

        $validated = $request->validate(['body' => ['required', 'string', 'max:2000']]);
        $serviceRequest->addComment($request->user(), $validated['body']);

        return back()->with('success', 'Comment added.');
    }

    public function cancel(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        abort_if($serviceRequest->staff_id !== $staff->id, 403);
        abort_unless(in_array($serviceRequest->status, [ServiceRequest::STATUS_OPEN, ServiceRequest::STATUS_IN_PROGRESS], true), 422, 'This ticket can no longer be cancelled.');

        $serviceRequest->cancel($request->user());

        return back()->with('success', 'Ticket cancelled.');
    }

    public function close(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        abort_if($serviceRequest->staff_id !== $staff->id, 403);
        abort_unless($serviceRequest->status === ServiceRequest::STATUS_RESOLVED, 422, 'Only a resolved ticket can be closed.');

        $serviceRequest->close($request->user());

        return back()->with('success', 'Ticket closed.');
    }

    /**
     * @return array{service_category_id: int, title: string, description: string, priority: string}
     */
    private function validateTicket(Request $request): array
    {
        return $request->validate([
            'service_category_id' => ['required', 'integer', 'exists:service_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'priority' => ['required', 'in:'.implode(',', ServiceRequest::PRIORITIES)],
        ]);
    }
}
