<!-- TopNavBar -->
<header
    class="bg-surface-container-lowest dark:bg-inverse-surface border-b border-outline-variant dark:border-outline shadow-sm flex justify-between items-center px-margin-mobile md:px-margin-desktop w-full h-16 sticky top-0 z-50">
    <div class="flex items-center gap-3">
        <img alt="University Crest" class="h-10 w-auto object-contain"
            src="https://lh3.googleusercontent.com/aida-public/AB6AXuC4HxTisouVS63TUd-gXKShjnVcvzuO8Yn9Xjn-dvOA2LGbiQ0VA2z4BXuYzQBb7xrucJ6VqCVMBhI_5I9_YPgGOS79WHI4xhBL8IMxnJWwvI51vb7GJdrmXa8mdsHbS3Jk2Ljs-grsa6n9amTwaqeRoPIrtsEkQvBLlgNJMFJn29q7OjqoA1CDCDhNynwLSSnksWcc2WfttlHQPeXKHRj508ogJ7GMG0WJJPIdvISV71dvACYCzFPfroBLWEGChIyb1BlJ1Jrxtok">
        <h1 class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed">UCC Staff
            Portal</h1>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <button id="sidebarToggle" type="button" aria-label="Toggle sidebar"
            class="p-2 rounded-full text-primary dark:text-inverse-primary transition-all active:scale-95 hover:bg-surface-container-high">
            <span class="material-symbols-outlined">menu</span>
        </button>
        <button id="themeToggle" type="button" aria-label="Switch theme"
            class="p-2 rounded-full text-primary dark:text-inverse-primary transition-all active:scale-95 hover:bg-surface-container-high">
            <span class="material-symbols-outlined">dark_mode</span>
        </button>

        <div class="relative" data-dropdown-container>
            <button id="notificationToggle" type="button" aria-label="Notifications" aria-haspopup="menu"
                aria-expanded="false"
                class="material-symbols-outlined text-primary dark:text-inverse-primary cursor-pointer transition-all active:scale-95 hover:bg-surface-container-high p-2 rounded-full"
                data-icon="notifications">notifications</button>
            <div id="notificationsDropdown"
                class="hidden absolute right-0 mt-2 w-80 rounded-xl border border-outline-variant bg-surface-container-low shadow-lg overflow-hidden z-50">
                <div class="px-4 py-3 border-b border-outline-variant">
                    <p class="font-label-lg text-label-lg text-on-surface">Notifications</p>
                </div>
                <a href="{{ route('staff.leaveapplication') }}"
                    class="block px-4 py-3 hover:bg-surface-container-high text-sm text-on-surface-variant">
                    Your leave request was approved.
                </a>
                <a href="{{ route('staff.circular') }}"
                    class="block px-4 py-3 hover:bg-surface-container-high text-sm text-on-surface-variant">
                    New circular has been published.
                </a>
                <a href="{{ route('profile.staffprofile') }}"
                    class="block px-4 py-3 hover:bg-surface-container-high text-sm text-on-surface-variant">
                    Update your profile information.
                </a>
            </div>
        </div>

        <div class="relative" data-dropdown-container>
            <button id="profileToggle" type="button" aria-label="User profile" aria-haspopup="menu"
                aria-expanded="false"
                class="flex h-9 w-9 items-center justify-center rounded-full overflow-hidden border border-outline-variant bg-surface-container-high hover:opacity-90 transition-opacity">
                <img alt="User Profile Avatar"
                    data-alt="A professional headshot of a university professor in a modern office setting. The individual is wearing a charcoal suit and has a warm, confident expression. The background is softly blurred, showing books and architectural details of a campus office, illuminated by natural morning light."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuC6ZSb0vqojKQ3yL8LPGv7LBKXlnzOIA4i8fyEA-TbZKi-iSg82GnxbjQ_6MrzFAHaprbLxrSTVCaIAp0fVcdEuBMj6BW4d52bUs2swPkd0iSabSJqs_ngeGiXlyE123dyQ1C4LCoFS2yCbbKHvCXoTd59AWEKIA_yWvBGCY7fA5ONZfHEe_0qDkyPkVALyIALVIsdzld551saAigP0a60KkKHnKcUv5o1Fo7tL63yYdf4sxQ2OoAxq7s0ntsNZWUFZVaruzNjOAfY"
                    class="h-full w-full object-cover">
            </button>
            <div id="profileDropdown"
                class="hidden absolute right-0 mt-2 w-56 rounded-xl border border-outline-variant bg-surface-container-low shadow-lg overflow-hidden z-50">
                <div class="px-4 py-3 border-b border-outline-variant">
                    <p class="font-label-lg text-label-lg text-on-surface">John Doe</p>
                    <p class="text-sm text-on-surface-variant">Staff Member</p>
                </div>
                <a href="{{ route('profile.staffprofile') }}"
                    class="block px-4 py-3 hover:bg-surface-container-high text-sm text-on-surface-variant">
                    My Profile
                </a>
                <a href="{{ route('admin.settings') }}"
                    class="block px-4 py-3 hover:bg-surface-container-high text-sm text-on-surface-variant">
                    Settings
                </a>
                <a href="{{ route('home') }}"
                    class="block px-4 py-3 hover:bg-surface-container-high text-sm text-on-surface-variant">
                    Logout
                </a>
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const notificationToggle = document.getElementById('notificationToggle');
        const notificationsDropdown = document.getElementById('notificationsDropdown');
        const profileToggle = document.getElementById('profileToggle');
        const profileDropdown = document.getElementById('profileDropdown');

        const closeDropdowns = () => {
            notificationsDropdown?.classList.add('hidden');
            profileDropdown?.classList.add('hidden');
            notificationToggle?.setAttribute('aria-expanded', 'false');
            profileToggle?.setAttribute('aria-expanded', 'false');
        };

        const toggleDropdown = (toggle, dropdown) => {
            const shouldOpen = dropdown.classList.contains('hidden');
            closeDropdowns();

            if (shouldOpen) {
                dropdown.classList.remove('hidden');
                toggle.setAttribute('aria-expanded', 'true');
            }
        };

        notificationToggle?.addEventListener('click', (event) => {
            event.stopPropagation();
            toggleDropdown(notificationToggle, notificationsDropdown);
        });

        profileToggle?.addEventListener('click', (event) => {
            event.stopPropagation();
            toggleDropdown(profileToggle, profileDropdown);
        });

        document.addEventListener('click', (event) => {
            if (!event.target.closest('[data-dropdown-container]')) {
                closeDropdowns();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeDropdowns();
            }
        });
    });
</script>
