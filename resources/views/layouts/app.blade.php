<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Complaint Management System')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --primary:      #1a56db;
            --primary-dark: #1341b0;
            --primary-soft: #eff4ff;
            --accent:       #f59e0b;
            --danger:       #ef4444;
            --success:      #22c55e;
            --warning:      #f59e0b;
            --info:         #06b6d4;
            --sidebar-w:    260px;
            --sidebar-bg:   #0f172a;
            --sidebar-text: #94a3b8;
            --sidebar-active: #1a56db;
            --topbar-h:     64px;
            --radius:       12px;
            --shadow:       0 1px 4px rgba(0,0,0,.08), 0 4px 16px rgba(0,0,0,.06);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            margin: 0;
        }

        /* ── Sidebar ─────────────────────────────────── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 22px 24px 18px;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }

        .sidebar-brand h2 {
            font-family: 'Syne', sans-serif;
            font-size: 1.1rem;
            font-weight: 800;
            color: #fff;
            margin: 0;
            line-height: 1.3;
        }

        .sidebar-brand span {
            display: inline-block;
            background: var(--primary);
            color: #fff;
            font-size: .65rem;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 20px;
            margin-top: 4px;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .sidebar-nav { flex: 1; padding: 12px 0; }

        .nav-section-label {
            font-size: .65rem;
            font-weight: 600;
            color: #475569;
            letter-spacing: .08em;
            text-transform: uppercase;
            padding: 16px 24px 6px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 24px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: .875rem;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: all .15s;
        }

        .sidebar-link:hover {
            background: rgba(255,255,255,.05);
            color: #fff;
        }

        .sidebar-link.active {
            background: rgba(26,86,219,.15);
            border-left-color: var(--primary);
            color: #fff;
        }

        .sidebar-link i { font-size: 1.1rem; width: 20px; flex-shrink: 0; }

        .sidebar-footer {
            padding: 16px 24px;
            border-top: 1px solid rgba(255,255,255,.07);
            font-size: .8rem;
            color: #475569;
        }

        /* ── Topbar ──────────────────────────────────── */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: var(--topbar-h);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            padding: 0 28px;
            gap: 16px;
            z-index: 900;
            box-shadow: 0 1px 0 #f1f5f9;
        }

        .topbar-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
            flex: 1;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: .875rem;
            color: #475569;
        }

        .avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--primary);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: .85rem;
            flex-shrink: 0;
        }

        /* ── Main content ────────────────────────────── */
        .main-content {
            margin-left: var(--sidebar-w);
            padding-top: var(--topbar-h);
            min-height: 100vh;
        }

        .page-body {
            padding: 28px;
        }

        /* ── Cards ───────────────────────────────────── */
        .card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid #f1f5f9;
            padding: 18px 22px;
            font-weight: 600;
            font-size: .95rem;
            color: #0f172a;
        }

        /* ── Stat Cards ──────────────────────────────── */
        .stat-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: var(--radius);
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 18px;
            box-shadow: var(--shadow);
            transition: transform .15s;
        }

        .stat-card:hover { transform: translateY(-2px); }

        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .stat-val {
            font-family: 'Syne', sans-serif;
            font-size: 1.8rem;
            font-weight: 800;
            line-height: 1;
            color: #0f172a;
        }

        .stat-label {
            font-size: .78rem;
            color: #64748b;
            font-weight: 500;
            margin-top: 3px;
        }

        /* ── Badges ──────────────────────────────────── */
        .badge-status {
            font-size: .72rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
            text-transform: capitalize;
            letter-spacing: .02em;
        }

        .badge-pending     { background:#fef3c7; color:#92400e; }
        .badge-open        { background:#dbeafe; color:#1e40af; }
        .badge-in_progress { background:#ede9fe; color:#5b21b6; }
        .badge-resolved    { background:#dcfce7; color:#166534; }
        .badge-closed      { background:#f1f5f9; color:#475569; }
        .badge-rejected    { background:#fee2e2; color:#991b1b; }

        .badge-priority {
            font-size: .68rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .badge-low      { background:#dcfce7; color:#166534; }
        .badge-medium   { background:#dbeafe; color:#1e40af; }
        .badge-high     { background:#fef3c7; color:#92400e; }
        .badge-critical { background:#fee2e2; color:#991b1b; }

        /* ── Table ───────────────────────────────────── */
        .table { font-size: .875rem; }
        .table th {
            font-size: .72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #94a3b8;
            border-top: none;
            padding: 12px 16px;
        }
        .table td { padding: 14px 16px; vertical-align: middle; color: #334155; }
        .table-hover tbody tr:hover { background: #f8fafc; }

        /* ── Buttons ─────────────────────────────────── */
        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            font-weight: 600;
        }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }

        /* ── Form ────────────────────────────────────── */
        .form-control, .form-select {
            border-color: #e2e8f0;
            font-size: .875rem;
            border-radius: 8px;
            padding: 10px 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26,86,219,.1);
        }
        .form-label { font-size: .83rem; font-weight: 600; color: #475569; margin-bottom: 6px; }

        /* ── Alerts ──────────────────────────────────── */
        .alert { border-radius: 10px; font-size: .875rem; border: none; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-danger  { background: #fee2e2; color: #991b1b; }
        .alert-info    { background: #dbeafe; color: #1e40af; }

        /* ── Activity Timeline ───────────────────────── */
        .timeline { position: relative; padding-left: 32px; }
        .timeline::before {
            content: '';
            position: absolute;
            left: 10px; top: 0; bottom: 0;
            width: 2px;
            background: #e2e8f0;
        }
        .timeline-item { position: relative; margin-bottom: 20px; }
        .timeline-dot {
            position: absolute;
            left: -26px; top: 4px;
            width: 12px; height: 12px;
            border-radius: 50%;
            background: var(--primary);
            border: 2px solid #fff;
            box-shadow: 0 0 0 2px var(--primary);
        }
        .timeline-meta { font-size: .75rem; color: #94a3b8; margin-bottom: 4px; }
        .timeline-body {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: .875rem;
        }

        /* ── Responsive ──────────────────────────────── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform .25s; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .topbar { left: 0; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- Sidebar --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <h2><i class="bi bi-shield-check me-2"></i>CMS</h2>
        <span>
            @if(Auth::guard('manager')->check())
                {{ ucfirst(str_replace('_', ' ', Auth::guard('manager')->user()->role)) }}
            @else
                User Portal
            @endif
        </span>
    </div>

    <nav class="sidebar-nav">
        @if(Auth::guard('manager')->check())
            {{-- Manager Nav --}}
            <div class="nav-section-label">Main</div>
            <a href="{{ route('manager.dashboard') }}" class="sidebar-link {{ request()->routeIs('manager.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            <a href="{{ route('manager.complaints.index') }}" class="sidebar-link {{ request()->routeIs('manager.complaints.*') ? 'active' : '' }}">
                <i class="bi bi-chat-square-text-fill"></i> Complaints
            </a>
            <div class="nav-section-label">Analytics</div>
            <a href="{{ route('manager.reports') }}" class="sidebar-link {{ request()->routeIs('manager.reports') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line-fill"></i> Reports & Analytics
            </a>
        @elseif(Auth::guard('web')->check())
            {{-- User Nav --}}
            <div class="nav-section-label">Main</div>
            <a href="{{ route('user.dashboard') }}" class="sidebar-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            <a href="{{ route('user.complaints.index') }}" class="sidebar-link {{ request()->routeIs('user.complaints.index') ? 'active' : '' }}">
                <i class="bi bi-list-ul"></i> My Complaints
            </a>
            <a href="{{ route('user.complaints.create') }}" class="sidebar-link {{ request()->routeIs('user.complaints.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle-fill"></i> New Complaint
            </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        @if(Auth::guard('manager')->check())
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="avatar" style="width:30px;height:30px;font-size:.75rem;">
                    {{ strtoupper(substr(Auth::guard('manager')->user()->name, 0, 1)) }}
                </div>
                <div>
                    <div style="color:#cbd5e1;font-size:.8rem;font-weight:600;">{{ Auth::guard('manager')->user()->name }}</div>
                    <div style="font-size:.7rem;">{{ Auth::guard('manager')->user()->email }}</div>
                </div>
            </div>
            <form action="{{ route('manager.logout') }}" method="POST">
                @csrf
                <button class="btn btn-sm w-100" style="background:rgba(255,255,255,.08);color:#94a3b8;border:none;font-size:.78rem;">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        @elseif(Auth::guard('web')->check())
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="avatar" style="width:30px;height:30px;font-size:.75rem;">
                    {{ strtoupper(substr(Auth::guard('web')->user()->name, 0, 1)) }}
                </div>
                <div>
                    <div style="color:#cbd5e1;font-size:.8rem;font-weight:600;">{{ Auth::guard('web')->user()->name }}</div>
                    <div style="font-size:.7rem;">{{ Auth::guard('web')->user()->email }}</div>
                </div>
            </div>
            <form action="{{ route('user.logout') }}" method="POST">
                @csrf
                <button class="btn btn-sm w-100" style="background:rgba(255,255,255,.08);color:#94a3b8;border:none;font-size:.78rem;">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        @endif
    </div>
</aside>

{{-- Topbar --}}
<header class="topbar">
    <button class="btn btn-sm d-md-none me-2" id="sidebarToggle" style="border:none;background:none;font-size:1.3rem;">
        <i class="bi bi-list"></i>
    </button>
    <span class="topbar-title">@yield('page-title', 'Dashboard')</span>

    <div class="topbar-user">
        @if(Auth::guard('manager')->check())
            <i class="bi bi-bell" style="font-size:1.1rem;color:#94a3b8;"></i>
            <div class="avatar">{{ strtoupper(substr(Auth::guard('manager')->user()->name, 0, 1)) }}</div>
            <span class="d-none d-md-inline">{{ Auth::guard('manager')->user()->name }}</span>
        @elseif(Auth::guard('web')->check())
            <i class="bi bi-bell" style="font-size:1.1rem;color:#94a3b8;"></i>
            <div class="avatar">{{ strtoupper(substr(Auth::guard('web')->user()->name, 0, 1)) }}</div>
            <span class="d-none d-md-inline">{{ Auth::guard('web')->user()->name }}</span>
        @endif
    </div>
</header>

{{-- Main Content --}}
<main class="main-content">
    <div class="page-body">

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
                <i class="bi bi-exclamation-triangle-fill"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Mobile sidebar toggle
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('open');
    });
</script>

@stack('scripts')
</body>
</html>
