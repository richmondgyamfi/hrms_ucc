<?php

namespace App\Http\Controllers;

use App\Models\Appraisal;
use App\Models\Clearance;
use App\Models\LeaveApplication;
use App\Models\PartTimeClaim;
use App\Models\PromotionApplication;
use App\Models\ServiceRequest;
use App\Models\Staff;
use App\Models\Ward;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function staff(Request $request): View
    {
        $staff = $request->user()->staff;

        $cards = [];
        if ($staff !== null) {
            $cards = [
                'Leave applications' => $staff->leaveApplications()->count(),
                'Promotion applications' => $staff->promotionApplications()->count(),
                'Part-time claims' => $staff->partTimeClaims()->count(),
                'Service tickets (open)' => $staff->serviceRequests()->active()->count(),
                'Registered wards' => $staff->wards()->count(),
                'Appraisal (this cycle)' => optional($staff->appraisals()->latest()->first())->statusLabel() ?? 'Not started',
            ];
        }

        return view('staff.dashboard', compact('staff', 'cards'));
    }

    public function hr(Request $request): View
    {
        abort_unless($request->user()?->hasRole('hr') || $request->user()?->hasRole('admin'), 403);

        $stats = [
            'Total staff' => Staff::count(),
            'Leave awaiting HR' => LeaveApplication::where('status', 'pending_hr')->count(),
            'Promotions at HR' => PromotionApplication::where('status', 'pending_hr')->count(),
            'Wards to verify' => Ward::where('status', Ward::STATUS_PENDING)->count(),
            'Clearances in progress' => Clearance::where('status', Clearance::STATUS_IN_PROGRESS)->count(),
            'Appraisals in progress' => Appraisal::where('status', '!=', Appraisal::STATUS_COMPLETED)->count(),
            'Open service tickets' => ServiceRequest::active()->count(),
        ];

        return view('dashboard.hrdashboard', compact('stats'));
    }

    public function management(Request $request): View
    {
        abort_unless($request->user()?->hasRole('management') || $request->user()?->hasRole('admin'), 403);

        $stats = [
            'Promotions in progress' => PromotionApplication::whereIn('status', ['pending_hod', 'pending_dean', 'pending_director', 'pending_provost', 'pending_registrar', 'pending_hr'])->count(),
            'Promotions approved' => PromotionApplication::where('status', 'approved')->count(),
            'Claims pending' => PartTimeClaim::whereNotIn('status', ['paid', 'rejected'])->count(),
            'Claims paid' => PartTimeClaim::where('status', 'paid')->count(),
            'Appraisals completed' => Appraisal::where('status', Appraisal::STATUS_COMPLETED)->count(),
        ];

        return view('dashboard.managementdashboard', compact('stats'));
    }
}
