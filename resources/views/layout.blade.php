<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hope Home Spa</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="/js/app.js" defer></script>

<style>
    :root {
        --primary: #1d4ed8;
        --primary-hover: #1e40af;
        --primary-light: #eff6ff;
        --primary-border: #bfdbfe;
        --secondary: #3b82f6;
        --bg: #f8fafc;
        --card-bg: #ffffff;
        --text-main: #0f172a;
        --text-muted: #64748b;
        --border: #e2e8f0;
        --danger: #dc2626;
        --danger-light: #fef2f2;
        --warn: #d97706;
        --warn-light: #fffbeb;
        --success: #059669;
        --success-light: #ecfdf5;
        --radius-lg: 18px;
        --radius-md: 12px;
        --radius-sm: 8px;
        --shadow: 0 8px 24px -6px rgba(29, 78, 216, 0.06);
        --shadow-sm: 0 3px 10px rgba(29, 78, 216, 0.04);
        --shadow-dd: 0 14px 30px -8px rgba(15, 23, 42, 0.14), 0 4px 12px -4px rgba(29, 78, 216, 0.08);
    }

    *, *::before, *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: var(--bg);
        color: var(--text-main);
        line-height: 1.5;
        -webkit-font-smoothing: antialiased;
        background-image: radial-gradient(circle at 0% 0%, #eff6ff 0%, transparent 45%),
                          radial-gradient(circle at 100% 100%, #dbeafe 0%, transparent 45%);
        background-attachment: fixed;
        padding: 16px 12px 56px;
    }

    header, nav, main {
        width: 100%;
        max-width: 820px;
        margin-left: auto;
        margin-right: auto;
    }

    header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
        padding: 14px 18px;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(12px);
        border: 1px solid var(--primary-border);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
    }

    header > div b {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--primary);
        letter-spacing: -0.02em;
    }

    header > div b::before {
        content: "💧";
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        background: linear-gradient(135deg, var(--secondary), var(--primary));
        border-radius: 8px;
        font-size: 0.95rem;
    }

    header > div .muted {
        margin-top: 2px;
        font-size: 0.82rem;
    }

    header form {
        margin: 0;
        width: auto;
    }

    nav {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 18px;
        padding: 6px;
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(10px);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-sm);
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }

    nav::-webkit-scrollbar { display: none; }

    nav a {
        flex: 1 0 auto;
        text-align: center;
        text-decoration: none;
        color: var(--text-muted);
        font-weight: 600;
        font-size: 0.85rem;
        padding: 9px 14px;
        border-radius: var(--radius-sm);
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    nav a:hover {
        color: var(--primary);
        background: var(--primary-light);
    }

    nav a.on {
        background: linear-gradient(135deg, var(--secondary), var(--primary));
        color: #ffffff;
        box-shadow: 0 3px 10px rgba(29, 78, 216, 0.24);
    }

    .msg {
        padding: 12px 16px;
        margin-bottom: 16px;
        border-radius: var(--radius-md);
        font-size: 0.88rem;
        font-weight: 600;
        background: var(--success-light);
        color: var(--success);
        border: 1px solid rgba(5, 150, 105, 0.22);
    }

    .msg.err {
        background: var(--danger-light);
        color: var(--danger);
        border-color: rgba(220, 38, 38, 0.22);
    }

    .card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 20px;
        margin-bottom: 16px;
        box-shadow: var(--shadow);
    }

    h2, h3 {
        font-weight: 700;
        color: var(--text-main);
        letter-spacing: -0.02em;
        overflow-wrap: anywhere;
    }

    h2 { font-size: 1.35rem; margin-bottom: 12px; }
    h3 { font-size: 1.1rem; margin-bottom: 10px; }

    .muted {
        font-size: 0.85rem;
        color: var(--text-muted);
        overflow-wrap: anywhere;
    }

    .row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
        flex-wrap: wrap;
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 14px;
        margin-bottom: 16px;
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .form-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 12px;
        min-width: 0;
    }

    label {
        display: flex;
        flex-direction: column;
        gap: 6px;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-muted);
        min-width: 0;
    }

    input, textarea {
        font-family: inherit;
        width: 100%;
        min-width: 0;
        padding: 11px 14px;
        border-radius: var(--radius-md);
        border: 1px solid var(--border);
        background-color: #f8fafc;
        color: var(--text-main);
        font-size: 0.92rem;
        font-weight: 500;
        transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        outline: none;
    }

    input:hover, textarea:hover {
        border-color: #93c5fd;
        background-color: #ffffff;
    }

    input:focus, textarea:focus {
        border-color: var(--primary);
        background-color: #ffffff;
        box-shadow: 0 0 0 4px rgba(29, 78, 216, 0.12);
    }

    textarea {
        resize: vertical;
        min-height: 96px;
    }

    /* ========== CUSTOM SMOOTH DROPDOWN (NO NATIVE RIGID POPUP) ========== */
    select.dd-native {
        position: absolute;
        opacity: 0;
        pointer-events: none;
        width: 1px;
        height: 1px;
    }

    .dd {
        position: relative;
        width: 100%;
        min-width: 0;
    }

    .dd.open {
        z-index: 45;
    }

    .dd-btn {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 14px;
        border-radius: var(--radius-md);
        border: 1px solid var(--primary-border);
        background: var(--primary-light);
        color: var(--primary);
        font-family: inherit;
        font-size: 0.92rem;
        font-weight: 600;
        cursor: pointer;
        text-align: left;
        box-shadow: none !important;
        transform: none !important;
        transition: background-color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .dd-btn:hover {
        background: #e0edff;
        border-color: #93c5fd;
    }

    .dd.open .dd-btn {
        background: #ffffff;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(29, 78, 216, 0.12) !important;
    }

    .dd-label {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .dd-chevron {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
        color: var(--primary);
        transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .dd.open .dd-chevron {
        transform: rotate(180deg);
    }

    .dd-menu {
        display: none;
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        min-width: 170px;
        max-height: 240px;
        overflow-y: auto;
        padding: 6px;
        background: #ffffff;
        border: 1px solid var(--primary-border);
        border-radius: 14px;
        box-shadow: var(--shadow-dd);
        z-index: 60;
        opacity: 0;
        transform: translateY(-6px) scale(0.98);
        transition: opacity 0.16s ease, transform 0.16s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .dd.open .dd-menu {
        display: block;
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    .dd-item {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 9px 12px;
        border-radius: 10px;
        border: none;
        background: transparent !important;
        color: var(--text-main) !important;
        font-family: inherit;
        font-size: 0.88rem;
        font-weight: 500;
        text-align: left;
        cursor: pointer;
        box-shadow: none !important;
        transform: none !important;
        transition: background-color 0.14s ease, color 0.14s ease;
    }

    .dd-item:hover {
        background: var(--primary-light) !important;
        color: var(--primary) !important;
    }

    .dd-item.selected {
        background: linear-gradient(135deg, var(--secondary), var(--primary)) !important;
        color: #ffffff !important;
        font-weight: 700;
    }

    /* Buttons & Chips */
    button, .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-family: inherit;
        font-weight: 600;
        font-size: 0.88rem;
        padding: 10px 18px;
        border-radius: var(--radius-md);
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        white-space: nowrap;
    }

    button:not(.danger):not(.alt):not(.dd-btn):not(.dd-item) {
        background: linear-gradient(135deg, var(--secondary), var(--primary));
        color: #fff;
        box-shadow: 0 4px 12px rgba(29, 78, 216, 0.22);
    }

    button:not(.danger):not(.alt):not(.dd-btn):not(.dd-item):hover {
        background: linear-gradient(135deg, var(--primary), var(--primary-hover));
        transform: translateY(-1px);
    }

    button.alt {
        background: var(--primary-light);
        color: var(--primary);
        border: 1px solid var(--primary-border);
    }

    button.alt:hover {
        background: #dbeafe;
    }

    button.danger {
        background: var(--danger-light);
        color: var(--danger);
        border: 1px solid rgba(220, 38, 38, 0.22);
    }

    button.danger:hover {
        background: #fee2e2;
    }

    .chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 13px;
        background: var(--primary-light);
        color: var(--primary);
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.8rem;
        text-decoration: none;
        transition: background 0.2s ease;
        white-space: nowrap;
    }

    .chip:hover {
        background: #dbeafe;
    }

    .tag {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
        background: var(--primary-light);
        color: var(--primary);
        max-width: 100%;
    }

    .tag.warn {
        background: var(--warn-light);
        color: var(--warn);
    }

    .tag.success {
        background: var(--success-light);
        color: var(--success);
    }

    details.card {
        padding: 0;
        overflow: visible;
    }

    details > summary {
        list-style: none;
        padding: 16px 20px;
        cursor: pointer;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #ffffff;
        border-radius: var(--radius-lg);
        user-select: none;
    }

    details > summary::-webkit-details-marker { display: none; }

    details > summary::after {
        content: "";
        width: 16px;
        height: 16px;
        flex-shrink: 0;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%231d4ed8' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: center;
        transition: transform 0.2s ease;
    }

    details[open] > summary {
        border-bottom-left-radius: 0;
        border-bottom-right-radius: 0;
    }

    details[open] > summary::after {
        transform: rotate(180deg);
    }

    .details-content {
        padding: 16px 20px 20px;
        border-top: 1px dashed var(--border);
        background: #fbfcfe;
        border-bottom-left-radius: var(--radius-lg);
        border-bottom-right-radius: var(--radius-lg);
    }

    .scroll {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    table {
        width: 100%;
        min-width: 480px;
        border-collapse: collapse;
        text-align: left;
        font-size: 0.88rem;
    }

    th {
        padding: 11px 14px;
        color: var(--text-muted);
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 2px solid var(--border);
        white-space: nowrap;
    }

    td {
        padding: 12px 14px;
        border-bottom: 1px solid var(--border);
        color: var(--text-main);
        vertical-align: middle;
    }

    tr:last-child td { border-bottom: none; }

    .folder {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 20px 16px;
        text-decoration: none;
        color: var(--text-main);
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        gap: 8px;
        min-width: 0;
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .folder:hover {
        transform: translateY(-2px);
        border-color: var(--primary);
        box-shadow: 0 10px 22px rgba(29, 78, 216, 0.08);
    }

    .folder-icon {
        font-size: 2.2rem;
        line-height: 1;
    }

    .pre-box {
        background: #f1f5f9;
        padding: 12px;
        border-radius: var(--radius-sm);
        font-family: monospace;
        font-size: 0.82rem;
        white-space: pre-wrap;
        word-break: break-word;
        border: 1px solid var(--border);
        color: #334155;
    }

    @media (max-width: 640px) {
        body { padding: 12px 10px 48px; }
        header { padding: 12px 14px; border-radius: var(--radius-md); }
        header > div b { font-size: 1.02rem; }
        header form button { padding: 8px 13px; font-size: 0.82rem; width: auto; }
        nav { padding: 5px; gap: 4px; border-radius: var(--radius-md); }
        nav a { padding: 8px 11px; font-size: 0.8rem; }
        .card { padding: 16px; border-radius: var(--radius-md); }
        details > summary { padding: 14px 16px; }
        .details-content { padding: 14px 16px 16px; }
        .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        .form-grid-2, .form-grid-3 { grid-template-columns: 1fr; gap: 12px; }
        h2 { font-size: 1.2rem; }
        h3 { font-size: 1.02rem; }
        main button:not(.dd-btn):not(.dd-item), main .btn { width: 100%; }
        .row > form, .row > form input[type="month"] { width: 100%; max-width: 100% !important; }
    }

    @media (max-width: 380px) {
        .grid { grid-template-columns: 1fr; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const chevronSvg = `<svg class="dd-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>`;

    function closeAll(except) {
        document.querySelectorAll('.dd.open').forEach(function (d) {
            if (d !== except) d.classList.remove('open');
        });
    }

    document.querySelectorAll('select').forEach(function (sel) {
        if (sel.dataset.ddReady) return;
        sel.dataset.ddReady = '1';
        sel.classList.add('dd-native');

        const wrap = document.createElement('div');
        wrap.className = 'dd';
        if (sel.style.flex) wrap.style.flex = sel.style.flex;

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'dd-btn';

        const labelSpan = document.createElement('span');
        labelSpan.className = 'dd-label';

        const menu = document.createElement('div');
        menu.className = 'dd-menu';

        function syncText() {
            const opt = sel.options[sel.selectedIndex] || sel.options[0];
            labelSpan.textContent = opt ? opt.textContent : '';
            menu.querySelectorAll('.dd-item').forEach(function (item, idx) {
                item.classList.toggle('selected', idx === sel.selectedIndex);
            });
        }

        Array.from(sel.options).forEach(function (opt, idx) {
            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'dd-item' + (idx === sel.selectedIndex ? ' selected' : '');
            item.textContent = opt.textContent;
            item.addEventListener('click', function (e) {
                e.stopPropagation();
                const changed = sel.value !== opt.value || sel.selectedIndex !== idx;
                sel.selectedIndex = idx;
                sel.value = opt.value;
                syncText();
                wrap.classList.remove('open');
                if (changed) {
                    sel.dispatchEvent(new Event('change', { bubbles: true }));
                    if (typeof sel.onchange === 'function') sel.onchange.call(sel, new Event('change'));
                    if (sel.hasAttribute('onchange') && sel.form) sel.form.submit();
                }
            });
            menu.appendChild(item);
        });

        btn.appendChild(labelSpan);
        btn.insertAdjacentHTML('beforeend', chevronSvg);

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = wrap.classList.contains('open');
            closeAll(wrap);
            wrap.classList.toggle('open', !isOpen);
        });

        sel.parentNode.insertBefore(wrap, sel);
        wrap.appendChild(btn);
        wrap.appendChild(menu);
        wrap.appendChild(sel);
        syncText();
    });

    document.addEventListener('click', function () {
        closeAll(null);
    });
});
</script>
</head>
<body>
@auth
<header>
  <div><b>Hope Home Spa</b><div class="muted">Halo, {{ auth()->user()->name }}</div></div>
  <form method="post" action="{{ route('logout') }}">@csrf <button class="alt">Keluar</button></form>
</header>
@if(auth()->user()->role === 'admin')
<nav>
  @foreach(['folders'=>'Rekap terapis','sales'=>'Penjualan','attendance'=>'Absensi','accounts'=>'Akun','settings'=>'Pengaturan'] as $route=>$label)
    <a href="{{ route('admin.'.$route) }}" class="{{ request()->routeIs('admin.'.$route) ? 'on' : '' }}">{{ $label }}</a>
  @endforeach
</nav>
@endif
@endauth
<main>
  @if(session('ok'))<div class="msg">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="msg err">{{ $errors->first() }}</div>@endif
  @yield('content')
</main>
</body>
</html>