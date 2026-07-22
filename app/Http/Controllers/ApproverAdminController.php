<?php

namespace App\Http\Controllers;

use App\Models\ApprovalRouteRule;
use App\Models\ApproverDelegate;
use App\Models\Department;
use App\Models\JobPosition;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * HR's control over who approves what: overrides of the chain derived from the org tree, and
 * the sub-approvers who may act in an approver's place.
 */
class ApproverAdminController extends Controller
{
    /**
     * The stages a rule may name: anything a node's head can be, plus the terminal stages —
     * HR for most modules, Finance for claims.
     *
     * @var array<int, string>
     */
    private const STAGES = ['hod', 'dean', 'provost', 'director', 'registrar', 'provc', 'hr', 'finance'];

    public function index(Request $request): View
    {
        $this->authorizeHr($request);

        $rules = ApprovalRouteRule::with(['department', 'jobPosition', 'approver'])
            ->orderBy('module')
            ->orderBy('stage')
            ->get();

        $delegates = ApproverDelegate::with(['principal', 'delegate'])
            ->orderBy('principal_user_id')
            ->get();

        $departments = Department::orderBy('level')->orderBy('name')->get();
        $jobPositions = JobPosition::orderBy('title')->get();
        $users = User::orderBy('name')->get();

        return view('admin.hrsetapprovers', [
            'rules' => $rules,
            'delegates' => $delegates,
            'departments' => $departments,
            'jobPositions' => $jobPositions,
            'users' => $users,
            'modules' => ApprovalRouteRule::MODULES,
            'stages' => self::STAGES,
            'modes' => ApprovalRouteRule::MODES,
        ]);
    }

    public function storeRule(Request $request): RedirectResponse
    {
        $this->authorizeHr($request);

        $validated = $request->validate([
            'module' => ['required', Rule::in(ApprovalRouteRule::MODULES)],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'job_position_id' => ['nullable', 'integer', 'exists:job_positions,id'],
            'stage' => ['required', Rule::in(self::STAGES)],
            'approver_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'mode' => ['required', Rule::in(ApprovalRouteRule::MODES)],
            'anchor_stage' => ['nullable', Rule::in(self::STAGES)],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'stage.in' => 'Choose a stage that exists in the approval chain.',
        ]);

        if ($validated['mode'] !== ApprovalRouteRule::MODE_REPLACE && empty($validated['anchor_stage'])) {
            return back()->withInput()->withErrors([
                'anchor_stage' => 'Choose the stage this approver is inserted before or after.',
            ]);
        }

        if ($validated['mode'] === ApprovalRouteRule::MODE_REPLACE) {
            $validated['anchor_stage'] = null;
        }

        if ($validated['anchor_stage'] === $validated['stage']) {
            return back()->withInput()->withErrors([
                'anchor_stage' => 'A stage cannot be inserted relative to itself.',
            ]);
        }

        ApprovalRouteRule::create($validated + ['active' => true]);

        return redirect()->route('admin.hrsetapprovers')->with('success', 'Approver rule saved.');
    }

    public function toggleRule(Request $request, ApprovalRouteRule $rule): RedirectResponse
    {
        $this->authorizeHr($request);

        $rule->update(['active' => ! $rule->active]);

        return redirect()->route('admin.hrsetapprovers')
            ->with('success', $rule->active ? 'Rule activated.' : 'Rule deactivated.');
    }

    public function destroyRule(Request $request, ApprovalRouteRule $rule): RedirectResponse
    {
        $this->authorizeHr($request);

        $rule->delete();

        return redirect()->route('admin.hrsetapprovers')
            ->with('success', 'Rule deleted. Applications already in flight keep the chain they were given.');
    }

    public function storeDelegate(Request $request): RedirectResponse
    {
        $this->authorizeHr($request);

        $validated = $request->validate([
            'principal_user_id' => ['required', 'integer', 'exists:users,id'],
            'delegate_user_id' => ['required', 'integer', 'different:principal_user_id', 'exists:users,id'],
            'module' => ['nullable', Rule::in(ApprovalRouteRule::MODULES)],
        ], [
            'delegate_user_id.different' => 'An approver cannot be their own sub-approver.',
        ]);

        ApproverDelegate::updateOrCreate(
            [
                'principal_user_id' => $validated['principal_user_id'],
                'delegate_user_id' => $validated['delegate_user_id'],
                'module' => $validated['module'] ?? null,
            ],
            ['active' => true],
        );

        return redirect()->route('admin.hrsetapprovers')->with('success', 'Sub-approver saved.');
    }

    public function toggleDelegate(Request $request, ApproverDelegate $delegate): RedirectResponse
    {
        $this->authorizeHr($request);

        $delegate->update(['active' => ! $delegate->active]);

        return redirect()->route('admin.hrsetapprovers')
            ->with('success', $delegate->active ? 'Sub-approver activated.' : 'Sub-approver deactivated.');
    }

    public function destroyDelegate(Request $request, ApproverDelegate $delegate): RedirectResponse
    {
        $this->authorizeHr($request);

        $delegate->delete();

        return redirect()->route('admin.hrsetapprovers')->with('success', 'Sub-approver removed.');
    }

    private function authorizeHr(Request $request): void
    {
        abort_unless(
            $request->user()?->hasRole('hr') || $request->user()?->hasRole('admin'),
            403,
        );
    }
}
