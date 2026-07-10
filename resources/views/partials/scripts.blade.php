<script id="tailwind-config">
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                "colors": {
                    "on-primary-container": "#8690ee",
                    "on-tertiary-fixed-variant": "#544600",
                    "tertiary-fixed": "#ffe170",
                    "tertiary": "#705d00",
                    "background": "#f8f9fb",
                    "surface-tint": "#4c56af",
                    "inverse-primary": "#bdc2ff",
                    "secondary": "#b6171e",
                    "secondary-container": "#da3433",
                    "primary-container": "#1a237e",
                    "secondary-fixed-dim": "#ffb3ac",
                    "surface-bright": "#f8f9fb",
                    "on-background": "#191c1e",
                    "error-container": "#ffdad6",
                    "tertiary-container": "#c9a800",
                    "surface-container": "#eceef0",
                    "surface-container-highest": "#e0e3e5",
                    "on-secondary-container": "#fffbff",
                    "on-primary-fixed": "#000767",
                    "on-error-container": "#93000a",
                    "on-tertiary": "#ffffff",
                    "surface-variant": "#e0e3e5",
                    "surface": "#f8f9fb",
                    "on-secondary": "#ffffff",
                    "error": "#ba1a1a",
                    "primary-fixed": "#e0e0ff",
                    "tertiary-fixed-dim": "#e9c400",
                    "on-secondary-fixed": "#410003",
                    "surface-dim": "#d8dadc",
                    "outline-variant": "#c6c5d4",
                    "primary-fixed-dim": "#bdc2ff",
                    "surface-container-low": "#f2f4f6",
                    "surface-container-high": "#e6e8ea",
                    "inverse-surface": "#2d3133",
                    "on-primary-fixed-variant": "#343d96",
                    "secondary-fixed": "#ffdad6",
                    "on-surface-variant": "#454652",
                    "primary": "#000666",
                    "on-secondary-fixed-variant": "#930010",
                    "on-surface": "#191c1e",
                    "on-tertiary-fixed": "#221b00",
                    "surface-container-lowest": "#ffffff",
                    "on-primary": "#ffffff",
                    "on-tertiary-container": "#4c3e00",
                    "on-error": "#ffffff",
                    "outline": "#767683",
                    "inverse-on-surface": "#eff1f3"
                },
                "borderRadius": {
                    "DEFAULT": "0.125rem",
                    "lg": "0.25rem",
                    "xl": "0.5rem",
                    "full": "0.75rem"
                },
                "spacing": {
                    "gutter": "24px",
                    "max-width": "1440px",
                    "base": "8px",
                    "margin-desktop": "32px",
                    "margin-mobile": "16px"
                },
                "fontFamily": {
                    "label-sm": ["Inter"],
                    "body-md": ["Inter"],
                    "body-lg": ["Inter"],
                    "headline-sm": ["Inter"],
                    "headline-md": ["Inter"],
                    "headline-lg-mobile": ["Inter"],
                    "body-sm": ["Inter"],
                    "label-md": ["Inter"],
                    "headline-lg": ["Inter"]
                },
                "fontSize": {
                    "label-sm": ["12px", {
                        "lineHeight": "16px",
                        "fontWeight": "500"
                    }],
                    "body-md": ["16px", {
                        "lineHeight": "24px",
                        "fontWeight": "400"
                    }],
                    "body-lg": ["18px", {
                        "lineHeight": "28px",
                        "fontWeight": "400"
                    }],
                    "headline-sm": ["20px", {
                        "lineHeight": "28px",
                        "fontWeight": "600"
                    }],
                    "headline-md": ["24px", {
                        "lineHeight": "32px",
                        "fontWeight": "600"
                    }],
                    "headline-lg-mobile": ["24px", {
                        "lineHeight": "32px",
                        "fontWeight": "700"
                    }],
                    "body-sm": ["14px", {
                        "lineHeight": "20px",
                        "fontWeight": "400"
                    }],
                    "label-md": ["14px", {
                        "lineHeight": "16px",
                        "letterSpacing": "0.05em",
                        "fontWeight": "600"
                    }],
                    "headline-lg": ["32px", {
                        "lineHeight": "40px",
                        "letterSpacing": "-0.02em",
                        "fontWeight": "700"
                    }]
                }
            },
        },
    }

    const modalOverlay = document.getElementById('modal-overlay');
    const modalTitle = document.getElementById('modal-title');
    const modalHeader = document.getElementById('modal-header');
    const modalActionBtn = document.getElementById('modal-action-btn');
    const staffPlaceholder = document.getElementById('staff-name-placeholder');

    function openApprovalModal(name) {
        staffPlaceholder.innerText = name;
        modalTitle.innerText = "Approve Request";
        modalHeader.className = "px-6 py-4 border-b border-outline-variant bg-primary text-on-primary";
        modalActionBtn.innerText = "Approve Leave";
        modalActionBtn.className =
            "px-6 py-2 bg-primary text-on-primary font-label-md rounded-lg hover:opacity-90 transition-opacity";
        modalOverlay.style.display = 'flex';
    }

    function openRejectionModal(name) {
        staffPlaceholder.innerText = name;
        modalTitle.innerText = "Reject Request";
        modalHeader.className = "px-6 py-4 border-b border-outline-variant bg-error text-on-error";
        modalActionBtn.innerText = "Reject Leave";
        modalActionBtn.className =
            "px-6 py-2 bg-error text-on-error font-label-md rounded-lg hover:opacity-90 transition-opacity";
        modalOverlay.style.display = 'flex';
    }

    function closeModal() {
        modalOverlay.style.display = 'none';
    }

    // Close modal on clicking outside
    modalOverlay.addEventListener('click', (e) => {
        if (e.target === modalOverlay) closeModal();
    });

    // Atmospheric Micro-interaction for hover effects on rows
    document.querySelectorAll('tr').forEach(row => {
        row.addEventListener('mouseenter', () => {
            row.style.transform = 'translateX(4px)';
            row.style.transition = 'transform 0.2s ease-out';
        });
        row.addEventListener('mouseleave', () => {
            row.style.transform = 'translateX(0)';
        });
    });

    function toggleDetails() {
        const panel = document.getElementById('sidePanel');
        panel.classList.toggle('translate-x-full');
    }

    // Escape key to close panel
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const panel = document.getElementById('sidePanel');
            if (!panel.classList.contains('translate-x-full')) {
                toggleDetails();
            }
        }
    });

    function openModal(category) {
        const modal = document.getElementById('ticketModal');
        const title = document.getElementById('modalCategoryTitle');
        const input = document.getElementById('modalCategoryInput');

        title.innerText = category + ' Ticket';
        input.value = category;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        const modal = document.getElementById('ticketModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = 'auto';
    }
</script>
