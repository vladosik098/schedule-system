<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'System Plan Zajęć')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }

        body {
            background-color: #0f172a;
            color: #e2e8f0;
            min-height: 100vh;
            display: flex;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background-color: #0f172a;
            border-right: 1px solid #1e293b;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            border-bottom: 1px solid #1e293b;
        }

        .sidebar-brand .brand-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #6366f1, #818cf8);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; color: #fff;
            flex-shrink: 0;
        }

        .sidebar-brand .brand-text {
            font-size: 0.85rem;
            font-weight: 700;
            color: #f1f5f9;
            line-height: 1.2;
        }

        .sidebar-brand .brand-sub {
            font-size: 0.65rem;
            color: #64748b;
            font-weight: 400;
        }

        .sidebar-nav {
            padding: 1rem 0.75rem;
            flex: 1;
        }

        .nav-section-label {
            font-size: 0.65rem;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 0.5rem 0.75rem 0.4rem;
            margin-top: 0.5rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.6rem 0.75rem;
            border-radius: 8px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.15s ease;
            margin-bottom: 2px;
        }

        .sidebar-link:hover {
            background-color: #1e293b;
            color: #e2e8f0;
        }

        .sidebar-link.active {
            background-color: #312e81;
            color: #a5b4fc;
        }

        .sidebar-link i {
            font-size: 1rem;
            width: 18px;
            text-align: center;
        }

        /* ── MAIN AREA ── */
        .main-wrapper {
            margin-left: 240px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #0f172a;
        }

        /* ── TOP BAR ── */
        .topbar {
            height: 60px;
            background-color: #0f172a;
            border-bottom: 1px solid #1e293b;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.75rem;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-breadcrumb {
            font-size: 0.875rem;
            color: #64748b;
        }

        .topbar-breadcrumb .current {
            color: #e2e8f0;
            font-weight: 600;
        }

        .topbar-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background-color: #1e293b;
            border: 1px solid #334155;
            border-radius: 8px;
            padding: 0.35rem 0.75rem;
            font-size: 0.8rem;
            color: #94a3b8;
        }

        /* ── PAGE CONTENT ── */
        .page-content {
            padding: 2rem 1.75rem;
            flex: 1;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: 0.25rem;
        }

        .page-subtitle {
            font-size: 0.875rem;
            color: #64748b;
            margin-bottom: 1.5rem;
        }

        /* ── CARD ── */
        .dark-card {
            background-color: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
            padding: 1.5rem;
        }

        /* ── TABLE ── */
        .dark-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            color: #e2e8f0;
        }

        .dark-table thead th {
            background-color: #0f172a;
            color: #94a3b8;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #334155;
        }

        .dark-table thead th:first-child { border-radius: 8px 0 0 0; }
        .dark-table thead th:last-child  { border-radius: 0 8px 0 0; }

        .dark-table tbody tr {
            transition: background-color 0.1s ease;
        }

        .dark-table tbody tr:hover {
            background-color: #263045;
        }

        .dark-table tbody td {
            padding: 0.8rem 1rem;
            border-bottom: 1px solid #1e293b;
            font-size: 0.875rem;
            vertical-align: middle;
        }

        .dark-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* ── BUTTONS ── */
        .btn-primary {
            background-color: #6366f1 !important;
            border-color: #6366f1 !important;
            color: #fff !important;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 8px;
            padding: 0.45rem 1rem;
            transition: all 0.15s ease;
        }
        .btn-primary:hover {
            background-color: #4f46e5 !important;
            border-color: #4f46e5 !important;
        }

        .btn-secondary {
            background-color: #334155 !important;
            border-color: #334155 !important;
            color: #cbd5e1 !important;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 8px;
            padding: 0.45rem 1rem;
        }
        .btn-secondary:hover {
            background-color: #475569 !important;
            border-color: #475569 !important;
        }

        .btn-success {
            background-color: #10b981 !important;
            border-color: #10b981 !important;
            color: #fff !important;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 8px;
            padding: 0.45rem 1rem;
        }
        .btn-success:hover { background-color: #059669 !important; border-color: #059669 !important; }

        .btn-warning {
            background-color: #f59e0b !important;
            border-color: #f59e0b !important;
            color: #0f172a !important;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 8px;
        }
        .btn-warning:hover { background-color: #d97706 !important; border-color: #d97706 !important; }

        .btn-danger {
            background-color: #ef4444 !important;
            border-color: #ef4444 !important;
            color: #fff !important;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 8px;
        }
        .btn-danger:hover { background-color: #dc2626 !important; border-color: #dc2626 !important; }

        .btn-info {
            background-color: #0ea5e9 !important;
            border-color: #0ea5e9 !important;
            color: #fff !important;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 8px;
        }
        .btn-info:hover { background-color: #0284c7 !important; border-color: #0284c7 !important; }

        .btn-sm {
            padding: 0.25rem 0.6rem !important;
            font-size: 0.78rem !important;
            border-radius: 6px !important;
        }

        /* ── FORMS ── */
        .form-control, .form-select {
            background-color: #0f172a !important;
            border: 1px solid #334155 !important;
            color: #e2e8f0 !important;
            border-radius: 8px;
            font-size: 0.875rem;
            padding: 0.55rem 0.85rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15) !important;
            outline: none;
        }

        .form-control::placeholder { color: #475569; }

        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.4rem;
        }

        select option { background-color: #1e293b; color: #e2e8f0; }

        /* ── ALERT ── */
        .alert-danger {
            background-color: rgba(239,68,68,0.12) !important;
            border: 1px solid rgba(239,68,68,0.35) !important;
            color: #fca5a5 !important;
            border-radius: 10px;
            font-size: 0.875rem;
        }

        /* ── TOOLBAR (buttons above table) ── */
        .page-toolbar {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 1.25rem;
            flex-wrap: wrap;
        }

        /* ── FORM CARD ── */
        .form-card {
            background-color: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
            padding: 1.75rem;
            max-width: 640px;
        }

        /* ── PLAN TABLE ── */
        .plan-table-wrap {
            background-color: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
            overflow: hidden;
        }

        /* ── FILTER BAR ── */
        .filter-bar {
            background-color: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.25rem;
        }
    </style>
</head>
<body>

{{-- ════════ SIDEBAR ════════ --}}
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-calendar3"></i></div>
        <div>
            <div class="brand-text">Plan Zajęć</div>
            <div class="brand-sub">System zarządzania</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Nawigacja</div>

        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ Request::is('/') ? 'active' : '' }}">
            <i class="bi bi-house-door"></i> Dashboard
        </a>

        <div class="nav-section-label">Dane</div>

        <a href="{{ route('wykladowcy.index') }}"
           class="sidebar-link {{ Request::is('wykladowcy*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i> Wykładowcy
        </a>

        <a href="{{ route('kierunki.index') }}"
           class="sidebar-link {{ Request::is('kierunki*') ? 'active' : '' }}">
            <i class="bi bi-journal-bookmark"></i> Kierunki
        </a>

        <a href="{{ route('grupy.index') }}"
           class="sidebar-link {{ Request::is('grupy*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Grupy
        </a>

        <a href="{{ route('sale.index') }}"
           class="sidebar-link {{ Request::is('sale*') ? 'active' : '' }}">
            <i class="bi bi-door-open"></i> Sale
        </a>

        <a href="{{ route('semestry.index') }}"
           class="sidebar-link {{ Request::is('semestry*') ? 'active' : '' }}">
            <i class="bi bi-calendar2-range"></i> Semestry
        </a>

        <div class="nav-section-label">Plan</div>

        <a href="{{ route('przedmioty.index') }}"
           class="sidebar-link {{ Request::is('przedmioty*') ? 'active' : '' }}">
            <i class="bi bi-grid-3x3-gap"></i> Przedmioty
        </a>

        <a href="{{ route('konflikty.index') }}"
           class="sidebar-link {{ Request::is('konflikty*') ? 'active' : '' }}">
            <i class="bi bi-exclamation-triangle"></i> Konflikty
        </a>

        <a href="{{ route('raporty.obciazenie') }}"
           class="sidebar-link {{ Request::is('raporty*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i> Obciążenie (Pensum)
        </a>

        <a href="{{ route('public.plan') }}"
           class="sidebar-link {{ Request::is('plan*') ? 'active' : '' }}">
            <i class="bi bi-mortarboard"></i> Widok studenta
        </a>
    </nav>
</aside>

{{-- ════════ MAIN ════════ --}}
<div class="main-wrapper">

    {{-- Topbar --}}
    <header class="topbar">
        <div class="topbar-breadcrumb">
            <a href="{{ route('dashboard') }}" style="color:#64748b;text-decoration:none;">System</a>
            <span style="margin:0 .4rem;color:#334155;">›</span>
            <span class="current">@yield('breadcrumb', 'Dashboard')</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            @php
                $topbarAktywnySemestr = \App\Models\Semestr::getAktywny();
            @endphp
            @if($topbarAktywnySemestr)
                <a href="{{ route('semestry.index') }}" class="topbar-badge text-decoration-none" style="background:rgba(99,102,241,.15);border:1px solid #4f46e5;color:#c7d2fe;" title="Aktualnie aktywny semestr">
                    <i class="bi bi-calendar2-check-fill" style="color:#818cf8;"></i>
                    <span>{{ $topbarAktywnySemestr->nazwa }}</span>
                </a>
            @endif
            <div class="topbar-badge">
                <i class="bi bi-circle-fill" style="color:#10b981;font-size:.45rem;"></i>
                Administrator
            </div>
        </div>
    </header>

    {{-- Page content --}}
    <main class="page-content">
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
