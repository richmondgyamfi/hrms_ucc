<?php

namespace App\Http\Controllers;

use App\Models\Circular;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CircularController extends Controller
{
    private function authorizePublisher(Request $request): void
    {
        $user = $request->user();
        abort_unless($user?->hasRole('hr') || $user?->hasRole('admin'), 403);
    }

    public function index(Request $request): View
    {
        $this->authorizePublisher($request);

        $circulars = Circular::withCount('reads')->latest()->paginate(20);

        return view('circular.circular', compact('circulars'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizePublisher($request);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:50'],
            'body' => ['required', 'string', 'max:20000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
            'publish' => ['nullable', 'boolean'],
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('circulars', 'public');
        }

        $publish = (bool) ($validated['publish'] ?? true);

        Circular::create([
            'title' => $validated['title'],
            'category' => $validated['category'] ?? null,
            'body' => $validated['body'],
            'audience' => 'all',
            'attachment_path' => $attachmentPath,
            'published_by' => $request->user()->id,
            'is_published' => $publish,
            'published_at' => $publish ? now() : null,
        ]);

        return redirect()->route('circular.circular')->with('success', $publish ? 'Circular published.' : 'Draft saved.');
    }

    public function togglePublish(Request $request, Circular $circular): RedirectResponse
    {
        $this->authorizePublisher($request);

        $circular->update([
            'is_published' => ! $circular->is_published,
            'published_at' => ! $circular->is_published ? now() : $circular->published_at,
        ]);

        return back()->with('success', $circular->is_published ? 'Circular published.' : 'Circular unpublished.');
    }

    public function destroy(Request $request, Circular $circular): RedirectResponse
    {
        $this->authorizePublisher($request);

        $circular->delete();

        return back()->with('success', 'Circular deleted.');
    }
}
