<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --indigo-primary: #1C1917;
        --indigo-dark: #0F0E0D;
        --indigo-hover: #332E2B;
        --lavender-soft: #F4F1EC;
        --lavender-tint: #FAF9F7;
        --lavender-border: #EAE6E1;
        --cyan-accent: #A8A29E;
        --mint-accent: #16A34A;
        --mint-soft: #DCFCE7;
        --amber-accent: #D97706;
        --amber-soft: #FEF3C7;
        --rose-accent: #B91C1C;
        --rose-soft: #FEE2E2;
        --text-main: #1C1917;
        --text-muted: #78716C;
    }

    * { box-sizing: border-box; }

    body {
        margin: 0;
        min-height: 100vh;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        color: var(--text-main);
        background: #FAF9F7;
        padding: 24px 16px;
    }

    a { text-decoration: none; }

    .public-card {
        background: #FFFFFF;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(28, 25, 23, 0.04);
        border: 1px solid var(--lavender-border);
    }

    .public-header {
        background: #1C1917;
        color: #FFFFFF;
        padding: 28px 30px;
        position: relative;
        overflow: hidden;
    }

    .public-brand-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #FFFFFF;
        background: rgba(255, 255, 255, 0.18);
        padding: 5px 12px;
        border-radius: 20px;
        margin-bottom: 12px;
    }

    .public-body {
        padding: 28px 30px;
    }

    .form-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 7px;
    }

    .form-control,
    .form-select {
        border-radius: 10px;
        border: 1.5px solid var(--lavender-border);
        padding: 11px 14px;
        font-size: 13px;
        color: var(--text-main);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--cyan-accent);
        box-shadow: 0 0 0 3px rgba(213, 166, 177, 0.25);
    }

    .btn-indigo {
        background: var(--indigo-primary);
        color: #FFFFFF;
        border: none;
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: .2s;
        cursor: pointer;
    }

    .btn-indigo:hover {
        background: var(--indigo-hover);
        color: #FFFFFF;
    }

    .btn-soft {
        background: var(--lavender-tint);
        color: var(--indigo-primary);
        border: 1px solid var(--lavender-border);
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        transition: .2s;
    }

    .btn-soft:hover {
        background: var(--lavender-soft);
        color: var(--indigo-dark);
    }

    .badge-pill {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .badge-pill.indigo { background: var(--lavender-soft); color: var(--indigo-primary); }
    .badge-pill.mint { background: var(--mint-soft); color: var(--mint-accent); }
    .badge-pill.amber { background: var(--amber-soft); color: var(--amber-accent); }
    .badge-pill.rose { background: var(--rose-soft); color: var(--rose-accent); }
</style>
