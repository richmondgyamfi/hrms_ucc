@extends('layouts.app')

@section('title', 'Departmental Request')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Initiate Departmental Request</h1>
            <p class="text-body-md text-on-surface-variant">
                Raise a service request on behalf of your department{{ $staff->department ? ' ('.$staff->department.')' : '' }}.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-body-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 max-w-2xl">
            <form method="POST" action="{{ route('services.servicerequestdepartment.store') }}" class="space-y-4">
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
                        placeholder="e.g. Laboratory Server Upgrade"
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
                <div class="flex gap-3">
                    <a href="{{ route('staff.servicerequest') }}"
                        class="px-6 py-2.5 rounded-xl border border-outline-variant text-on-surface-variant hover:bg-surface-container">Cancel</a>
                    <button type="submit"
                        class="px-8 py-2.5 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">Submit Request</button>
                </div>
            </form>
        </section>
    </main>
@endsection
