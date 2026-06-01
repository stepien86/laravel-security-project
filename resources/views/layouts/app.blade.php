<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laravel Security Demo – @yield('title', 'Panel')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            color: #333;
            min-height: 100vh;
        }

        /* ── NAVBAR ── */
        nav {
            background: #1a1a2e;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 62px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        .nav-brand {
            color: #00d4ff;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-decoration: none;
        }

        .nav-brand span {
            color: #fff;
            font-weight: 400;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            list-style: none;
        }

        .nav-links a,
        .nav-links button {
            display: block;
            padding: 0.45rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: background 0.15s;
            border: none;
            cursor: pointer;
            background: transparent;
            font-family: inherit;
        }

        .nav-links a.active-dash {
            background: #16213e;
            color: #00d4ff;
        }

        .nav-links a:not(.btn-vuln):not(.btn-secure):not(.active-dash) {
            color: #ccc;
        }

        .nav-links a:not(.btn-vuln):not(.btn-secure):not(.active-dash):hover {
            background: #16213e;
            color: #fff;
        }

        .btn-vuln {
            background: rgba(255, 71, 87, 0.15) !important;
            color: #ff4757 !important;
            border: 1px solid rgba(255, 71, 87, 0.3) !important;
        }

        .btn-vuln:hover {
            background: rgba(255, 71, 87, 0.28) !important;
        }

        .btn-vuln.active {
            background: rgba(255, 71, 87, 0.35) !important;
            border-color: #ff4757 !important;
        }

        .btn-secure {
            background: rgba(0, 200, 151, 0.15) !important;
            color: #00c897 !important;
            border: 1px solid rgba(0, 200, 151, 0.3) !important;
        }

        .btn-secure:hover {
            background: rgba(0, 200, 151, 0.28) !important;
        }

        .btn-secure.active {
            background: rgba(0, 200, 151, 0.35) !important;
            border-color: #00c897 !important;
        }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #aaa;
            font-size: 0.85rem;
        }

        .nav-user strong {
            color: #fff;
        }

        .btn-logout {
            color: #888 !important;
            font-size: 0.82rem !important;
        }

        .btn-logout:hover {
            color: #fff !important;
            background: #2a2a3e !important;
        }

        /* ── BREADCRUMB ── */
        .breadcrumb {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 0.6rem 2rem;
            font-size: 0.82rem;
            color: #888;
        }

        .breadcrumb a {
            color: #6b7280;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            color: #1a1a2e;
        }

        .breadcrumb span {
            color: #1a1a2e;
            font-weight: 500;
        }

        /* ── MAIN CONTENT ── */
        .main-wrapper {
            max-width: 1100px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        /* ── PAGE HEADER ── */
        .page-header {
            margin-bottom: 1.75rem;
        }

        .page-header h1 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 0.3rem;
        }

        .page-header p {
            color: #6b7280;
            font-size: 0.93rem;
        }

        /* ── BADGES ── */
        .badge {
            display: inline-block;
            padding: 0.2rem 0.65rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-danger {
            background: #fee2e2;
            color: #dc2626;
        }

        .badge-success {
            background: #dcfce7;
            color: #16a34a;
        }

        .badge-info {
            background: #dbeafe;
            color: #2563eb;
        }

        .badge-warning {
            background: #fef3c7;
            color: #d97706;
        }

        /* ── CARDS ── */
        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
            margin-bottom: 1.5rem;
        }

        .card-header {
            padding: 1rem 1.5rem 0.75rem;
            border-bottom: 1px solid #f0f2f5;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .card-header h2 {
            font-size: 1rem;
            font-weight: 600;
            color: #1a1a2e;
            flex: 1;
        }

        .card-body {
            padding: 1.25rem 1.5rem;
        }

        /* ── ALERTS ── */
        .alert {
            padding: 0.85rem 1.1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            border-left: 4px solid;
        }

        .alert-danger {
            background: #fee2e2;
            border-color: #dc2626;
            color: #7f1d1d;
        }

        .alert-success {
            background: #dcfce7;
            border-color: #16a34a;
            color: #14532d;
        }

        .alert-warning {
            background: #fef3c7;
            border-color: #d97706;
            color: #78350f;
        }

        .alert-info {
            background: #dbeafe;
            border-color: #2563eb;
            color: #1e3a5f;
        }

        /* ── FORMS ── */
        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.35rem;
        }

        .form-control {
            width: 100%;
            padding: 0.55rem 0.85rem;
            border: 1.5px solid #d1d5db;
            border-radius: 7px;
            font-size: 0.92rem;
            font-family: inherit;
            transition: border-color 0.15s;
            background: #fff;
        }

        .form-control:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-control.is-invalid {
            border-color: #dc2626;
        }

        .btn {
            padding: 0.55rem 1.3rem;
            border-radius: 7px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            font-family: inherit;
            transition: opacity 0.15s, transform 0.1s;
        }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-danger {
            background: #dc2626;
            color: #fff;
        }

        .btn-success {
            background: #16a34a;
            color: #fff;
        }

        .btn-sm {
            padding: 0.35rem 0.8rem;
            font-size: 0.82rem;
        }

        /* ── CODE BLOCKS ── */
        .code-block {
            background: #1a1a2e;
            color: #e2e8f0;
            border-radius: 8px;
            padding: 1rem 1.25rem;
            font-family: 'Courier New', monospace;
            font-size: 0.85rem;
            overflow-x: auto;
            line-height: 1.6;
        }

        .code-block .c-green {
            color: #00c897;
        }

        .code-block .c-red {
            color: #ff4757;
        }

        .code-block .c-yellow {
            color: #ffd32a;
        }

        .code-block .c-blue {
            color: #74b9ff;
        }

        .code-block .c-gray {
            color: #636e72;
        }

        /* ── RESULTS TABLE ── */
        .results-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        .results-table th {
            background: #f8fafc;
            padding: 0.65rem 1rem;
            text-align: left;
            font-size: 0.8rem;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e5e7eb;
        }

        .results-table td {
            padding: 0.7rem 1rem;
            border-bottom: 1px solid #f0f2f5;
            vertical-align: middle;
        }

        .results-table tr:last-child td {
            border-bottom: none;
        }

        .results-table tr:hover td {
            background: #f8fafc;
        }

        /* ── FOOTER ── */
        footer {
            text-align: center;
            padding: 2rem;
            color: #9ca3af;
            font-size: 0.8rem;
        }
    </style>
</head>

<body>

    <nav>
        <a href="{{ route('dashboard') }}" class="nav-brand">
            🔐 Laravel<span> Security Demo</span>
        </a>

        <ul class="nav-links">
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active-dash' : '' }}">
                    🏠 Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('vulnerable.index') }}"
                    class="btn-vuln {{ request()->routeIs('vulnerable.*') ? 'active' : '' }}">
                    ☠️ Strona Podatna
                </a>
            </li>
            <li>
                <a href="{{ route('secure.index') }}"
                    class="btn-secure {{ request()->routeIs('secure.*') ? 'active' : '' }}">
                    🛡️ Strona Bezpieczna
                </a>
            </li>
        </ul>

        <div class="nav-user">
            <span>Zalogowany jako <strong>{{ Auth::user()->name }}</strong></span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" class="btn-logout nav-links a">Wyloguj →</button>
            </form>
        </div>
    </nav>

    @if (isset($breadcrumbs))
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            @foreach ($breadcrumbs as $label => $url)
                &nbsp;/&nbsp;
                @if ($loop->last)
                    <span>{{ $label }}</span>
                @else
                    <a href="{{ $url }}">{{ $label }}</a>
                @endif
            @endforeach
        </div>
    @endif

    <div class="main-wrapper">
        @yield('content')
    </div>

    <footer>
        Laravel Security Demo &nbsp;·&nbsp; Projekt zaliczeniowy — Analiza bezpieczeństwa Laravel
    </footer>

</body>

</html>
