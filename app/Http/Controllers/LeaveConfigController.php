<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use App\Models\LeaveGroupRule;
use App\Models\LeaveType;
use App\Models\LeaveTypeEntitlement;
use App\Services\LeaveRecalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * HR's leave configuration: the holiday calendar, per-group entitlements, and how days are
 * counted for each staff group.
 */
class LeaveConfigController extends Controller
{
    public function __construct(private readonly LeaveRecalculationService $recalculation) {}

    public function index(Request $request): View
    {
        $this->authorizeHr($request);

        $year = (int) $request->query('year', Carbon::now()->year);

        return view('leave.leaveconfig', [
            'year' => $year,
            'holidays' => Holiday::with('creator')->forYear($year)->orderBy('date')->get(),
            'leaveTypes' => LeaveType::with('entitlements')->orderBy('name')->get(),
            // Portable ordering: MySQL's field() does not exist in the SQLite test database.
            'groupRules' => LeaveGroupRule::orderByRaw(
                "case staff_group when 'SM' then 1 when 'SS' then 2 else 3 end"
            )->get(),
            'categories' => Holiday::CATEGORIES,
            'staffGroups' => LeaveGroupRule::STAFF_GROUPS,
        ]);
    }

    public function storeHoliday(Request $request): RedirectResponse
    {
        $this->authorizeHr($request);

        $validated = $this->validateHoliday($request);

        $holiday = Holiday::create([
            'name' => $validated['name'],
            'date' => $validated['date'],
            'category' => $validated['category'],
            'deduct_from_leave' => $request->boolean('deduct_from_leave'),
            'note' => $validated['note'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        $message = "Holiday “{$holiday->name}” added.";

        if ($holiday->deduct_from_leave) {
            $changed = $this->recalculation->recalculateForDate($holiday->date);
            $message .= $this->recountMessage($changed);
        }

        return redirect()->route('leave.leaveconfig', ['year' => $holiday->date->year])->with('success', $message);
    }

    public function updateHoliday(Request $request, Holiday $holiday): RedirectResponse
    {
        $this->authorizeHr($request);

        $validated = $this->validateHoliday($request, $holiday);

        $previousDate = $holiday->date->copy();

        $holiday->update([
            'name' => $validated['name'],
            'date' => $validated['date'],
            'category' => $validated['category'],
            'deduct_from_leave' => $request->boolean('deduct_from_leave'),
            'note' => $validated['note'] ?? null,
        ]);

        /**
         * Both the year it left and the year it moved to have to be re-counted: applications
         * around the old date are owed their day back.
         */
        $changed = $this->recalculation->recalculateYear($previousDate->year);

        if ($holiday->date->year !== $previousDate->year) {
            $changed += $this->recalculation->recalculateYear($holiday->date->year);
        }

        return redirect()->route('leave.leaveconfig', ['year' => $holiday->date->year])
            ->with('success', 'Holiday updated.'.$this->recountMessage($changed));
    }

    public function destroyHoliday(Request $request, Holiday $holiday): RedirectResponse
    {
        $this->authorizeHr($request);

        $year = $holiday->date->year;
        $holiday->delete();

        $changed = $this->recalculation->recalculateYear($year);

        return redirect()->route('leave.leaveconfig', ['year' => $year])
            ->with('success', 'Holiday removed.'.$this->recountMessage($changed));
    }

    /**
     * Save every leave type's per-group entitlement in one submit.
     */
    public function updateEntitlements(Request $request): RedirectResponse
    {
        $this->authorizeHr($request);

        $validated = $request->validate([
            'entitlements' => ['required', 'array'],
            'entitlements.*' => ['array'],
            'entitlements.*.*' => ['required', 'integer', 'min:0', 'max:365'],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['entitlements'] as $leaveTypeId => $byGroup) {
                foreach ($byGroup as $group => $days) {
                    if (! in_array($group, LeaveGroupRule::STAFF_GROUPS, true)) {
                        continue;
                    }

                    LeaveTypeEntitlement::updateOrCreate(
                        ['leave_type_id' => (int) $leaveTypeId, 'staff_group' => $group],
                        ['days' => (int) $days],
                    );
                }
            }
        });

        return redirect()->route('leave.leaveconfig')
            ->with('success', 'Entitlements saved. They apply to balances from now on; leave already approved keeps the days it was granted.');
    }

    /**
     * Save how days are counted for each staff group.
     */
    public function updateGroupRules(Request $request): RedirectResponse
    {
        $this->authorizeHr($request);

        $request->validate([
            'rules' => ['required', 'array'],
        ]);

        DB::transaction(function () use ($request) {
            foreach (LeaveGroupRule::STAFF_GROUPS as $group) {
                LeaveGroupRule::updateOrCreate(
                    ['staff_group' => $group],
                    ['counts_weekends' => $request->boolean("rules.{$group}.counts_weekends")],
                );
            }
        });

        return redirect()->route('leave.leaveconfig')
            ->with('success', 'Counting rules saved. New applications use them; applications already submitted keep their day count.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateHoliday(Request $request, ?Holiday $existing = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'category' => ['required', Rule::in(Holiday::CATEGORIES)],
            'deduct_from_leave' => ['nullable', 'boolean'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        /**
         * Checked with whereDate rather than Rule::unique: the date cast stores a midnight time
         * component, which MySQL's DATE column drops but SQLite keeps — so a plain column
         * comparison matches in production and quietly misses in tests.
         */
        $clash = Holiday::query()
            ->whereDate('date', $validated['date'])
            ->when($existing, fn ($query) => $query->whereKeyNot($existing->getKey()))
            ->exists();

        if ($clash) {
            throw ValidationException::withMessages(['date' => 'A holiday is already set for that date.']);
        }

        return $validated;
    }

    private function recountMessage(int $changed): string
    {
        if ($changed === 0) {
            return ' No existing applications were affected.';
        }

        return " {$changed} existing application(s) were re-counted and the days credited back.";
    }

    private function authorizeHr(Request $request): void
    {
        abort_unless(
            $request->user()?->hasRole('hr') || $request->user()?->hasRole('admin'),
            403,
        );
    }
}
