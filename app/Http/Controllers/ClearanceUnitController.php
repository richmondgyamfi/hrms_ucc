<?php

namespace App\Http\Controllers;

use App\Models\Clearance;
use App\Models\ClearanceItem;
use App\Models\ClearanceUnit;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClearanceUnitController extends Controller
{
    /**
     * Clearance-unit ids the user may act on (admins act on all).
     *
     * @return array<int, int>
     */
    private function handledUnitIds(User $user): array
    {
        if (in_array('admin', $user->roleSlugs(), true)) {
            return ClearanceUnit::pluck('id')->all();
        }

        return ClearanceUnit::whereIn('clearing_role', $user->roleSlugs())->pluck('id')->all();
    }

    private function authorizeUnit(User $user, ClearanceItem $item): void
    {
        abort_unless(in_array($item->clearance_unit_id, $this->handledUnitIds($user), true), 403);
    }

    public function queue(Request $request): View
    {
        $user = $request->user();
        $unitIds = $this->handledUnitIds($user);

        $items = ClearanceItem::with(['unit', 'clearance.staff'])
            ->whereIn('clearance_unit_id', $unitIds)
            ->whereIn('status', [ClearanceItem::STATUS_PENDING, ClearanceItem::STATUS_FLAGGED])
            ->whereHas('clearance', fn ($q) => $q->where('status', Clearance::STATUS_IN_PROGRESS))
            ->latest()
            ->paginate(20);

        return view('clearance.hrclearance', compact('items'));
    }

    public function clear(Request $request, ClearanceItem $item): RedirectResponse
    {
        $this->authorizeUnit($request->user(), $item);

        $validated = $request->validate(['note' => ['nullable', 'string', 'max:1000']]);
        $item->clearance->clearItem($item, $request->user(), $validated['note'] ?? null);

        return back()->with('success', 'Item cleared.');
    }

    public function flag(Request $request, ClearanceItem $item): RedirectResponse
    {
        $this->authorizeUnit($request->user(), $item);

        $validated = $request->validate(['note' => ['required', 'string', 'max:1000']]);
        $item->clearance->flagItem($item, $request->user(), $validated['note']);

        return back()->with('success', 'Outstanding obligation flagged.');
    }
}
