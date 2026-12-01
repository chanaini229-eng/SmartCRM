<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --rose-primary: #D5A6B1;
        --rose-dark: #BA8492;
        --rose-soft: #F6ECEF;
        --rose-tint: #FBF6F7;
        --rose-border: #EEDFE3;
        --maroon: #7A2E3A;
        --maroon-hover: #62222C;
        --cream: #FAF6F3;
        --mint-accent: #16A34A;
        --mint-soft: #DCFCE7;
        --amber-accent: #D97706;
        --amber-soft: #FEF3C7;
        --rose-accent: #E11D48;
        --rose-badge: #FFE4E6;
        --text-main: #3D2E32;
        --text-muted: #8C7A7E;
        --card-shadow: 0 10px 28px rgba(122, 46, 58, 0.06);
        --card-shadow-hover: 0 14px 34px rgba(122, 46, 58, 0.11);

        /* Alias kompatibilitas untuk view yang sudah ada */
        --indigo-primary: #7A2E3A;
        --indigo-dark: #5C212B;
        --indigo-hover: #62222C;
        --lavender-soft: #F6ECEF;
        --lavender-tint: #FBF6F7;
        --lavender-border: #EEDFE3;
        --cyan-accent: #D5A6B1;
        --cyan-soft: #F6ECEF;
    }

    * { box-sizing: border-box; }

    body {
        margin: 0;
        min-height: 100vh;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        color: var(--text-main);
        background: linear-gradient(135deg, #F8EFF1 0%, #FAF6F3 50%, #F2E4E8 100%);
        padding: 14px 20px;
    }

    a { text-decoration: none; }

    .app-shell {
        max-width: 1420px;
        margin: 0 auto;
        min-height: calc(100vh - 28px);
        background: #FFFFFF;
        border-radius: 28px;
        box-shadow: 0 24px 60px rgba(122, 46, 58, 0.1);
        display: flex;
        position: relative;
        overflow: visible;
        padding-left: 52px;
        border: 1px solid var(--rose-border);
    }

    /* FLOATING PILL SIDEBAR GAYA LOZY (Maroon & Dusty Rose) */
    .floating-sidebar {
        position: fixed;
        left: max(14px, calc((100vw - 1420px) / 2 - 20px));
        top: 50%;
        transform: translateY(-50%);
        width: 66px;
        background: linear-gradient(180deg, #8B3B48 0%, #6D2632 100%);
        border-radius: 36px;
        padding: 16px 9px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 7px;
        box-shadow: 0 18px 40px rgba(109, 38, 50, 0.35);
        z-index: 1050;
    }

    .pill-brand {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.16);
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 6px;
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        font-size: 18px;
        transition: .2s;
    }

    .pill-brand:hover {
        background: rgba(255, 255, 255, 0.28);
        color: #FFFFFF;
    }

    .pill-link {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        color: rgba(255, 255, 255, 0.78);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: all .2s ease;
    }

    .pill-link svg {
        width: 18px;
        height: 18px;
        stroke-width: 1.9;
    }

    .pill-link:hover {
        color: #FFFFFF;
        background: rgba(255, 255, 255, 0.16);
    }

    .pill-link.active {
        background: #FFFFFF;
        color: var(--maroon);
        box-shadow: 0 6px 14px rgba(50, 14, 20, 0.22);
    }

    .pill-link::after {
        content: attr(data-tooltip);
        position: absolute;
        left: 54px;
        background: var(--maroon);
        color: #FFFFFF;
        font-size: 11px;
        font-weight: 600;
        padding: 5px 11px;
        border-radius: 8px;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transform: translateX(-4px);
        transition: .18s ease;
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.15);
    }

    .pill-link:hover::after {
        opacity: 1;
        transform: translateX(0);
    }

    .pill-divider {
        width: 24px;
        height: 1px;
        background: rgba(255, 255, 255, 0.2);
        margin: 2px 0;
    }

    .pill-logout {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.12);
        color: rgba(255, 255, 255, 0.88);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: .2s;
    }

    .pill-logout:hover {
        background: #E11D48;
        color: #FFFFFF;
    }

    .main-area {
        flex: 1;
        padding: 22px 28px;
        min-width: 0;
    }

    .right-panel {
        width: 240px;
        background: var(--rose-soft);
        border-top-right-radius: 28px;
        border-bottom-right-radius: 28px;
        padding: 22px 18px;
        display: flex;
        flex-direction: column;
        flex-shrink: 0;
    }

    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        gap: 14px;
        flex-wrap: wrap;
    }

    .page-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 28px;
        font-weight: 700;
        color: var(--maroon);
        margin: 0;
        letter-spacing: -0.2px;
    }

    .page-subtitle {
        font-size: 12.5px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .btn-indigo {
        background: var(--maroon);
        color: #FFFFFF;
        border: none;
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: .2s;
        cursor: pointer;
        box-shadow: 0 6px 16px rgba(122, 46, 58, 0.22);
    }

    .btn-indigo:hover {
        background: var(--maroon-hover);
        color: #FFFFFF;
        transform: translateY(-1px);
    }

    .btn-soft {
        background: var(--rose-tint);
        color: var(--maroon);
        border: 1px solid var(--rose-border);
        padding: 9px 16px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: .2s;
        cursor: pointer;
    }

    .btn-soft:hover {
        background: var(--rose-soft);
        color: var(--maroon);
    }

    .clean-card {
        background: #FFFFFF;
        border-radius: 18px;
        padding: 22px;
        border: 1px solid var(--rose-border);
        box-shadow: var(--card-shadow);
    }

    .accent-card-dark {
        background: linear-gradient(135deg, #7A2E3A 0%, #B87B89 100%);
        color: #FFFFFF;
        border-radius: 18px;
        padding: 18px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 12px 26px rgba(122, 46, 58, 0.22);
    }

    .dashed-card {
        background: var(--rose-tint);
        border: 1.5px dashed #DEC4CB;
        border-radius: 16px;
        padding: 14px;
        text-align: center;
        color: var(--text-muted);
        transition: .2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dashed-card:hover {
        border-color: var(--maroon);
        color: var(--maroon);
        background: var(--rose-soft);
    }

    .table-modern {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 8px;
    }

    .table-modern thead th {
        color: var(--text-muted);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        padding: 8px 14px;
        border: none;
    }

    .table-modern tbody tr {
        background: #FFFFFF;
        box-shadow: 0 4px 14px rgba(122, 46, 58, 0.04);
        transition: .2s;
    }

    .table-modern tbody td {
        padding: 13px 14px;
        font-size: 13px;
        vertical-align: middle;
        border-top: 1px solid #F6ECEF;
        border-bottom: 1px solid #F6ECEF;
    }

    .table-modern tbody td:first-child {
        border-left: 1px solid #F6ECEF;
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
    }

    .table-modern tbody td:last-child {
        border-right: 1px solid #F6ECEF;
        border-top-right-radius: 12px;
        border-bottom-right-radius: 12px;
    }

    .badge-pill {
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .badge-pill.indigo { background: var(--rose-soft); color: var(--maroon); }
    .badge-pill.mint { background: var(--mint-soft); color: var(--mint-accent); }
    .badge-pill.rose { background: var(--rose-badge); color: var(--rose-accent); }
    .badge-pill.amber { background: var(--amber-soft); color: var(--amber-accent); }
    .badge-pill.cyan { background: #E0F2FE; color: #0369A1; }
    .badge-pill.neutral { background: #F3F4F6; color: #4B5563; }

    .form-control, .form-select {
        border-radius: 10px;
        border: 1.5px solid var(--rose-border);
        padding: 10px 14px;
        font-size: 13px;
        color: var(--text-main);
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--rose-primary);
        box-shadow: 0 0 0 3px rgba(213, 166, 177, 0.25);
    }

    .form-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 6px;
    }

    @media (max-width: 991px) {
        body { padding: 10px; }
        .app-shell { flex-direction: column; padding-left: 0; margin-bottom: 76px; }
        .floating-sidebar {
            position: fixed;
            left: 50%;
            top: auto;
            bottom: 12px;
            transform: translateX(-50%);
            width: auto;
            flex-direction: row;
            padding: 8px 12px;
            overflow-x: auto;
            max-width: 96vw;
        }
        .pill-brand, .pill-divider, .pill-link::after { display: none; }
        .main-area { padding: 20px 16px; }
        .right-panel { width: 100%; border-radius: 0 0 28px 28px; }
    }

    @media print {
        body { background: #fff; padding: 0; }
        .floating-sidebar, .no-print { display: none !important; }
        .app-shell { box-shadow: none; border: none; padding-left: 0; }
    }
</style>
