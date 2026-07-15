@extends('layouts.app')

@section('title', 'Service Requests')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="font-headline-lg text-headline-lg text-primary">Service Request Center</h1>
                <p class="text-body-md text-on-surface-variant">Raise a ticket and track its progress.</p>
            </div>
            <a href="{{ route('services.servicerequestdepartment') }}"
                class="px-5 py-2.5 rounded-xl border border-primary text-primary text-label-md hover:bg-primary/5">
                Departmental Request
            </a>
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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <section class="lg:col-span-1 bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                <h2 class="font-headline-sm text-headline-sm text-primary mb-4">New Ticket</h2>
                <form method="POST" action="{{ route('staff.servicerequest.store') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Category</label>
                        <select name="service_category_id" required
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            <option value="">Select category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('service_category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Title</label>
                        <input name="title" type="text" required value="{{ old('title') }}"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Priority</label>
                        <select name="priority" required
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Description</label>
                        <textarea name="description" rows="5" required
                            class="w-full px-4 py-2 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">{{ old('description') }}</textarea>
                    </div>
                    <button type="submit"
                        class="w-full py-3 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">Submit Ticket</button>
                </form>
            </section>

            <section
                class="lg:col-span-2 bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
                <div class="p-6 border-b border-outline-variant">
                    <h2 class="font-headline-sm text-headline-sm text-primary">My Tickets</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low text-on-surface-variant">
                                <th class="px-6 py-4 font-label-md text-label-md">Ticket</th>
                                <th class="px-6 py-4 font-label-md text-label-md">Category</th>
                                <th class="px-6 py-4 font-label-md text-label-md">Priority</th>
                                <th class="px-6 py-4 font-label-md text-label-md">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @forelse ($tickets as $ticket)
                                <tr class="hover:bg-surface-container-low">
                                    <td class="px-6 py-4">
                                        <a href="{{ route('staff.servicerequest.show', $ticket) }}"
                                            class="text-primary font-medium underline">{{ $ticket->ticket_no }}</a>
                                        <p class="text-body-sm text-on-surface-variant">{{ $ticket->title }}</p>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $ticket->category->name }}</td>
                                    <td class="px-6 py-4 font-body-sm text-on-surface-variant capitalize">{{ $ticket->priority }}</td>
                                    <td class="px-6 py-4">
                                        @include('services.partials.ticket-status', ['ticket' => $ticket])
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">
                                        No tickets yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
@endsection
