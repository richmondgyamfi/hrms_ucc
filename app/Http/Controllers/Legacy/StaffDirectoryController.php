<?php

namespace App\Http\Controllers\Legacy;

use App\Http\Controllers\Controller;
use App\Models\Legacy\Staff;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * HR staff directory over the legacy `staff` table. Read-only for now; the first real feature
 * proving the auth → controller → legacy data → view path end to end.
 */
class StaffDirectoryController extends Controller
{
    private function authorizeHr(Request $request): void
    {
        abort_unless($request->user()->isHrStaff(), 403);
    }

    public function index(Request $request): View
    {
        $this->authorizeHr($request);

        $search = trim((string) $request->query('search', ''));

        $staff = Staff::query()
            ->notDeleted()
            ->when($search !== '', fn (Builder $q) => $q->where(fn (Builder $m) => $this->applySearch($m, $search)))
            ->with(['unit', 'job'])
            ->orderBy('fname')
            ->orderBy('lname')
            ->paginate(20)
            ->withQueryString();

        return view('legacy.staff.index', compact('staff', 'search'));
    }

    public function show(Request $request, Staff $staff): View
    {
        $this->authorizeHr($request);

        $staff->load(['unit.parent', 'job', 'scale', 'titleRef', 'account', 'relatives' => fn ($q) => $q->active()]);

        return view('legacy.staff.show', compact('staff'));
    }

    /**
     * Match staff number, either name or both, and the unit name.
     */
    private function applySearch(Builder $query, string $search): void
    {
        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';

        $query->where('staff_no', 'like', $like)
            ->orWhere('fname', 'like', $like)
            ->orWhere('lname', 'like', $like)
            ->orWhereRaw("concat(fname, ' ', lname) like ?", [$like])
            ->orWhere('email', 'like', $like)
            ->orWhereHas('unit', fn (Builder $u) => $u->where('long_name', 'like', $like));
    }
}
