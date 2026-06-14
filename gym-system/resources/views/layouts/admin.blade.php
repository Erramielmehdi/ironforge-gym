<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | IronForge Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --red:       #9ca3af;
            --red-dark:  #6b7280;
            --gold:      #ffd60a;
            --dark:      #07070a;
            --dark2:     #0d0d10;
            --dark3:     #131317;
            --dark4:     #19191e;
            --dark5:     #202026;
            --border:    rgba(255,255,255,.06);
            --sidebar-w: 260px;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html, body { height: 100%; margin: 0; padding: 0; }
        body { background: var(--dark3); color: #c8c8d4; font-family: 'Inter', sans-serif; font-size: .9rem; display: flex; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: linear-gradient(180deg, #0b0b0f 0%, #0d0d12 100%);
            border-right: 1px solid rgba(255,255,255,.04);
            display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0;
            z-index: 200; transition: transform .35s cubic-bezier(.4,0,.2,1);
        }
        .sidebar-brand {
            padding: 26px 22px 22px;
            border-bottom: 1px solid rgba(255,255,255,.04);
            font-family: 'Bebas Neue', cursive;
            font-size: 1.7rem; letter-spacing: 4px;
            color: var(--red); text-decoration: none;
            display: block;
        }
        .sidebar-brand span { color: #fff; }
        .sidebar-label {
            font-family: 'Inter', sans-serif;
            font-size: .58rem; font-weight: 700;
            letter-spacing: 3px; color: #bbb;
            text-transform: uppercase;
            padding: 22px 20px 8px;
        }
        .sidebar-nav { flex: 1; overflow-y: auto; padding: 6px 10px; }
        .nav-item-admin { margin-bottom: 1px; }
        .nav-link-admin {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 14px; border-radius: 7px;
            color: #c0c4cc; text-decoration: none;
            font-size: .84rem; font-weight: 500;
            transition: all .22s; border: 1px solid transparent;
            font-family: 'Inter', sans-serif;
        }
        .nav-link-admin i { font-size: .95rem; width: 18px; text-align: center; flex-shrink: 0; }
        .nav-link-admin:hover { background: rgba(255,255,255,.06); color: #fff; border-color: rgba(255,255,255,.06); }
        .nav-link-admin.active {
            background: rgba(156,163,175,.08);
            color: var(--red);
            border-color: rgba(156,163,175,.12);
        }
        .nav-link-admin.active i { color: var(--red); }
        .sidebar-badge {
            margin-left: auto; background: var(--red);
            color: #fff; font-size: .6rem;
            padding: 2px 8px; border-radius: 20px; font-weight: 700;
        }
        .sidebar-user {
            padding: 18px 20px;
            border-top: 1px solid rgba(255,255,255,.04);
            display: flex; align-items: center; gap: 12px;
        }
        .user-avatar {
            width: 34px; height: 34px;
            background: rgba(156,163,175,.15);
            border: 1px solid rgba(156,163,175,.2);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Bebas Neue', cursive;
            font-size: 1rem; color: var(--red); flex-shrink: 0;
        }

        /* MAIN */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: rgba(13,13,16,.96);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255,255,255,.04);
            padding: 16px 28px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .topbar::after {
            content: ''; position: absolute;
            bottom: 0; left: 0; right: 0; height: 1px;
            background: linear-gradient(90deg, transparent, rgba(156,163,175,.12), transparent);
        }
        .topbar-title { font-family: 'Bebas Neue', cursive; font-size: 1.5rem; letter-spacing: 3px; color: #ddd; }
        .topbar-actions { display: flex; align-items: center; gap: 12px; }
        .topbar-icon {
            width: 36px; height: 36px;
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #ccc; cursor: pointer; transition: all .25s; text-decoration: none;
        }
        .topbar-icon:hover { border-color: rgba(156,163,175,.3); color: var(--red); background: rgba(156,163,175,.04); }

        /* PAGE CONTENT */
        .page-content { padding: 28px; flex: 1; }

        /* ── CARDS ── */
        .card-dark {
            background: var(--dark4);
            border: 1px solid rgba(255,255,255,.05);
            border-radius: 12px; overflow: hidden;
            transition: border-color .25s;
        }
        .card-dark:hover { border-color: rgba(255,255,255,.08); }
        .card-dark .card-header {
            background: rgba(0,0,0,.2);
            border-bottom: 1px solid rgba(255,255,255,.04);
            padding: 16px 22px;
            font-family: 'Bebas Neue', cursive;
            font-size: 1.05rem; letter-spacing: 2px; color: #ccc;
        }
        .card-dark .card-body { padding: 22px; }

        /* ── STAT CARDS ── */
        .stat-card {
            background: var(--dark4);
            border: 1px solid rgba(255,255,255,.05);
            border-radius: 12px; padding: 24px;
            position: relative; overflow: hidden;
            transition: transform .25s, border-color .25s, box-shadow .25s;
        }
        .stat-card:hover { transform: translateY(-3px); border-color: rgba(255,255,255,.1); box-shadow: 0 12px 40px rgba(0,0,0,.3); }
        .stat-card::before {
            content: ''; position: absolute;
            top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, transparent, var(--red), transparent);
            opacity: .6;
        }
        .stat-card.gold::before { background: linear-gradient(90deg, transparent, var(--gold), transparent); }
        .stat-card.green::before { background: linear-gradient(90deg, transparent, #4caf50, transparent); }
        .stat-card.blue::before { background: linear-gradient(90deg, transparent, #60a5fa, transparent); }
        .stat-icon {
            width: 46px; height: 46px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; margin-bottom: 18px;
            border: 1px solid rgba(255,255,255,.06);
        }
        .stat-icon.red   { background: rgba(156,163,175,.08); color: var(--red); }
        .stat-icon.gold  { background: rgba(255,214,10,.08);  color: var(--gold); }
        .stat-icon.green { background: rgba(76,175,80,.08);   color: #4caf50; }
        .stat-icon.blue  { background: rgba(96,165,250,.08);  color: #60a5fa; }
        .stat-value { font-family: 'Bebas Neue', cursive; font-size: 2.5rem; color: #e0e0e8; line-height: 1; }
        .stat-label { font-family: 'Inter', sans-serif; font-size: .7rem; color: #bbb; text-transform: uppercase; letter-spacing: 2px; margin-top: 5px; }

        /* ── TABLE ── */
        .table-dark-custom {
            color: #ccc;
            --bs-table-bg: transparent;
            --bs-table-color: #ccc;
            --bs-table-border-color: rgba(255,255,255,.04);
        }
        .table-dark-custom thead th {
            background: rgba(0,0,0,.25);
            color: #555;
            font-family: 'Inter', sans-serif;
            font-size: .62rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 2.5px;
            border-color: rgba(255,255,255,.04); padding: 14px 18px;
        }
        .table-dark-custom tbody td { border-color: rgba(255,255,255,.03); padding: 14px 18px; vertical-align: middle; }
        .table-dark-custom tbody tr { transition: background .15s; }
        .table-dark-custom tbody tr:hover { background: rgba(255,255,255,.02); }

        /* FORMS */
        .form-control-dark, .form-select-dark {
            background: var(--dark3);
            border: 1px solid var(--border);
            color: #e0e0e0;
            border-radius: 6px;
            padding: 10px 14px;
            transition: border-color .2s;
        }
        .form-control-dark:focus, .form-select-dark:focus {
            background: var(--dark3);
            border-color: var(--red);
            color: #e0e0e0;
            box-shadow: 0 0 0 3px rgba(156,163,175,.1);
        }
        .form-label { font-size: .8rem; font-weight: 600; color: #ccc; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; }
        .form-control-dark::placeholder { color: #ccc; }

        /* BUTTONS */
        .btn-red { background: var(--red); color: #fff; border: none; font-weight: 600; border-radius: 6px; transition: background .2s, transform .1s; }
        .btn-red:hover { background: var(--red-dark); color: #fff; transform: translateY(-1px); }
        .btn-outline-red { border: 1px solid var(--red); color: var(--red); background: transparent; font-weight: 600; border-radius: 6px; transition: all .2s; }
        .btn-outline-red:hover { background: var(--red); color: #fff; }

        /* BADGES */
        .badge-active  { background: rgba(76,175,80,.15);  color: #66bb6a; border: 1px solid rgba(76,175,80,.3);  border-radius: 20px; padding: 4px 12px; font-size: .75rem; font-weight: 600; }
        .badge-expired { background: rgba(156,163,175,.12);  color: var(--red); border: 1px solid rgba(156,163,175,.25); border-radius: 20px; padding: 4px 12px; font-size: .75rem; font-weight: 600; }
        .badge-pending { background: rgba(255,193,7,.1);   color: #ffc107; border: 1px solid rgba(255,193,7,.3);  border-radius: 20px; padding: 4px 12px; font-size: .75rem; font-weight: 600; }

        /* ALERTS */
        .alert { border-radius: 6px; border: none; }
        .alert-success { background: rgba(76,175,80,.12); color: #66bb6a; border-left: 3px solid #66bb6a; }
        .alert-danger  { background: rgba(156,163,175,.12); color: var(--red); border-left: 3px solid var(--red); }

        /* SEARCH */
        .search-box { position: relative; }
        .search-box .bi-search { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #ccc; }
        .search-box input { padding-left: 36px; }

        /* PAGINATION */
        .pagination .page-link { background: var(--dark4); border-color: var(--border); color: #ccc; }
        .pagination .page-link:hover { background: var(--dark5); color: #fff; }
        .pagination .page-item.active .page-link { background: var(--red); border-color: var(--red); color: #fff; }

        /* MOBILE TOGGLE */
        .sidebar-toggle { display: none; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .sidebar-toggle { display: flex; }
            .page-content { padding: 16px; }
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 4px; height: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #1e1e28; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--red); }

        /* ── REVEAL ── */
        .reveal { opacity: 0; transform: translateY(20px); transition: opacity .6s ease, transform .6s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }
    </style>
    @stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand d-block text-decoration-none">
        IRON<span>FORGE</span>
        <div style="font-size:.6rem; color: #ccc; font-family:Inter; letter-spacing:2px; font-weight:600; margin-top:-4px;">ADMIN PANEL</div>
    </a>

    <nav class="sidebar-nav">
        <div class="sidebar-label">Main</div>
        <div class="nav-item-admin">
            <a href="{{ route('admin.dashboard') }}" class="nav-link-admin {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </div>
        <div class="nav-item-admin">
            <a href="{{ route('admin.members.index') }}" class="nav-link-admin {{ request()->routeIs('admin.members*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Members
            </a>
        </div>

        <div class="sidebar-label">Business</div>
        <div class="nav-item-admin">
            <a href="{{ route('admin.plans.index') }}" class="nav-link-admin {{ request()->routeIs('admin.plans*') ? 'active' : '' }}">
                <i class="bi bi-tag"></i> Membership Plans
            </a>
        </div>
        <div class="nav-item-admin">
            <a href="{{ route('admin.payments.index') }}" class="nav-link-admin {{ request()->routeIs('admin.payments*') ? 'active' : '' }}">
                <i class="bi bi-credit-card"></i> Payments
            </a>
        </div>

        <div class="sidebar-label">Communication</div>
        <div class="nav-item-admin">
            @php $unread = \App\Models\ContactMessage::where('is_read', false)->count(); @endphp
            <a href="{{ route('admin.contact.index') }}" class="nav-link-admin {{ request()->routeIs('admin.contact*') ? 'active' : '' }}">
                <i class="bi bi-envelope"></i> Messages
                @if($unread > 0)
                    <span class="sidebar-badge">{{ $unread }}</span>
                @endif
            </a>
        </div>

    </nav>

    <div class="sidebar-user">
        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
        <div style="flex:1; min-width:0;">
            <div style="font-weight:600; font-size:.88rem; color:#e0e0e8; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ auth()->user()->name ?? 'Admin' }}</div>
            <div style="font-size:.72rem; color:#ddd; letter-spacing:.5px;">Administrator</div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" title="Logout"
                style="display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; background:rgba(239,68,68,.08); border:1px solid rgba(239,68,68,.2); border-radius:6px; color:#ef4444; cursor:pointer; transition:all .2s; flex-shrink:0;"
                onmouseover="this.style.background='rgba(239,68,68,.18)'" onmouseout="this.style.background='rgba(239,68,68,.08)'">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>
    </div>
</aside>

<!-- MAIN -->
<div class="main-wrapper">
    <!-- TOPBAR -->
    <header class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="topbar-icon sidebar-toggle border-0 bg-transparent" onclick="toggleSidebar()">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="topbar-title">@yield('title', 'Dashboard')</span>
        </div>
        <div class="topbar-actions">
            <a href="{{ route('admin.members.create') }}" class="topbar-icon" title="Add Member">
                <i class="bi bi-person-plus"></i>
            </a>
            <a href="{{ route('admin.payments.create') }}" class="topbar-icon" title="Record Payment">
                <i class="bi bi-cash-coin"></i>
            </a>
            <div style="width:1px; height:24px; background:var(--border);"></div>
            <div style="font-size:.78rem; color: #ccc;">
                {{ now()->format('D, M d') }}
            </div>
        </div>
    </header>

    <!-- FLASH MESSAGES -->
    <div class="px-4 pt-3">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
            <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1 ps-3">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
        @endif
    </div>

    <!-- PAGE CONTENT -->
    <main class="page-content">
        @yield('content')
    </main>
</div>

<!-- SIDEBAR OVERLAY (mobile) -->
<div id="overlay" onclick="toggleSidebar()" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.6); z-index:199;"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    const s = document.getElementById('sidebar');
    const o = document.getElementById('overlay');
    s.classList.toggle('open');
    o.style.display = s.classList.contains('open') ? 'block' : 'none';
}
const ro = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); ro.unobserve(e.target); } });
}, { threshold: 0.08 });
document.querySelectorAll('.reveal').forEach(el => ro.observe(el));
</script>
@stack('scripts')
</body>
</html>


