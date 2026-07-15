@extends('layouts.app')

@section('title', 'Circular Management')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Circular Management</h1>
            <p class="text-body-md text-on-surface-variant">Publish and manage institutional circulars.</p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-body-sm">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-body-sm">
                <ul class="list-disc list-inside space-y-1">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <section class="lg:col-span-1 bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                <h2 class="font-headline-sm text-headline-sm text-primary mb-4">New Circular</h2>
                <form method="POST" action="{{ route('circular.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input name="title" required placeholder="Title" value="{{ old('title') }}"
                        class="w-full h-12 px-4 rounded border border-outline-variant text-body-sm outline-none" />
                    <select name="category" class="w-full h-12 px-4 rounded border border-outline-variant text-body-sm outline-none">
                        <option value="General">General</option>
                        <option value="Administrative">Administrative</option>
                        <option value="Academic">Academic</option>
                    </select>
                    <textarea name="body" rows="6" required placeholder="Circular body…"
                        class="w-full px-4 py-2 rounded border border-outline-variant text-body-sm outline-none">{{ old('body') }}</textarea>
                    <input name="attachment" type="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                        class="w-full h-12 px-2 rounded border border-outline-variant text-body-sm outline-none" />
                    <label class="flex items-center gap-2 text-body-sm text-on-surface-variant">
                        <input type="checkbox" name="publish" value="1" checked class="h-4 w-4" /> Publish immediately
                    </label>
                    <button class="w-full py-3 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">Save Circular</button>
                </form>
            </section>

            <section class="lg:col-span-2 bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
                <div class="p-6 border-b border-outline-variant"><h2 class="font-headline-sm text-headline-sm text-primary">Circular Records</h2></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low text-on-surface-variant">
                                <th class="px-6 py-4 font-label-md text-label-md">Title</th>
                                <th class="px-6 py-4 font-label-md text-label-md text-center">Reads</th>
                                <th class="px-6 py-4 font-label-md text-label-md">Status</th>
                                <th class="px-6 py-4 font-label-md text-label-md"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @forelse ($circulars as $circular)
                                <tr>
                                    <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                        {{ $circular->title }}
                                        <span class="block text-label-sm">{{ $circular->category }} · {{ $circular->created_at->format('Y-m-d') }}</span>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-on-surface-variant text-center">{{ $circular->reads_count }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $circular->is_published ? 'bg-green-50 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                            {{ $circular->is_published ? 'Published' : 'Draft' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <form method="POST" action="{{ route('circular.toggle', $circular) }}">@csrf
                                                <button class="text-primary text-body-sm hover:underline">{{ $circular->is_published ? 'Unpublish' : 'Publish' }}</button>
                                            </form>
                                            <form method="POST" action="{{ route('circular.destroy', $circular) }}" onsubmit="return confirm('Delete this circular?');">
                                                @csrf @method('DELETE')
                                                <button class="text-red-600 text-body-sm hover:underline">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">No circulars yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="mt-6">{{ $circulars->links() }}</div>
    </main>
@endsection
