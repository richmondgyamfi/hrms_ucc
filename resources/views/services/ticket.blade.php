@extends('layouts.app')

@section('title', 'Ticket ' . $ticket->ticket_no)

@php $isHandler = ($viewerRole ?? 'requester') === 'handler'; @endphp

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-6">
            <a href="{{ $isHandler ? route('services.servicerequestoverview') : route('staff.servicerequest') }}"
                class="text-body-sm text-primary underline">← Back</a>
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

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 mb-6">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                <div>
                    <h1 class="font-headline-sm text-headline-sm text-primary">{{ $ticket->title }}</h1>
                    <p class="text-body-sm text-on-surface-variant">
                        {{ $ticket->ticket_no }} · {{ $ticket->category->name }} ·
                        <span class="capitalize">{{ $ticket->priority }} priority</span>
                        @if ($ticket->scope === 'department') · Department: {{ $ticket->department }} @endif
                    </p>
                    @if ($isHandler)
                        <p class="text-body-sm text-on-surface-variant">
                            Requested by {{ $ticket->staff->fname }} {{ $ticket->staff->lname }} ·
                            Assigned to {{ $ticket->assignee?->name ?? 'Unassigned' }}
                        </p>
                    @endif
                </div>
                @include('services.partials.ticket-status', ['ticket' => $ticket])
            </div>
            <p class="text-body-md text-on-surface-variant whitespace-pre-line">{{ $ticket->description }}</p>
        </section>

        {{-- Actions --}}
        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 mb-6">
            <h2 class="font-label-md text-primary mb-3">Actions</h2>
            <div class="flex flex-wrap gap-2">
                @if ($isHandler)
                    @if ($ticket->status === 'open')
                        <form method="POST" action="{{ route('services.ticket.start', $ticket) }}">@csrf
                            <button class="px-4 h-10 rounded-lg bg-primary text-on-primary text-label-md hover:opacity-90">Start work</button>
                        </form>
                    @endif
                    @if (in_array($ticket->status, ['open', 'in_progress']))
                        <form method="POST" action="{{ route('services.ticket.resolve', $ticket) }}" class="flex gap-2">@csrf
                            <input name="note" placeholder="Resolution note (optional)"
                                class="h-10 px-3 rounded border border-outline-variant text-body-sm outline-none" />
                            <button class="px-4 h-10 rounded-lg bg-green-600 text-white text-label-md hover:opacity-90">Resolve</button>
                        </form>
                    @endif
                    @if ($ticket->isActive())
                        <form method="POST" action="{{ route('services.ticket.reject', $ticket) }}" class="flex gap-2">@csrf
                            <input name="reason" placeholder="Reject reason"
                                class="h-10 px-3 rounded border border-outline-variant text-body-sm outline-none" />
                            <button class="px-4 h-10 rounded-lg border border-red-300 text-red-700 text-label-md hover:bg-red-50">Reject</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('services.ticket.reassign', $ticket) }}" class="flex gap-2">@csrf
                        <input type="hidden" name="assigned_to" value="{{ auth()->id() }}" />
                        <select name="service_category_id"
                            class="h-10 px-3 rounded border border-outline-variant text-body-sm outline-none">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected($category->id === $ticket->service_category_id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <button class="px-4 h-10 rounded-lg border border-outline-variant text-on-surface-variant text-label-md hover:bg-surface-container">Reassign to me</button>
                    </form>
                @else
                    @if (in_array($ticket->status, ['open', 'in_progress']))
                        <form method="POST" action="{{ route('staff.servicerequest.cancel', $ticket) }}">@csrf
                            <button class="px-4 h-10 rounded-lg border border-red-300 text-red-700 text-label-md hover:bg-red-50">Cancel ticket</button>
                        </form>
                    @endif
                    @if ($ticket->status === 'resolved')
                        <form method="POST" action="{{ route('staff.servicerequest.close', $ticket) }}">@csrf
                            <button class="px-4 h-10 rounded-lg bg-primary text-on-primary text-label-md hover:opacity-90">Confirm & close</button>
                        </form>
                    @endif
                @endif
            </div>
        </section>

        {{-- Conversation --}}
        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
            <h2 class="font-label-md text-primary mb-4">Activity</h2>
            <div class="space-y-3 mb-5">
                @forelse ($ticket->comments as $comment)
                    <div class="text-body-sm {{ $comment->isStatusChange() ? 'text-on-surface-variant italic' : 'text-on-surface' }}">
                        <span class="font-semibold">{{ $comment->user?->name ?? 'System' }}</span>
                        · {{ $comment->created_at->format('Y-m-d H:i') }}
                        <p>{{ $comment->body }}</p>
                    </div>
                @empty
                    <p class="text-body-sm text-on-surface-variant">No activity yet.</p>
                @endforelse
            </div>
            <form method="POST"
                action="{{ $isHandler ? route('services.ticket.handle.comment', $ticket) : route('staff.servicerequest.comment', $ticket) }}"
                class="flex gap-2">
                @csrf
                <input name="body" required placeholder="Add a comment…"
                    class="flex-1 h-10 px-3 rounded border border-outline-variant text-body-sm outline-none focus:ring-2 focus:ring-tertiary-container" />
                <button class="px-5 h-10 rounded-lg bg-primary text-on-primary text-label-md hover:opacity-90">Send</button>
            </form>
        </section>
    </main>
@endsection
