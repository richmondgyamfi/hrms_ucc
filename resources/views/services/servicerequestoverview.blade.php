@extends('layouts.app')

@section('title', 'Service Request Queue')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Service Request Queue</h1>
            <p class="text-body-md text-on-surface-variant">Active tickets in the categories you handle.</p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-body-sm">
                {{ session('success') }}
            </div>
        @endif

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-6 py-4 font-label-md text-label-md">Ticket</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Requester</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Category</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Priority</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($tickets as $ticket)
                            <tr class="hover:bg-surface-container-low">
                                <td class="px-6 py-4">
                                    <a href="{{ route('services.ticket.handle', $ticket) }}"
                                        class="text-primary font-medium underline">{{ $ticket->ticket_no }}</a>
                                    <p class="text-body-sm text-on-surface-variant">{{ $ticket->title }}</p>
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    {{ $ticket->staff->fname }} {{ $ticket->staff->lname }}
                                    @if ($ticket->scope === 'department')<span class="text-label-sm">(dept)</span>@endif
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $ticket->category->name }}</td>
                                <td class="px-6 py-4 font-body-sm capitalize {{ in_array($ticket->priority, ['high', 'urgent']) ? 'text-red-700 font-semibold' : 'text-on-surface-variant' }}">
                                    {{ $ticket->priority }}
                                </td>
                                <td class="px-6 py-4">@include('services.partials.ticket-status', ['ticket' => $ticket])</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">
                                    No active tickets in your queue.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="mt-6">{{ $tickets->links() }}</div>
    </main>
@endsection
