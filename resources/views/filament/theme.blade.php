{{-- SympTrack admin theme: layered on top of Filament's default styles via a HEAD_END render hook. --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&display=swap" rel="stylesheet">

<style>
    :root {
        --st-teal: #0d7377;
        --st-teal-dark: #0a5457;
        --st-teal-light: #14a0a5;
        --st-gold: #c9943a;
        --st-gold-light: #fdf3e3;
        --st-ink: #1a1f2e;
        --st-canvas: #f4f7f7;
        --st-card-border: rgba(13, 115, 119, .10);
        --st-shadow: 0 1px 2px rgba(26, 31, 46, .04), 0 6px 20px -8px rgba(26, 31, 46, .10);
        --st-radius: 14px;
    }

    /* ---------- Canvas ---------- */
    .fi-body { background-color: var(--st-canvas); }
    .dark .fi-body { background-color: #0f131c; }

    /* ---------- Brand ---------- */
    .st-brand { display: flex; align-items: center; gap: .65rem; height: 100%; }
    .st-brand-mark {
        display: grid; place-items: center; width: 2.25rem; height: 2.25rem; flex-shrink: 0;
        border-radius: 10px; color: #fff;
        background: linear-gradient(135deg, var(--st-teal-light), var(--st-teal-dark));
        box-shadow: 0 4px 12px -4px rgba(13, 115, 119, .6);
    }
    .st-brand-mark svg { width: 1.25rem; height: 1.25rem; }
    .st-brand-text { display: flex; flex-direction: column; gap: 4px; }
    .st-brand-name { font-family: 'DM Serif Display', serif; font-size: 1.25rem; line-height: 1; color: var(--st-ink); letter-spacing: .01em; }
    .st-brand-name em { font-style: normal; color: var(--st-gold); }
    .st-brand-sub { font-size: .6rem; line-height: 1; font-weight: 600; text-transform: uppercase; letter-spacing: .16em; color: #7b8794; }
    .dark .st-brand-name { color: #fff; }

    /* The sidebar is dark ink, so the brand text inverts there */
    .fi-sidebar .st-brand-name { color: #fff; }
    .fi-sidebar .st-brand-sub { color: rgba(255, 255, 255, .5); }

    /* ---------- Sidebar ---------- */
    .fi-sidebar {
        background: linear-gradient(180deg, var(--st-ink) 0%, #141927 100%) !important;
        border-inline-end: none !important;
    }
    .fi-sidebar-header {
        background: transparent !important;
        box-shadow: none !important;
        border-bottom: 1px solid rgba(255, 255, 255, .06);
    }
    .fi-sidebar-group-label {
        color: rgba(255, 255, 255, .45) !important;
        font-size: .68rem !important;
        text-transform: uppercase;
        letter-spacing: .12em;
    }
    .fi-sidebar-group-btn .fi-icon,
    .fi-sidebar-group-collapse-btn,
    .fi-sidebar-group-dropdown-trigger-btn { color: rgba(255, 255, 255, .4) !important; }
    .fi-sidebar-item-btn { border-radius: 10px !important; transition: background-color .15s ease, color .15s ease; }
    .fi-sidebar-item-label { color: rgba(255, 255, 255, .78) !important; font-weight: 500; }
    .fi-sidebar-item-icon { color: rgba(255, 255, 255, .45) !important; }
    .fi-sidebar-item-btn:hover { background-color: rgba(255, 255, 255, .06) !important; }
    .fi-sidebar-item-btn:hover .fi-sidebar-item-label,
    .fi-sidebar-item-btn:hover .fi-sidebar-item-icon { color: #fff !important; }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn {
        background: linear-gradient(90deg, rgba(20, 160, 165, .28), rgba(20, 160, 165, .08)) !important;
        box-shadow: inset 3px 0 0 var(--st-gold);
    }
    .fi-sidebar-item.fi-active .fi-sidebar-item-label { color: #fff !important; font-weight: 600; }
    .fi-sidebar-item.fi-active .fi-sidebar-item-icon { color: var(--st-gold) !important; }

    .fi-sidebar-close-collapse-sidebar-btn,
    .fi-sidebar-open-collapse-sidebar-btn,
    .fi-sidebar-header .fi-icon-btn { color: rgba(255, 255, 255, .6) !important; }

    .fi-sidebar-nav::-webkit-scrollbar { width: 6px; }
    .fi-sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, .12); border-radius: 3px; }

    /* ---------- Topbar ---------- */
    .fi-topbar,
    .fi-topbar > nav {
        background-color: rgba(255, 255, 255, .85) !important;
        backdrop-filter: saturate(180%) blur(10px);
        box-shadow: 0 1px 0 rgba(26, 31, 46, .06) !important;
    }
    .dark .fi-topbar,
    .dark .fi-topbar > nav { background-color: rgba(15, 19, 28, .85) !important; }

    /* ---------- Page header ---------- */
    .fi-header-heading {
        font-family: 'DM Serif Display', serif;
        font-weight: 400 !important;
        letter-spacing: .005em;
        color: var(--st-ink);
    }
    .dark .fi-header-heading { color: #fff; }
    .fi-breadcrumbs-item-label { font-weight: 500; }

    /* ---------- Cards: sections, tables, widgets, modals ---------- */
    .fi-section:not(.fi-section-not-contained),
    .fi-ta-ctn,
    .fi-wi-stats-overview-stat {
        border-radius: var(--st-radius) !important;
        box-shadow: var(--st-shadow) !important;
        --tw-ring-color: var(--st-card-border) !important;
    }
    .fi-section-header-heading { font-weight: 600; color: var(--st-ink); }
    .dark .fi-section-header-heading { color: #fff; }
    .fi-modal-window { border-radius: 18px !important; }
    .fi-dropdown-panel { border-radius: 12px !important; }

    /* ---------- Tables ---------- */
    .fi-ta-header-cell {
        background-color: #f8fafa !important;
        font-size: .72rem !important;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #5b6675 !important;
    }
    .dark .fi-ta-header-cell { background-color: rgba(255, 255, 255, .03) !important; color: #9aa4b2 !important; }
    .fi-ta-row { transition: background-color .12s ease; }
    .fi-ta-row:hover { background-color: rgba(13, 115, 119, .04) !important; }

    /* ---------- Stats widget ---------- */
    .fi-wi-stats-overview-stat { position: relative; overflow: hidden; }
    .fi-wi-stats-overview-stat::before {
        content: "";
        position: absolute;
        inset: 0 0 auto 0;
        height: 3px;
        background: linear-gradient(90deg, var(--st-teal-light), var(--st-gold));
    }
    .fi-wi-stats-overview-stat-value { font-family: 'DM Serif Display', serif; font-weight: 400 !important; letter-spacing: .01em; }
    .fi-wi-stats-overview-stat-label { text-transform: uppercase; font-size: .72rem !important; letter-spacing: .08em; font-weight: 600 !important; }

    /* ---------- Buttons & inputs ---------- */
    .fi-btn { border-radius: 10px !important; font-weight: 600 !important; transition: transform .12s ease, box-shadow .12s ease; }
    .fi-btn.fi-color-primary:not(.fi-outlined) {
        background: linear-gradient(135deg, var(--st-teal-light), var(--st-teal)) !important;
        color: #fff !important;
        box-shadow: 0 4px 14px -6px rgba(13, 115, 119, .7);
    }
    .fi-btn.fi-color-primary:not(.fi-outlined) .fi-icon { color: #fff !important; }
    .fi-btn.fi-color-primary:not(.fi-outlined):hover {
        background: linear-gradient(135deg, var(--st-teal), var(--st-teal-dark)) !important;
        transform: translateY(-1px);
    }
    .fi-input-wrp { border-radius: 10px !important; }
    .fi-badge { border-radius: 999px !important; }

    /* ---------- Login / simple pages ---------- */
    .fi-simple-layout {
        background:
            radial-gradient(1200px 600px at 10% -10%, rgba(20, 160, 165, .35), transparent 60%),
            radial-gradient(900px 500px at 110% 110%, rgba(201, 148, 58, .28), transparent 60%),
            linear-gradient(135deg, var(--st-ink), #0c2f33);
    }
    .fi-simple-main {
        border-radius: 20px !important;
        box-shadow: 0 30px 60px -20px rgba(0, 0, 0, .45) !important;
        border-top: 4px solid var(--st-gold);
    }
    .fi-simple-main .st-brand { justify-content: center; }
</style>
