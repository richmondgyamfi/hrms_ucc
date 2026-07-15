@extends('layouts.app')

@section('title', 'Staff Appraisal')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Performance Appraisal</h1>
            <p class="text-body-md text-on-surface-variant">
                {{ $openCycle ? 'Current cycle: '.$openCycle->name : 'No appraisal cycle is currently open.' }}
            </p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-body-sm">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-body-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        @if ($openCycle)
            @if (! $current)
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 mb-8">
                    <p class="text-body-md text-on-surface-variant mb-4">You have not started your appraisal for this cycle.</p>
                    <form method="POST" action="{{ route('staff.staffappraisal.start') }}">@csrf
                        <button class="px-8 py-3 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">Start Self-Assessment</button>
                    </form>
                </section>
            @elseif ($current->isSelfAssessment())
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 mb-8">
                    <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Self-Assessment</h2>
                    <form method="POST" action="{{ route('staff.staffappraisal.self', $current) }}" class="space-y-6">
                        @csrf
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="font-label-md text-primary">Goals / KPIs (weight % + self-rating 1–5)</h3>
                                <button type="button" id="addGoal" class="px-4 h-9 rounded-lg border border-primary text-primary text-label-md">+ Add goal</button>
                            </div>
                            <div id="goalRows" class="space-y-2"></div>
                        </div>

                        <div>
                            <h3 class="font-label-md text-primary mb-2">Competencies (self-rating 1–5)</h3>
                            <div class="space-y-2">
                                @foreach ($competencies as $competency)
                                    <div class="flex items-center gap-3">
                                        <span class="flex-1 text-body-sm text-on-surface-variant">{{ $competency->name }}</span>
                                        <select name="competencies[{{ $competency->id }}][self_rating]"
                                            class="h-10 px-3 rounded border border-outline-variant text-body-sm outline-none">
                                            <option value="">–</option>
                                            @for ($i = 1; $i <= 5; $i++)<option value="{{ $i }}">{{ $i }}</option>@endfor
                                        </select>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Overall Comment</label>
                            <textarea name="self_overall_comment" rows="4"
                                class="w-full px-4 py-2 rounded border border-outline-variant outline-none">{{ old('self_overall_comment') }}</textarea>
                        </div>

                        <button type="submit" class="px-8 py-3 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">Submit to Supervisor</button>
                    </form>
                </section>

                <script>
                    (function() {
                        let i = 0;
                        const rows = document.getElementById('goalRows');

                        function addRow() {
                            const div = document.createElement('div');
                            div.className = 'flex flex-col md:flex-row gap-2';
                            div.innerHTML =
                                '<input name="goals[' + i + '][description]" required placeholder="Goal / KPI" class="flex-1 h-10 px-3 rounded border border-outline-variant text-body-sm outline-none">' +
                                '<input name="goals[' + i + '][weight]" type="number" min="0" max="100" required placeholder="Weight %" class="w-28 h-10 px-3 rounded border border-outline-variant text-body-sm outline-none">' +
                                '<select name="goals[' + i + '][self_rating]" required class="w-24 h-10 px-3 rounded border border-outline-variant text-body-sm outline-none"><option value="">Rate</option><option>1</option><option>2</option><option>3</option><option>4</option><option>5</option></select>' +
                                '<button type="button" class="rm text-red-600 px-2">&times;</button>';
                            rows.appendChild(div);
                            div.querySelector('.rm').addEventListener('click', () => div.remove());
                            i++;
                        }
                        document.getElementById('addGoal').addEventListener('click', addRow);
                        addRow();
                    })();
                </script>
            @elseif ($current->isSupervisorReview())
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 mb-8">
                    <p class="text-body-md text-on-surface-variant">
                        Your self-assessment has been submitted and is with your supervisor for review.
                        Self-score: <strong>{{ $current->self_score ?? '—' }}/5</strong>.
                    </p>
                </section>
            @elseif ($current->isStaffComment())
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 mb-8">
                    <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Supervisor Review — Your Final Comment</h2>
                    <dl class="grid grid-cols-2 gap-3 text-body-sm mb-4">
                        <div><dt class="text-on-surface-variant">Self-score</dt><dd class="font-semibold">{{ $current->self_score ?? '—' }}/5</dd></div>
                        <div><dt class="text-on-surface-variant">Supervisor score</dt><dd class="font-semibold">{{ $current->supervisor_score ?? '—' }}/5</dd></div>
                    </dl>
                    @if ($current->supervisor_comment)
                        <p class="text-body-sm text-on-surface-variant mb-4"><strong>Supervisor:</strong> “{{ $current->supervisor_comment }}”</p>
                    @endif
                    <form method="POST" action="{{ route('staff.staffappraisal.comment', $current) }}" class="space-y-3">
                        @csrf
                        <label class="font-label-md text-label-md text-on-surface-variant">Your final comment</label>
                        <textarea name="staff_final_comment" rows="4"
                            class="w-full px-4 py-2 rounded border border-outline-variant outline-none"></textarea>
                        <button type="submit" class="px-8 py-3 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">Complete Appraisal</button>
                    </form>
                </section>
            @else
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 mb-8">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="font-headline-sm text-headline-sm text-primary">Completed</h2>
                        <span class="px-3 py-1 rounded-full bg-green-50 text-green-800 border border-green-200 text-[12px] font-bold">
                            Final score: {{ $current->final_score ?? '—' }}/5
                        </span>
                    </div>
                    @if ($current->supervisor_comment)<p class="text-body-sm text-on-surface-variant"><strong>Supervisor:</strong> “{{ $current->supervisor_comment }}”</p>@endif
                    @if ($current->staff_final_comment)<p class="text-body-sm text-on-surface-variant mt-1"><strong>You:</strong> “{{ $current->staff_final_comment }}”</p>@endif
                </section>
            @endif
        @endif

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
            <div class="p-6 border-b border-outline-variant"><h2 class="font-headline-sm text-headline-sm text-primary">Past Appraisals</h2></div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-6 py-4 font-label-md text-label-md">Cycle</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Final Score</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Completed</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($history as $appraisal)
                            <tr>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $appraisal->cycle->name }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $appraisal->final_score ?? '—' }}/5</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $appraisal->completed_at?->format('Y-m-d') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">No completed appraisals yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
@endsection
