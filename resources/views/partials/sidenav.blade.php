<!-- SideNavBar -->
<aside id="sidebar"
    class="sidebar bg-surface-container-low dark:bg-surface-container-highest border-r border-outline-variant dark:border-outline w-64 h-[calc(100vh-64px)] sticky top-16 hidden md:flex flex-col py-base px-4 overflow-y-auto transition-all duration-300">
    <div class="mb-8 px-2 sidebar-header">
        <p class="font-headline-sm text-headline-sm text-primary dark:text-primary-fixed">Staff Portal</p>
        {{-- <p class="font-label-md text-label-md text-on-surface-variant">HR &amp; Management</p> --}}
    </div>
    <nav class="flex-1 space-y-1 sidebar-nav">
        <a class="bg-primary-container dark:bg-primary-fixed-dim text-on-primary-container dark:text-on-primary-fixed font-bold rounded-lg flex items-center gap-3 px-3 py-3 transition-all duration-200"
            href="#">
            <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
            <span class="font-label-md text-label-md sidebar-item-text">Dashboard</span>
        </a>
        <a class="text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high flex items-center gap-3 px-3 py-3 transition-all duration-200"
            href="#">
            <span class="material-symbols-outlined" data-icon="groups">groups</span>
            <span class="font-label-md text-label-md">Staff Records</span>
        </a>
        <a class="text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high flex items-center gap-3 px-3 py-3 transition-all duration-200"
            href="#">
            <span class="material-symbols-outlined" data-icon="calendar_today">calendar_today</span>
            <span class="font-label-md text-label-md">Leave Management</span>
        </a>
        <a class="text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high flex items-center gap-3 px-3 py-3 transition-all duration-200"
            href="#">
            <span class="material-symbols-outlined" data-icon="analytics">analytics</span>
            <span class="font-label-md text-label-md">Appraisals</span>
        </a>
        <a class="text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high flex items-center gap-3 px-3 py-3 transition-all duration-200"
            href="#">
            <span class="material-symbols-outlined" data-icon="description">description</span>
            <span class="font-label-md text-label-md">HR Reports</span>
        </a>
        <a class="text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high flex items-center gap-3 px-3 py-3 transition-all duration-200"
            href="#">
            <span class="material-symbols-outlined" data-icon="settings">settings</span>
            <span class="font-label-md text-label-md">Settings</span>
        </a>
    </nav>
    <div class="mt-8 mb-4">
        <button
            class="w-full bg-primary text-on-primary py-3 rounded-xl font-label-md text-label-md hover:opacity-90 transition-opacity active:scale-[0.98]">
            Request Leave
        </button>
    </div>
    <div class="border-t border-outline-variant pt-4 space-y-1">
        <a class="text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high flex items-center gap-3 px-3 py-3 transition-all duration-200"
            href="#">
            <span class="material-symbols-outlined" data-icon="contact_support">contact_support</span>
            <span class="font-label-md text-label-md sidebar-utility-label">Support</span>
        </a>
        <a class="text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high flex items-center gap-3 px-3 py-3 transition-all duration-200"
            href="#">
            <span class="material-symbols-outlined" data-icon="logout">logout</span>
            <span class="font-label-md text-label-md sidebar-utility-label">Log Out</span>
        </a>
    </div>
</aside>
