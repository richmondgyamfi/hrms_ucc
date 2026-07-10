<script>
    const sidebarToggle = document.getElementById('sidebarToggle');
    const themeToggle = document.getElementById('themeToggle');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');

    const updateSidebarIcon = (isOpen, isDesktop) => {
        const icon = sidebarToggle.querySelector('.material-symbols-outlined');
        if (!icon) return;
        icon.textContent = isDesktop ? (isOpen ? 'chevron_right' : 'menu') : (isOpen ? 'close' : 'menu');
        sidebarToggle.setAttribute('aria-label', isDesktop ?
            (isOpen ? 'Expand sidebar' : 'Collapse sidebar') :
            (isOpen ? 'Close navigation' : 'Open navigation'));
    };

    const updateThemeIcon = (theme) => {
        const icon = themeToggle?.querySelector('.material-symbols-outlined');
        if (!icon) return;
        if (theme === 'dark') {
            icon.textContent = 'light_mode';
            themeToggle.setAttribute('aria-label', 'Switch to light mode');
        } else {
            icon.textContent = 'dark_mode';
            themeToggle.setAttribute('aria-label', 'Switch to dark mode');
        }
    };

    const isDesktop = () => window.matchMedia('(min-width: 768px)').matches;

    const applyTheme = (theme) => {
        document.documentElement.classList.toggle('dark', theme === 'dark');
        document.documentElement.classList.toggle('light', theme !== 'dark');
        localStorage.setItem('theme', theme);
        updateThemeIcon(theme);
    };

    const getStoredTheme = () => {
        return localStorage.getItem('theme') ||
            (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    };

    const toggleSidebar = () => {
        if (isDesktop()) {
            document.body.classList.toggle('sidebar-collapsed');
            const isCollapsed = document.body.classList.contains('sidebar-collapsed');
            updateSidebarIcon(isCollapsed, true);
        } else {
            document.body.classList.toggle('sidebar-open');
            const isOpen = document.body.classList.contains('sidebar-open');
            sidebarBackdrop?.classList.toggle('hidden', !isOpen);
            updateSidebarIcon(isOpen, false);
        }
    };

    const toggleTheme = () => {
        const current = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
        applyTheme(current === 'dark' ? 'light' : 'dark');
    };

    sidebarToggle?.addEventListener('click', toggleSidebar);
    themeToggle?.addEventListener('click', toggleTheme);
    sidebarBackdrop?.addEventListener('click', () => {
        document.body.classList.remove('sidebar-open');
        sidebarBackdrop?.classList.add('hidden');
        updateSidebarIcon(false, false);
    });

    window.addEventListener('resize', () => {
        if (isDesktop()) {
            sidebarBackdrop?.classList.add('hidden');
            document.body.classList.remove('sidebar-open');
            updateSidebarIcon(document.body.classList.contains('sidebar-collapsed'), true);
        } else {
            updateSidebarIcon(document.body.classList.contains('sidebar-open'), false);
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        applyTheme(getStoredTheme());
    });

    function toggleModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.toggle('hidden');
    }

    function closeModal() {
        const modal = document.getElementById('modal-overlay');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openApprovalModal(staffName) {
        const modal = document.getElementById('modal-overlay');
        const title = document.getElementById('modal-title');
        const desc = document.getElementById('modal-desc');
        const placeholder = document.getElementById('staff-name-placeholder');
        const actionBtn = document.getElementById('modal-action-btn');
        const comment = document.getElementById('modal-comment');

        if (!modal || !title || !desc || !placeholder || !actionBtn || !comment) return;

        title.textContent = 'Approve Request';
        desc.innerHTML =
            `Provide comments for <strong><span id="staff-name-placeholder">${staffName || 'the selected staff member'}</span></strong>'s leave request.`;
        placeholder.textContent = staffName || 'the selected staff member';
        actionBtn.textContent = 'Approve Request';
        actionBtn.className =
            'px-6 py-2 bg-primary text-on-primary font-label-md rounded-lg hover:opacity-90 transition-opacity';
        comment.value = '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openRejectionModal(staffName) {
        const modal = document.getElementById('modal-overlay');
        const title = document.getElementById('modal-title');
        const desc = document.getElementById('modal-desc');
        const placeholder = document.getElementById('staff-name-placeholder');
        const actionBtn = document.getElementById('modal-action-btn');
        const comment = document.getElementById('modal-comment');

        if (!modal || !title || !desc || !placeholder || !actionBtn || !comment) return;

        title.textContent = 'Reject Request';
        desc.innerHTML =
            `Provide comments for <strong><span id="staff-name-placeholder">${staffName || 'the selected staff member'}</span></strong>'s leave request.`;
        placeholder.textContent = staffName || 'the selected staff member';
        actionBtn.textContent = 'Reject Request';
        actionBtn.className =
            'px-6 py-2 bg-error text-on-error font-label-md rounded-lg hover:opacity-90 transition-opacity';
        comment.value = '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    document.addEventListener('click', (e) => {
        const modal = document.getElementById('modal-overlay');
        if (modal && !modal.classList.contains('hidden') && e.target === modal) {
            closeModal();
        }
    });

    // Close modal on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const circularModal = document.getElementById('new-circular-modal');
            const leaveModal = document.getElementById('modal-overlay');
            if (circularModal && !circularModal.classList.contains('hidden')) {
                circularModal.classList.add('hidden');
            }
            if (leaveModal && !leaveModal.classList.contains('hidden')) {
                closeModal();
            }
        }
    });
</script>
