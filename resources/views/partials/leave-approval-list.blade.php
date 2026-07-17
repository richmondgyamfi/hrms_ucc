{{--
    Personal leave approval queue: the applications whose current step names this user, or names
    a principal who has made them a sub-approver.
    Expects: $applications (paginator)
--}}
<main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
    <div class="mb-8">
        <h1 class="font-headline-lg text-headline-lg text-primary">Leave Approval</h1>
        <p class="text-body-md text-on-surface-variant">Leave applications awaiting your decision.</p>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-body-sm">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-body-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant">
                        <th class="px-6 py-4 font-label-md text-label-md">Staff</th>
                        <th class="px-6 py-4 font-label-md text-label-md">Department</th>
                        <th class="px-6 py-4 font-label-md text-label-md">Type</th>
                        <th class="px-6 py-4 font-label-md text-label-md">Dates</th>
                        <th class="px-6 py-4 font-label-md text-label-md text-center">Days</th>
                        <th class="px-6 py-4 font-label-md text-label-md">Your role</th>
                        <th class="px-6 py-4 font-label-md text-label-md">Reason</th>
                        <th class="px-6 py-4 font-label-md text-label-md text-right">Decision</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($applications as $app)
                        {{-- Read the eager-loaded steps; currentStep() would re-query per row. --}}
                        @php($step = $app->approvalSteps->firstWhere('status', \App\Models\ApprovalStep::STATUS_PENDING))
                        <tr>
                            <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                {{ $app->staff->fname }} {{ $app->staff->lname }}
                                <span class="block text-label-sm">{{ $app->staff->staff_no }}</span>
                            </td>
                            <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                {{ $app->staff->departmentNode?->name ?? $app->staff->department ?? '—' }}
                            </td>
                            <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $app->leaveType->name }}</td>
                            <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                {{ $app->start_date->format('Y-m-d') }} → {{ $app->end_date->format('Y-m-d') }}
                            </td>
                            <td class="px-6 py-4 font-body-sm text-on-surface-variant text-center">{{ $app->days }}</td>
                            <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                <span class="inline-block px-2 py-1 rounded bg-surface-container text-label-sm">
                                    {{ \App\Models\LeaveApplication::stageLabel($step?->stage ?? '') }}
                                </span>
                                @if ($step && $step->approver_user_id && $step->approver_user_id !== auth()->id())
                                    <span class="block text-label-sm mt-1">
                                        as sub-approver for {{ $step->approver?->name }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $app->reason ?? '—' }}</td>
                            <td class="px-6 py-4">
                                <form method="POST" action="{{ route('leave.action', $app) }}"
                                    class="flex flex-col md:flex-row items-stretch md:items-center gap-2 justify-end">
                                    @csrf
                                    <input type="text" name="rejection_reason" placeholder="Reason (if rejecting)"
                                        class="h-10 px-3 rounded border border-outline-variant text-body-sm outline-none focus:ring-2 focus:ring-tertiary-container" />
                                    <button type="submit" name="decision" value="approve"
                                        class="px-4 h-10 rounded-lg bg-primary text-on-primary text-label-md hover:opacity-90">
                                        Approve
                                    </button>
                                    <button type="submit" name="decision" value="reject"
                                        class="px-4 h-10 rounded-lg border border-red-300 text-red-700 text-label-md hover:bg-red-50">
                                        Reject
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">
                                No applications awaiting your action.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-6">
            {{ $applications->links() }}
        </div>
    </section>
</main>
