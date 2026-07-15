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
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private function authorizeViewer(Request $request): void
    {
        $user = $request->user();
        abort_unless(
            $user?->hasRole('hr') || $user?->hasRole('admin') || $user?->hasRole('management'),
            403,
        );
    }

    public function index(Request $request): View
    {
        $this->authorizeViewer($request);

        $report = [
            'staff_total' => Staff::count(),
            'staff_by_status' => Staff::query()->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status')->all(),
            'staff_by_department' => Staff::query()->whereNotNull('department')->selectRaw('department, count(*) as c')->groupBy('department')->orderByDesc('c')->limit(10)->pluck('c', 'department')->all(),
            'leave_by_status' => LeaveApplication::query()->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status')->all(),
            'promotions_by_status' => PromotionApplication::query()->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status')->all(),
            'claims_total_paid' => (float) PartTimeClaim::where('status', PartTimeClaim::STATUS_PAID)->sum('total_amount'),
            'claims_pending' => PartTimeClaim::whereNotIn('status', [PartTimeClaim::STATUS_PAID, PartTimeClaim::STATUS_REJECTED])->count(),
            'tickets_by_status' => ServiceRequest::query()->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status')->all(),
            'appraisals_completed' => Appraisal::where('status', Appraisal::STATUS_COMPLETED)->count(),
            'appraisals_in_progress' => Appraisal::where('status', '!=', Appraisal::STATUS_COMPLETED)->count(),
            'clearances_in_progress' => Clearance::where('status', Clearance::STATUS_IN_PROGRESS)->count(),
            'clearances_completed' => Clearance::where('status', Clearance::STATUS_COMPLETED)->count(),
            'wards_by_status' => Ward::query()->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status')->all(),
        ];

        return view('reports.report', compact('report'));
    }

    public function exportStaff(Request $request): StreamedResponse
    {
        $this->authorizeViewer($request);

        $filename = 'staff-'.now()->format('Ymd-His').'.csv';

        return Response::streamDownload(function (): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Staff No', 'First Name', 'Last Name', 'Email', 'Department', 'Position', 'Employment Type', 'Status', 'Hire Date']);

            Staff::query()->orderBy('staff_no')->chunk(200, function ($chunk) use ($out): void {
                foreach ($chunk as $staff) {
                    fputcsv($out, [
                        $staff->staff_no,
                        $staff->fname,
                        $staff->lname,
                        $staff->email,
                        $staff->department,
                        $staff->position,
                        $staff->employment_type,
                        $staff->status,
                        optional($staff->hire_date)->format('Y-m-d'),
                    ]);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
