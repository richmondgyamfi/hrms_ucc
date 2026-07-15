<?php

namespace App\Http\Controllers;

use App\Models\Circular;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffCircularController extends Controller
{
    public function feed(Request $request): View
    {
        $user = $request->user();

        $circulars = Circular::published()
            ->with('publisher')
            ->withExists(['reads as read_by_me' => fn ($q) => $q->where('user_id', $user->id)])
            ->latest('published_at')
            ->paginate(15);

        return view('staff.circular', compact('circulars'));
    }

    public function show(Request $request, Circular $circular): View
    {
        abort_unless($circular->is_published, 404);

        $circular->markReadBy($request->user());
        $circular->load('publisher');

        return view('staff.circularview', compact('circular'));
    }
}
