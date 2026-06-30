<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Admin') — ShopZone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        :root {
            --green-900: #1e2433;
            --green-700: #10b981;
            --green-500: #10b981;
            --green-400: #34d399;
            --green-100: #d1fae5;
            --green-50:  #ecfdf5;
            --sidebar-w: 260px;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            background: #f1f5f9;
            font-family: 'Inter', system-ui, sans-serif;
            color: #1a1a2e;
            font-size: .92rem;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: #064e3b;
            position: fixed; top: 0; left: 0; z-index: 200;
            display: flex; flex-direction: column;
            box-shadow: 4px 0 30px rgba(0,0,0,.2);
        }
        .sidebar-brand {
            padding: 1.4rem 1.6rem;
            display: flex; align-items: center; gap: .75rem;
            text-decoration: none;
            border-bottom: 1px solid rgba(255,255,255,.06);
        }
        .sidebar-brand .brand-icon {
            width: 38px; height: 38px; border-radius: 10px;
            background: #10b981;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; flex-shrink: 0;
        }
        .sidebar-brand .brand-name {
            font-size: 1.05rem; font-weight: 800;
            color: #fff; letter-spacing: -.4px; line-height: 1.1;
        }
        .sidebar-brand .brand-sub {
            font-size: .65rem; color: rgba(255,255,255,.35);
            font-weight: 500; letter-spacing: .5px;
        }
        .nav-section {
            padding: 1.25rem 1.6rem .35rem;
            font-size: .65rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1.4px;
            color: rgba(255,255,255,.25);
        }
        .sidebar .nav-link {
            display: flex; align-items: center; gap: .7rem;
            padding: .65rem 1.6rem;
            color: rgba(255,255,255,.5);
            font-size: .875rem; font-weight: 500;
            border-left: 3px solid transparent;
            transition: all .18s ease;
            text-decoration: none;
        }
        .sidebar .nav-link i { font-size: 1rem; width: 20px; flex-shrink: 0; }
        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.05);
            border-left-color: #10b981;
        }
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(16,185,129,.3);
            border-left-color: #10b981;
            font-weight: 600;
        }
        .sidebar-footer {
            margin-top: auto;
            padding: 1rem 1.2rem;
            border-top: 1px solid rgba(255,255,255,.06);
        }
        .sidebar-user {
            display: flex; align-items: center; gap: .65rem;
            padding: .5rem .6rem; border-radius: 10px;
            margin-bottom: .6rem;
        }
        .sidebar-avatar {
            width: 34px; height: 34px; border-radius: 9px;
            background: #10b981;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: .82rem; flex-shrink: 0;
        }
        .sidebar-user-name { font-size: .82rem; font-weight: 600; color: #fff; line-height: 1.2; }
        .sidebar-user-role { font-size: .68rem; color: rgba(255,255,255,.35); }
        .btn-logout {
            width: 100%; padding: .55rem 1rem;
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 9px; color: rgba(255,255,255,.5);
            font-size: .82rem; font-weight: 500;
            display: flex; align-items: center; gap: .5rem;
            cursor: pointer; transition: all .18s;
        }
        .btn-logout:hover { background: rgba(239,68,68,.15); border-color: rgba(239,68,68,.3); color: #fca5a5; }

        /* ── MAIN ── */
        .main-wrap { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }

        /* ── TOPBAR ── */
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: .9rem 2rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
            box-shadow: 0 1px 8px rgba(0,0,0,.04);
        }
        .topbar-title { font-size: 1.05rem; font-weight: 700; color: #0f172a; }
        .topbar-breadcrumb { font-size: .78rem; color: #94a3b8; margin-top: .1rem; }
        .topbar-right { display: flex; align-items: center; gap: .75rem; }
        .topbar-icon-btn {
            width: 36px; height: 36px; border-radius: 9px;
            background: #f8fafc; border: 1px solid #e2e8f0;
            display: flex; align-items: center; justify-content: center;
            color: #64748b; font-size: 1rem; cursor: pointer;
            transition: all .18s; text-decoration: none;
        }
        .topbar-icon-btn:hover { background: #d1fae5; color: #10b981; border-color: #6ee7b7; }

        /* ── PAGE BODY ── */
        .page-body { padding: 1.75rem 2rem; flex: 1; }

        /* ── ALERTS ── */
        .alert {
            border: none; border-radius: 12px;
            padding: .85rem 1.1rem; font-size: .88rem;
            display: flex; align-items: center; gap: .6rem;
        }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-danger  { background: #fee2e2; color: #7f1d1d; }

        /* ── CARDS ── */
        .card {
            border: none; border-radius: 14px;
            box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.04);
            background: #fff;
        }
        .card-header {
            background: #fff; border-bottom: 1px solid #f1f5f9;
            padding: 1.1rem 1.4rem; border-radius: 14px 14px 0 0;
            font-weight: 700; font-size: .93rem; color: #0f172a;
        }
        .card-footer {
            background: #fff; border-top: 1px solid #f1f5f9;
            padding: .9rem 1.4rem; border-radius: 0 0 14px 14px;
        }

        /* ── TABLE ── */
        .table { margin: 0; }
        .table > :not(caption) > * > * { padding: .95rem 1.2rem; vertical-align: middle; }
        .table thead th {
            background: #f8fafc; color: #64748b;
            font-size: .75rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .6px;
            border-bottom: 1px solid #e2e8f0;
        }
        .table tbody tr { transition: background .12s; }
        .table tbody tr:hover { background: #fafafa; }
        .table tbody td { border-bottom: 1px solid #f1f5f9; color: #334155; font-size: .875rem; }

        /* ── STAT CARDS ── */
        .stat-card {
            border-radius: 14px; padding: 1.35rem 1.5rem;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.04);
            display: flex; align-items: center; gap: 1.1rem;
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 28px rgba(0,0,0,.09); }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; flex-shrink: 0;
        }
        .stat-value { font-size: 1.6rem; font-weight: 800; color: #0f172a; line-height: 1.1; }
        .stat-label { font-size: .78rem; color: #94a3b8; font-weight: 500; margin-top: .15rem; }

        /* ── BADGES ── */
        .status-badge {
            display: inline-flex; align-items: center; gap: .35rem;
            padding: .3rem .75rem; border-radius: 20px;
            font-size: .75rem; font-weight: 600; white-space: nowrap;
        }
        .status-badge::before { content:''; width:6px; height:6px; border-radius:50%; }
        .badge-active     { background:#d1fae5; color:#065f46; } .badge-active::before     { background:#10b981; }
        .badge-inactive   { background:#f1f5f9; color:#475569; } .badge-inactive::before   { background:#94a3b8; }
        .badge-pending    { background:#fef9c3; color:#854d0e; } .badge-pending::before    { background:#eab308; }
        .badge-processing { background:#dbeafe; color:#1e40af; } .badge-processing::before { background:#3b82f6; }
        .badge-completed  { background:#d1fae5; color:#065f46; } .badge-completed::before  { background:#10b981; }
        .badge-cancelled  { background:#fee2e2; color:#991b1b; } .badge-cancelled::before  { background:#ef4444; }

        /* ── BUTTONS ── */
        .btn { border-radius: 9px; font-weight: 600; font-size: .85rem; padding: .55rem 1.1rem; transition: all .18s; border: none; }
        .btn-primary   { background: #10b981; color: #fff; }
        .btn-primary:hover { background: #059669; color: #fff; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(16,185,129,.3); }
        .btn-success   { background: #10b981; color: #fff; }
        .btn-success:hover { background: #059669; color: #fff; }
        .btn-outline-primary { background: transparent; border: 1.5px solid #6ee7b7; color: #10b981; }
        .btn-outline-primary:hover { background: #d1fae5; border-color: #10b981; color: #059669; }
        .btn-outline-danger  { background: transparent; border: 1.5px solid #fca5a5; color: #dc2626; }
        .btn-outline-danger:hover { background: #fee2e2; border-color: #dc2626; color: #991b1b; }
        .btn-outline-secondary { background: transparent; border: 1.5px solid #e2e8f0; color: #64748b; }
        .btn-outline-secondary:hover { background: #f8fafc; border-color: #cbd5e1; color: #475569; }
        .btn-danger  { background: #dc2626; color: #fff; }
        .btn-danger:hover { background: #b91c1c; color: #fff; }
        .btn-sm { padding: .38rem .85rem; font-size: .8rem; border-radius: 7px; }
        .btn-icon { width: 34px; height: 34px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; }

        /* ── FORM ── */
        .form-control, .form-select {
            border-radius: 9px; border: 1.5px solid #e2e8f0;
            padding: .62rem 1rem; font-size: .875rem;
            transition: border-color .18s, box-shadow .18s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16,185,129,.1);
            outline: none;
        }
        .form-label { font-weight: 600; font-size: .83rem; color: #374151; margin-bottom: .4rem; }

        /* ── SEARCH BAR ── */
        .search-row {
            display: flex; align-items: center; gap: .6rem;
            padding: 1rem 1.4rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .search-input-wrap { position: relative; }
        .search-input-wrap i { position: absolute; left: .85rem; top: 50%; transform: translateY(-50%); color: #94a3b8; }
        .search-input-wrap input { padding-left: 2.3rem; }

        /* ── AVATAR ── */
        .avatar {
            width: 34px; height: 34px; border-radius: 9px;
            background: #10b981; color: #fff;
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .82rem; flex-shrink: 0;
        }
        .avatar-img {
            width: 44px; height: 44px; border-radius: 9px;
            object-fit: cover; border: 2px solid #e2e8f0;
        }

        /* ── MISC ── */
        .page-heading { font-size: 1.15rem; font-weight: 800; color: #0f172a; }
        .text-muted { color: #94a3b8 !important; }
        .count-badge {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 22px; height: 22px; padding: 0 6px;
            background: #d1fae5; color: #059669;
            border-radius: 6px; font-size: .72rem; font-weight: 700;
        }
        .stock-ok   { color: #10b981; font-weight: 700; }
        .stock-low  { color: #f59e0b; font-weight: 700; }
        .stock-zero { color: #ef4444; font-weight: 700; }
        .divider { border-top: 1px solid #f1f5f9; }
    </style>
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <div class="brand-icon">🛒</div>
        <div>
            <div class="brand-name">ShopZone</div>
            <div class="brand-sub">Admin Panel</div>
        </div>
    </a>

    @include('admin.partials.sidebar')

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
            <div>
                <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-user-role">Administrator</div>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-right"></i> Sign Out
            </button>
        </form>
    </div>
</aside>

{{-- MAIN --}}
<div class="main-wrap">
    {{-- TOPBAR --}}
    <header class="topbar">
        <div>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            <div class="topbar-breadcrumb">@yield('breadcrumb', '')</div>
        </div>
        <div class="topbar-right">
            <a href="{{ url('/') }}" target="_blank" class="topbar-icon-btn" title="View Store">
                <i class="bi bi-box-arrow-up-right"></i>
            </a>
        </div>
    </header>

    <div class="page-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-3">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
