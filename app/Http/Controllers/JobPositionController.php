<?php

namespace App\Http\Controllers;

use App\Models\JobPosition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class JobPositionController extends Controller
{
    public function index()
    {
        $jobs = JobPosition::orderBy('title')->where('is_active', 'true')->paginate(25);

        return view('admin.jobmanagement', compact('jobs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:ACADEMIC,NON-ACADEMIC'],
            'staff_group' => ['required', 'in:JS,SS,SM'],
            // 'unit_id' => ['nullable', 'integer', 'min:1'],
            'rank_years' => ['nullable', 'integer', 'min:0'],
        ]);

        JobPosition::updateOrCreate(
            [
                'title' => $validated['title'],
                'type' => $validated['type'],
                'staff_group' => $validated['staff_group'],
            ],
            [
                // 'unit_id' => $validated['unit_id'] ?? null,
                'rank_years' => $validated['rank_years'] ?? null,
            ]
        );

        return Redirect::route('admin.jobmanagement')->with('success', 'Job saved successfully.');
    }

    public function update(Request $request, JobPosition $job_position)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:ACADEMIC,NON-ACADEMIC'],
            'staff_group' => ['required', 'in:JS,SS,SM'],
            // 'unit_id' => ['nullable', 'integer', 'min:1'],
            'rank_years' => ['nullable', 'integer', 'min:0'],
        ]);

        $job_position->update($validated);

        return Redirect::route('admin.jobmanagement')->with('success', 'Job updated successfully.');
    }

    public function destroy(JobPosition $job_position)
    {
        // change is active to false
        $job_position->update([
            'is_active' => false,
        ]);
        // $job_position->delete();

        return Redirect::route('admin.jobmanagement')->with('success', 'Job deleted successfully.');
    }
}
