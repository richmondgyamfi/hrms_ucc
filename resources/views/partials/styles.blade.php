<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }

    .card-shadow {
        box-shadow: 0 4px 12px rgba(0, 6, 102, 0.1);
    }

    .sidebar {
        min-width: 16rem;
        max-width: 16rem;
    }

    .sidebar-collapsed .sidebar {
        min-width: 4.5rem;
        max-width: 4.5rem;
    }

    .sidebar-collapsed .sidebar {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }

    .sidebar-collapsed .sidebar .sidebar-nav a {
        justify-content: center;
        gap: 0;
        padding-left: 0.75rem;
        padding-right: 0.75rem;
    }

    .sidebar-collapsed .sidebar span:not(.material-symbols-outlined) {
        display: none;
    }

    .sidebar-collapsed main {
        max-width: calc(1440px - 72px);
    }

    .sidebar-open .sidebar {
        display: flex;
        position: fixed;
        inset: 4rem 0 0 0;
        width: 16rem;
        max-width: 16rem;
        z-index: 40;
        background: #f8f9fb;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        border-right: 1px solid rgba(118, 118, 131, 0.2);
    }

    .sidebar-backdrop {
        display: none;
    }

    html.dark .bg-surface-container-lowest,
    html.dark .bg-surface-container-low,
    html.dark .bg-surface-container,
    html.dark .bg-surface-container-high,
    html.dark .bg-surface-container-highest,
    html.dark .bg-surface,
    html.dark .bg-background {
        background-color: #2d3133 !important;
    }

    html.dark .bg-white\/10 {
        background-color: rgba(255, 255, 255, 0.08) !important;
    }

    html.dark .text-on-surface,
    html.dark .text-on-surface-variant,
    html.dark .text-primary,
    html.dark .text-primary-fixed,
    html.dark .text-primary-fixed-dim,
    html.dark .text-tertiary,
    html.dark .text-secondary,
    html.dark .text-on-primary,
    html.dark .text-on-primary-fixed,
    html.dark .text-on-tertiary,
    html.dark .text-on-error-container {
        color: #eff1f3 !important;
    }

    html.dark .border-outline-variant,
    html.dark .border-outline,
    html.dark .border-t {
        border-color: rgba(255, 255, 255, 0.12) !important;
    }

    html.dark .sidebar-open .sidebar {
        background: #2d3133;
        border-right-color: rgba(255, 255, 255, 0.08);
    }

    .sidebar-open .sidebar-backdrop {
        display: block;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        z-index: 30;
    }

    .card-elevation {
        box-shadow: 0 4px 12px rgba(0, 6, 102, 0.05);
    }

    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #c6c5d4;
        border-radius: 10px;
    }

    .bento-grid {
        display: grid;
        grid-template-columns: repeat(12, 1fr);
        gap: 24px;
    }

    .candidate-card:hover {
        transform: translateY(-2px);
        transition: all 0.2s ease-in-out;
    }
</style>
