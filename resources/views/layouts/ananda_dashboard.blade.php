<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#e4e6ff">
    <title>@yield('title', 'Tugas Kuliah Ananda')</title>
    <style>
        :root {
            color-scheme: light;
            --page: #e4e6ff;
            --surface: #ffffff;
            --surface-soft: #f5f6ff;
            --ink: #1c2742;
            --muted: #64708a;
            --line: #e7eaf3;
            --blue: #5368e8;
            --blue-dark: #3f55d0;
            --purple: #6e63d7;
            --green: #237b70;
            --amber: #805d12;
            --red: #a63e4b;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            background: var(--page);
            color: var(--ink);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            font-size: 15px;
            line-height: 1.5;
        }

        a, button, summary, select, label[for] { cursor: pointer; }
        button:disabled, select:disabled, [aria-disabled="true"] { cursor: not-allowed; }
        :focus-visible { outline: 3px solid var(--purple); outline-offset: 3px; }
        a { color: inherit; }
        button, input, select { font: inherit; }
        button { color: inherit; }

        .dashboard-shell {
            display: grid;
            grid-template-columns: 220px minmax(0, 1fr) 290px;
            width: min(1480px, calc(100% - 48px));
            min-height: min(820px, calc(100vh - 80px));
            margin: 40px auto;
            overflow: hidden;
            border: 1px solid rgba(75, 88, 160, 0.08);
            border-radius: 28px;
            background: var(--surface);
            box-shadow: 0 24px 70px rgba(67, 77, 157, 0.16);
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            padding: 28px 16px 20px;
            border-right: 1px solid var(--line);
            background: var(--surface);
        }

        .brand {
            display: block;
            padding: 0 12px;
            color: var(--ink);
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -0.04em;
            text-decoration: none;
        }

        .brand small {
            display: block;
            margin-top: 2px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.12em;
        }

        .sidebar-nav {
            display: grid;
            gap: 7px;
            margin-top: 38px;
        }

        .nav-link {
            display: flex;
            min-height: 44px;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 140ms ease, color 140ms ease;
        }

        .nav-link:hover, .nav-link:active, .nav-link[aria-current="page"] {
            background: #eef0ff;
            color: var(--blue-dark);
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 28px 12px 0;
        }

        .sidebar-footer a {
            color: var(--muted);
            font-size: 12px;
            text-decoration: none;
        }

        .sidebar-footer a:hover { color: var(--blue-dark); }

        .main-panel { min-width: 0; padding: 26px 28px 30px; }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 22px;
        }

        .topbar-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.04em;
        }

        .topbar-user {
            max-width: 230px;
            overflow-wrap: anywhere;
            font-size: 13px;
            font-weight: 700;
            text-align: right;
        }

        .search-form {
            display: flex;
            align-items: end;
            gap: 8px;
            margin-bottom: 20px;
        }

        .search-field { min-width: 0; flex: 1; }
        .field-label {
            display: block;
            margin-bottom: 6px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
        }

        .field-control {
            display: block;
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            border: 1px solid #dfe3ef;
            border-radius: 9px;
            background: #fff;
            color: var(--ink);
        }

        .field-control::placeholder { color: #78839a; }
        .field-control:focus { border-color: var(--blue); outline: 2px solid rgba(83, 104, 232, 0.16); }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .form-field--wide { grid-column: 1 / -1; }

        .button {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            padding: 9px 16px;
            border: 1px solid transparent;
            border-radius: 9px;
            background: var(--blue);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: background-color 140ms ease, border-color 140ms ease, transform 140ms ease;
        }

        .button:hover { background: var(--blue-dark); }
        .button:active { transform: translateY(1px); }
        .button--quiet { border-color: #dfe3ef; background: #fff; color: var(--ink); }
        .button--quiet:hover { border-color: var(--blue); background: #f6f7ff; }
        .button--danger { border-color: #f0d7dc; background: #fff; color: var(--red); }
        .button--danger:hover { background: #fff1f2; }

        .welcome-banner {
            display: flex;
            min-height: 150px;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 24px 26px;
            border-radius: 18px;
            background: var(--blue);
            color: #fff;
        }

        .welcome-banner h1 {
            margin: 4px 0 5px;
            font-size: clamp(24px, 3vw, 32px);
            line-height: 1.15;
            letter-spacing: -0.04em;
        }

        .welcome-banner p { margin: 0; color: #eef0ff; font-size: 13px; }
        .welcome-kicker { font-size: 11px !important; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; }
        .welcome-total { flex: 0 0 auto; padding-left: 18px; border-left: 1px solid rgba(255,255,255,.35); text-align: center; }
        .welcome-total strong { display: block; font-size: 34px; line-height: 1.1; }
        .welcome-total span { font-size: 11px; }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin: 18px 0;
        }

        .summary-card {
            min-width: 0;
            padding: 16px;
            border: 1px solid var(--line);
            border-radius: 13px;
            background: var(--surface);
        }

        .summary-card p { margin: 0; color: var(--muted); font-size: 11px; font-weight: 600; }
        .summary-card strong { display: block; margin-top: 7px; color: var(--ink); font-size: 25px; line-height: 1.1; }
        .summary-card--active strong { color: var(--blue-dark); }
        .summary-card--done strong { color: var(--green); }

        .panel {
            margin-top: 18px;
            padding: 18px;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: var(--surface);
        }

        .add-panel summary {
            display: flex;
            min-height: 44px;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            color: var(--blue-dark);
            font-size: 13px;
            font-weight: 700;
            list-style-position: inside;
        }

        .add-panel[open] summary { margin-bottom: 16px; }
        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 12px;
            margin: 26px 0 12px;
        }

        .section-heading h2, .right-panel h2 { margin: 0; font-size: 16px; letter-spacing: -0.02em; }
        .section-heading p { margin: 3px 0 0; color: var(--muted); font-size: 11px; }
        .section-heading a { color: var(--blue-dark); font-size: 12px; font-weight: 700; text-decoration: none; }
        .task-list { display: grid; gap: 9px; }

        .task-row {
            display: grid;
            grid-template-columns: minmax(0, 1.3fr) minmax(110px, .75fr) minmax(100px, .7fr) auto;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            border: 1px solid var(--line);
            border-radius: 11px;
            background: #fff;
        }

        .task-title { overflow-wrap: anywhere; font-size: 13px; font-weight: 700; }
        .task-meta { margin-top: 2px; color: var(--muted); font-size: 11px; }
        .task-date { color: var(--muted); font-size: 11px; }
        .status-chip {
            display: inline-flex;
            min-height: 26px;
            align-items: center;
            padding: 3px 8px;
            border-radius: 6px;
            background: #eef0ff;
            color: var(--blue-dark);
            font-size: 10px;
            font-weight: 700;
        }

        .status-chip--active { background: #eeeaff; color: #5549a5; }
        .status-chip--done { background: #e7f5f1; color: #216d63; }
        .task-actions { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 7px; }
        .task-actions .button { min-height: 40px; padding: 7px 11px; }

        .empty-state, .alert {
            padding: 18px;
            border: 1px dashed #cfd5e8;
            border-radius: 12px;
            background: var(--surface-soft);
        }

        .empty-state h3 { margin: 0; font-size: 14px; }
        .empty-state p { margin: 4px 0 12px; color: var(--muted); font-size: 12px; }
        .alert { margin-bottom: 16px; border-style: solid; border-color: #e5bfc6; background: #fff5f6; color: #7e2936; }
        .alert ul { margin: 6px 0 0; padding-left: 20px; }
        .right-panel { min-width: 0; padding: 28px 20px; border-left: 1px solid var(--line); background: #f8f9ff; }
        .right-panel section + section { margin-top: 28px; }
        .aside-intro { margin: 4px 0 16px; color: var(--muted); font-size: 11px; }
        .deadline-list { display: grid; gap: 10px; }

        .deadline-item {
            display: grid;
            grid-template-columns: 48px minmax(0, 1fr);
            align-items: center;
            gap: 10px;
            padding: 10px;
            border: 1px solid var(--line);
            border-radius: 11px;
            background: #fff;
        }

        .deadline-date {
            display: grid;
            min-height: 48px;
            place-content: center;
            border-radius: 8px;
            background: #eef0ff;
            color: var(--blue-dark);
            text-align: center;
        }

        .deadline-date strong { font-size: 16px; line-height: 1.1; }
        .deadline-date span { font-size: 9px; }
        .deadline-name { overflow-wrap: anywhere; font-size: 11px; font-weight: 700; }
        .deadline-course { margin-top: 2px; color: var(--muted); font-size: 10px; }
        .right-note { margin-top: 18px; padding: 14px; border-radius: 11px; background: #eeefff; color: #454d88; font-size: 11px; }
        .right-note p { margin: 4px 0 0; }

        @media (max-width: 1120px) {
            .dashboard-shell { grid-template-columns: 200px minmax(0, 1fr); }
            .right-panel { grid-column: 2; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; border-top: 1px solid var(--line); border-left: 0; }
            .right-panel section + section { margin-top: 0; }
        }

        @media (max-width: 720px) {
            html { scroll-behavior: auto; }
            .dashboard-shell { display: block; width: 100%; min-height: 100vh; margin: 0; overflow: visible; border: 0; border-radius: 0; box-shadow: none; }
            .sidebar { padding: 18px 16px 12px; border-right: 0; border-bottom: 1px solid var(--line); }
            .sidebar-nav { display: flex; overflow-x: auto; gap: 5px; margin-top: 14px; padding-bottom: 2px; }
            .nav-link { flex: 0 0 auto; padding: 8px 10px; font-size: 12px; }
            .sidebar-footer { padding: 12px 10px 0; }
            .main-panel { padding: 18px 16px 24px; }
            .topbar { align-items: flex-start; }
            .welcome-banner { min-height: 138px; padding: 20px; }
            .summary-grid { gap: 8px; }
            .summary-card { padding: 12px; }
            .summary-card strong { font-size: 21px; }
            .task-row { grid-template-columns: minmax(0, 1fr); gap: 8px; }
            .task-actions { justify-content: flex-start; }
            .right-panel { display: block; padding: 20px 16px 26px; }
            .right-panel section + section { margin-top: 24px; }
        }

        @media (max-width: 420px) {
            .topbar { flex-direction: column; }
            .topbar-user { max-width: none; text-align: left; }
            .summary-grid { grid-template-columns: 1fr; }
            .search-form { align-items: end; }
            .welcome-total { padding-left: 12px; }
            .form-grid { grid-template-columns: 1fr; }
            .form-field--wide { grid-column: auto; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <div class="dashboard-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('ananda.index', ['menu' => 'ringkasan']) }}">
                Tugas Ananda
                <small>PERSONAL DASHBOARD</small>
            </a>
            <nav class="sidebar-nav" aria-label="Navigasi tugas kuliah">
                <a class="nav-link" href="{{ route('ananda.index', ['menu' => 'ringkasan']) }}" @if (($activeMenu ?? null) === 'ringkasan') aria-current="page" @endif>Ringkasan</a>
                <a class="nav-link" href="{{ route('ananda.index', ['menu' => 'daftar-tugas']) }}" @if (($activeMenu ?? null) === 'daftar-tugas') aria-current="page" @endif>Daftar tugas</a>
                <a class="nav-link" href="{{ route('ananda.index', ['menu' => 'tambah-tugas']) }}" @if (($activeMenu ?? null) === 'tambah-tugas') aria-current="page" @endif>Tambah tugas</a>
                <a class="nav-link" href="{{ route('ananda.index', ['menu' => 'tenggat']) }}" @if (($activeMenu ?? null) === 'tenggat') aria-current="page" @endif>Tenggat</a>
            </nav>
            <footer class="sidebar-footer">
                <a href="/">Kembali ke beranda kelompok</a>
            </footer>
        </aside>

        @yield('content')

        <aside class="right-panel" aria-label="Informasi tugas">
            @yield('aside')
        </aside>
    </div>
</body>
</html>
