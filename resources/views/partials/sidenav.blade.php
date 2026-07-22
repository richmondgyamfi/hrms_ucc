<!-- SideNavBar -->
<aside id="sidebar"
    class="sidebar bg-surface-container-low dark:bg-surface-container-highest border-r border-outline-variant dark:border-outline w-64 h-[calc(100vh-64px)] sticky top-16 hidden md:flex flex-col py-base px-4 overflow-y-auto transition-all duration-300">
    <div class="mb-6 px-2 sidebar-header">
        <p class="font-headline-sm text-headline-sm text-primary dark:text-primary-fixed">Staff Portal</p>
        <p class="mt-1 font-label-md text-label-md text-on-surface-variant">HR, management &amp; admin</p>
    </div>

    @php
        $navGroups = [
            'Staff' => [
                ['label' => 'Dashboard', 'route' => 'staff.dashboard', 'icon' => 'dashboard'],
                ['label' => 'Profile', 'route' => 'profile.staffprofile', 'icon' => 'person'],
                ['label' => 'Leave Application', 'route' => 'staff.leaveapplication', 'icon' => 'event_available'],
                ['label' => 'Service Request', 'route' => 'staff.servicerequest', 'icon' => 'build'],
                ['label' => 'Circulars', 'route' => 'staff.circular', 'icon' => 'campaign'],
                ['label' => 'Circular View', 'route' => 'staff.circularview', 'icon' => 'campaign'],
                ['label' => 'Contract Renewal', 'route' => 'staff.contractrenewal', 'icon' => 'edit'],
                ['label' => 'Claimsform', 'route' => 'staff.claimsform', 'icon' => 'money'],
                ['label' => 'Promotion', 'route' => 'staff.applypromotion', 'icon' => 'trending_up'],
                ['label' => 'Promotion Tracking', 'route' => 'staff.promotiontracking', 'icon' => 'trending_up'],
                ['label' => 'Clearance', 'route' => 'staff.staffclearance', 'icon' => 'verified_user'],
                ['label' => 'Appraisal', 'route' => 'staff.staffappraisal', 'icon' => 'assessment'],
                ['label' => 'Study Leave', 'route' => 'staff.studyleaveform', 'icon' => 'school'],
                ['label' => 'Study Intension', 'route' => 'staff.studyleaveintension', 'icon' => 'school'],
                ['label' => 'Ward Registration', 'route' => 'staff.wardregistrationapplication', 'icon' => 'home_work'],
                ['label' => 'Ward Registration List', 'route' => 'staff.wardregistrationlist', 'icon' => 'home_work'],
            ],
            'HR' => [
<<<<<<< HEAD
                ['label' => 'HR Dashboard', 'route' => 'hr.dashboard', 'icon' => 'dashboard'],
                ['label' => 'Circulars', 'route' => 'circular.circular', 'icon' => 'campaign'],
                ['label' => 'Appraisal', 'route' => 'appraisal.hrstaffappraisal', 'icon' => 'assessment'],
                ['label' => 'Clearance', 'route' => 'clearance.hrclearance', 'icon' => 'verified_user'],
                ['label' => 'Contracts', 'route' => 'contract.contractapproval', 'icon' => 'description'],
                ['label' => 'Leave Approval', 'route' => 'leave.hrleaveapproval', 'icon' => 'event_available'],
                ['label' => 'Leave Config', 'route' => 'leave.leaveconfig', 'icon' => 'tune'],
                ['label' => 'Claims', 'route' => 'parttimeclaim.financeclaimapproval', 'icon' => 'payments'],
                ['label' => 'Promotion', 'route' => 'promotion.hrpromotionapproval', 'icon' => 'trending_up'],
                ['label' => 'Study Leave', 'route' => 'studyleave.hrstudyleave', 'icon' => 'school'],
                ['label' => 'Study Intention', 'route' => 'studyleave.hrstudyintention', 'icon' => 'school'],
                ['label' => 'Add Staff', 'route' => 'admin.addstaff', 'icon' => 'person'],

                ['label' => 'Reports', 'route' => 'reports.report', 'icon' => 'analytics'],
                ['label' => 'Approvers', 'route' => 'admin.hrsetapprovers', 'icon' => 'manage_accounts'],
                ['label' => 'HR Settings', 'route' => 'admin.hrsettings', 'icon' => 'settings'],
            ],
            'Management' => [
                ['label' => 'Management Dashboard', 'route' => 'management.dashboard', 'icon' => 'dashboard'],
                ['label' => 'Appraisal', 'route' => 'appraisal.staffappraisal', 'icon' => 'assessment'],
                ['label' => 'Clearance', 'route' => 'clearance.clearanceapproval', 'icon' => 'verified_user'],
                ['label' => 'Hod claim', 'route' => 'parttimeclaim.hodclaimapproval', 'icon' => 'money'],
                ['label' => 'Leave Approval', 'route' => 'leave.leaveapproval', 'icon' => 'event_available'],
                ['label' => 'Promotion', 'route' => 'promotion.promotionapproval', 'icon' => 'trending_up'],
                ['label' => 'Study Leave', 'route' => 'studyleave.studyleave', 'icon' => 'school'],
                ['label' => 'Study Leave Intension', 'route' => 'studyleave.studyintention', 'icon' => 'school'],
                ['label' => 'Ward Approval', 'route' => 'wardregistration.wardapproval', 'icon' => 'home_work'],
=======
                'roles' => ['hr', 'dapqa'],
                'items' => [
                    ['label' => 'HR Dashboard', 'route' => 'hr.dashboard', 'icon' => 'dashboard', 'roles' => ['hr']],
                    ['label' => 'Circulars', 'route' => 'circular.circular', 'icon' => 'campaign', 'roles' => ['hr']],
                    ['label' => 'Appraisal', 'route' => 'appraisal.hrstaffappraisal', 'icon' => 'assessment', 'roles' => ['hr', 'dapqa']],
                    ['label' => 'Clearance', 'route' => 'clearance.hrclearance', 'icon' => 'verified_user', 'roles' => ['hr', 'hod', 'finance', 'it', 'library', 'estate']],
                    ['label' => 'Contracts', 'route' => 'contract.queue', 'icon' => 'description', 'roles' => ['hr']],
                    ['label' => 'Leave Approval', 'route' => 'leave.queue', 'icon' => 'event_available', 'roles' => ['hr']],
                    ['label' => 'Leave Config', 'route' => 'leave.leaveconfig', 'icon' => 'tune', 'roles' => ['hr']],
                    ['label' => 'Leave Adjustments', 'route' => 'leave.adjustments', 'icon' => 'swap_vert', 'roles' => ['hr']],
                    ['label' => 'Claims', 'route' => 'claim.queue', 'icon' => 'payments', 'roles' => ['hr', 'finance']],
                    ['label' => 'Promotion', 'route' => 'promotion.queue', 'icon' => 'trending_up', 'roles' => ['hr']],
                    ['label' => 'Study Leave', 'route' => 'studyleave.applications', 'icon' => 'school', 'roles' => ['hr']],
                    ['label' => 'Study Intention', 'route' => 'studyleave.intentions', 'icon' => 'school', 'roles' => ['hr']],
                    ['label' => 'Ward Verification', 'route' => 'wardregistration.wardapproval', 'icon' => 'home_work', 'roles' => ['hr']],
                    ['label' => 'Add Staff', 'route' => 'admin.staffmanagement', 'icon' => 'person', 'roles' => ['hr']],
                    ['label' => 'Reports', 'route' => 'reports.report', 'icon' => 'analytics', 'roles' => ['hr', 'management']],
                    ['label' => 'Approvers', 'route' => 'admin.hrsetapprovers', 'icon' => 'manage_accounts', 'roles' => ['hr']],
                    ['label' => 'HR Settings', 'route' => 'admin.hrsettings', 'icon' => 'settings', 'roles' => ['hr']],
                ],
            ],
            'Management' => [
                'roles' => ['management'],
                'items' => [
                    ['label' => 'Management Dashboard', 'route' => 'management.dashboard', 'icon' => 'dashboard', 'roles' => ['management']],
                    ['label' => 'Leave Approval', 'route' => 'leave.queue', 'icon' => 'event_available', 'roles' => ['management', 'hod', 'dean', 'director', 'provost', 'registrar']],
                    ['label' => 'Appraisal (Supervisor)', 'route' => 'appraisal.staffappraisal', 'icon' => 'assessment', 'roles' => ['hod']],
                    ['label' => 'Clearance', 'route' => 'clearance.clearanceapproval', 'icon' => 'verified_user', 'roles' => ['management', 'hod', 'finance', 'it', 'library', 'estate']],
                    ['label' => 'Claim Approval', 'route' => 'claim.queue', 'icon' => 'money', 'roles' => ['hod', 'dean', 'director', 'provost', 'registrar', 'provc', 'management']],
                    ['label' => 'Promotion Approval', 'route' => 'promotion.queue', 'icon' => 'trending_up', 'roles' => ['hod', 'dean', 'director', 'provost', 'registrar', 'management']],
                    ['label' => 'Contract Approval', 'route' => 'contract.queue', 'icon' => 'description', 'roles' => ['hod', 'dean', 'director', 'provost', 'registrar', 'management']],
                    ['label' => 'Study Leave', 'route' => 'studyleave.applications', 'icon' => 'school', 'roles' => ['hod', 'dean', 'director', 'provost', 'registrar', 'management']],
                    ['label' => 'Study Leave Intension', 'route' => 'studyleave.intentions', 'icon' => 'school', 'roles' => ['hod', 'dean', 'director', 'provost', 'registrar', 'management']],
                ],
>>>>>>> 3e3741e (Route approvals through the org tree and let HR configure leave)
            ],
            'Administration' => [
                ['label' => 'Settings', 'route' => 'admin.settings', 'icon' => 'settings'],
                ['label' => 'Service Requests', 'route' => 'services.servicerequest', 'icon' => 'build'],
                ['label' => 'Service Overview', 'route' => 'services.servicerequestoverview', 'icon' => 'summarize'],
                [
                    'label' => 'Department Requests',
                    'route' => 'services.servicerequestdepartment',
                    'icon' => 'group_work',
                ],
                ['label' => 'Contracts', 'route' => 'contract.contractmanagement', 'icon' => 'folder_copy'],
                ['label' => 'Promotions', 'route' => 'promotion.promotionmanagement', 'icon' => 'manage_accounts'],
            ],
        ];
    @endphp

    <nav class="flex-1 space-y-2 sidebar-nav">
        @foreach ($navGroups as $groupName => $items)
            <div class="space-y-1">
                <p
                    class="px-3 pt-2 pb-1 text-[11px] font-semibold uppercase tracking-[0.24em] text-on-surface-variant/70">
                    {{ $groupName }}
                </p>
                @foreach ($items as $item)
                    @php $isActive = request()->routeIs($item['route']); @endphp
                    <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200 {{ $isActive ? 'bg-primary-container dark:bg-primary-fixed-dim text-on-primary-container dark:text-on-primary-fixed font-bold' : 'text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high' }}"
                        href="{{ route($item['route']) }}">
                        <span class="material-symbols-outlined"
                            data-icon="{{ $item['icon'] }}">{{ $item['icon'] }}</span>
                        <span class="font-label-md text-label-md sidebar-item-text">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    <div class="mt-6 mb-4">
        <a href="{{ route('staff.leaveapplication') }}"
            class="block w-full bg-primary text-on-primary py-3 rounded-xl font-label-md text-label-md text-center hover:opacity-90 transition-opacity active:scale-[0.98]">
            Request Leave
        </a>
    </div>
    <div class="border-t border-outline-variant pt-4 space-y-1">
        <a class="text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high flex items-center gap-3 px-3 py-3 transition-all duration-200"
            href="{{ route('home') }}">
            <span class="material-symbols-outlined" data-icon="contact_support">contact_support</span>
            <span class="font-label-md text-label-md sidebar-utility-label">Support</span>
        </a>
        <a class="text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high flex items-center gap-3 px-3 py-3 transition-all duration-200"
            href="{{ route('home') }}">
            <span class="material-symbols-outlined" data-icon="logout">logout</span>
            <span class="font-label-md text-label-md sidebar-utility-label">Log Out</span>
        </a>
    </div>
</aside>
