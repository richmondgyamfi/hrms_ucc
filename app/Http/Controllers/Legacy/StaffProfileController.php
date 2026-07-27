<?php

namespace App\Http\Controllers\Legacy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * A staff member's view of their own record — self-service, so open to any signed-in user, not
 * only HR. Read-only for now.
 */
class StaffProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $staff = $user->staff;

        if ($staff !== null) {
            $staff->load([
                'unit.parent', 'job', 'scale', 'titleRef',
                'relatives' => fn ($q) => $q->active(),
            ]);
        }

        $year = Carbon::now()->year;

        return view('legacy.profile', [
            'user' => $user,
            'staff' => $staff,
            'year' => $year,
            'leaveBalances' => $staff
                ? $staff->leaveBalances()->forYear($year)->active()->get()
                : collect(),
        ]);
    }
}
