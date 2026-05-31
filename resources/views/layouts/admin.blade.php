<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SiProperti Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --primary:       #0f172a;
            --primary-rgb:   15, 23, 42;
            --secondary:     #c5a059;
            --secondary-rgb: 197, 160, 89;
            --success:       #10b981;
            --warning:       #f59e0b;
            --danger:        #f43f5e;
            --bg:            #f8fafc;
            --surface:       #ffffff;
            --border:        #e2e8f0;
            --text:          #0f172a;
            --muted:         #64748b;
            --sidebar-w:     260px;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--text); margin: 0; min-height: 100vh; }

        /* ─ SIDEBAR ─ */
        .sidebar {
            width: var(--sidebar-w); height: 100vh; position: fixed; left: 0; top: 0;
            background: var(--primary); display: flex; flex-direction: column; z-index: 1000; overflow-y: auto;
        }
        .sidebar-brand {
            display: flex; align-items: center; gap: 12px;
            padding: 26px 22px 22px; border-bottom: 1px solid rgba(255,255,255,.07);
        }
        .brand-icon {
            width: 40px; height: 40px; background: var(--secondary); border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; font-weight: 800; color: var(--primary); flex-shrink: 0;
        }
        .brand-name { font-size: 17px; font-weight: 800; color: #fff; margin: 0; letter-spacing: -.3px; }
        .brand-sub  { font-size: 10px; font-weight: 700; color: var(--secondary); letter-spacing: 1.5px; text-transform: uppercase; margin: 2px 0 0; }
        .sidebar-nav { flex: 1; padding: 16px 12px; }
        .nav-label {
            font-size: 10px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;
            color: rgba(255,255,255,.28); padding: 0 10px 6px; margin-top: 14px; display: block;
        }
        .s-link {
            display: flex; align-items: center; gap: 11px; padding: 10px 13px; border-radius: 10px;
            color: rgba(255,255,255,.58); text-decoration: none; font-size: 13.5px; font-weight: 600;
            transition: all .18s; margin-bottom: 2px; position: relative; border: none; background: none; width: 100%; cursor: pointer;
        }
        .s-link i { font-size: 16px; width: 18px; text-align: center; flex-shrink: 0; }
        .s-link:hover { background: rgba(255,255,255,.06); color: rgba(255,255,255,.9); }
        .s-link.active { background: var(--secondary); color: var(--primary); font-weight: 700; }
        .s-link .badge-n {
            margin-left: auto; background: rgba(255,255,255,.15); color: #fff;
            font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 20px;
        }
        .s-link.active .badge-n { background: rgba(15,23,42,.2); color: var(--primary); }
        .sidebar-footer { padding: 14px 12px 22px; border-top: 1px solid rgba(255,255,255,.07); }
        .s-user { display: flex; align-items: center; gap: 11px; padding: 10px 12px; border-radius: 10px; margin-bottom: 6px; }
        .s-avatar {
            width: 36px; height: 36px; background: var(--secondary); border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 14px; color: var(--primary); flex-shrink: 0;
        }
        .s-uname { font-size: 13px; font-weight: 700; color: #fff; line-height: 1; margin: 0; }
        .s-urole { font-size: 11px; color: var(--secondary); font-weight: 600; margin: 2px 0 0; }

        /* ─ TOPBAR ─ */
        .topbar {
            position: fixed; top: 0; left: var(--sidebar-w); right: 0; height: 64px;
            background: var(--surface); border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 30px; z-index: 900;
        }
        .page-ttl  { font-size: 17px; font-weight: 800; color: var(--text); margin: 0; }
        .page-sub  { font-size: 12px; color: var(--muted); margin: 0; }
        .topbar-date { font-size: 13px; font-weight: 600; color: var(--muted); }

        /* ─ MAIN ─ */
        .main-wrap { margin-left: var(--sidebar-w); margin-top: 64px; padding: 28px 30px; min-height: calc(100vh - 64px); }

        /* ─ CARDS ─ */
        .card { border: 1px solid var(--border); border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,.04); }
        .ch { display: flex; align-items: center; justify-content: space-between; padding: 18px 22px 0; margin-bottom: 14px; }
        .ch-title { font-size: 15px; font-weight: 800; color: var(--text); margin: 0; }

        /* ─ STAT CARDS ─ */
        .stat-card {
            padding: 22px; border-radius: 16px; border: 1px solid var(--border);
            background: var(--surface); transition: transform .2s, box-shadow .2s;
            display: flex; align-items: center; gap: 16px;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,.08); }
        .si {
            width: 50px; height: 50px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center; font-size: 21px; flex-shrink: 0;
        }
        .si.p  { background: rgba(15,23,42,.08);   color: var(--primary); }
        .si.g  { background: rgba(197,160,89,.15); color: var(--secondary); }
        .si.s  { background: rgba(16,185,129,.1);  color: var(--success); }
        .si.w  { background: rgba(245,158,11,.12); color: var(--warning); }
        .si.d  { background: rgba(244,63,94,.1);   color: var(--danger); }
        .si.sl { background: rgba(100,116,139,.1); color: var(--muted); }
        .slabel { font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; margin: 0 0 3px; }
        .sval   { font-size: 26px; font-weight: 800; color: var(--text); margin: 0; line-height: 1; }
        .ssub   { font-size: 11px; color: var(--muted); font-weight: 500; margin: 4px 0 0; }

        /* ─ TABLE ─ */
        .t-wrap { overflow-x: auto; }
        table.t { width: 100%; border-collapse: collapse; }
        table.t thead th {
            font-size: 11px; font-weight: 700; letter-spacing: .8px; text-transform: uppercase;
            color: var(--muted); border-bottom: 1px solid var(--border); padding: 11px 16px; background: #fafbfc; white-space: nowrap;
        }
        table.t tbody td { padding: 13px 16px; border-bottom: 1px solid #f1f5f9; font-size: 13.5px; font-weight: 500; color: var(--text); vertical-align: middle; }
        table.t tbody tr:last-child td { border-bottom: none; }
        table.t tbody tr:hover td { background: #fafbfc; }

        /* ─ BADGES ─ */
        .bs {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; letter-spacing: .3px; white-space: nowrap;
        }
        .bs::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; opacity: .7; }
        .bs-pending    { background: rgba(245,158,11,.12); color: #b45309; }
        .bs-approved   { background: rgba(16,185,129,.12); color: #065f46; }
        .bs-rejected   { background: rgba(244,63,94,.1);  color: #9f1239; }
        .bs-paid       { background: rgba(16,185,129,.12); color: #065f46; }
        .bs-unpaid     { background: rgba(244,63,94,.1);  color: #9f1239; }
        .bs-resolved   { background: rgba(16,185,129,.12); color: #065f46; }
        .bs-in_progress{ background: rgba(99,102,241,.1); color: #4338ca; }
        .bs-scheduled  { background: rgba(99,102,241,.1); color: #4338ca; }
        .bs-available  { background: rgba(16,185,129,.12); color: #065f46; }
        .bs-occupied   { background: rgba(15,23,42,.08);  color: var(--primary); }
        .bs-completed  { background: rgba(16,185,129,.12); color: #065f46; }
        .bs-active     { background: rgba(16,185,129,.12); color: #065f46; }
        .bs-booking    { background: rgba(197,160,89,.15); color: #92400e; }
        .bs-payment    { background: rgba(16,185,129,.12); color: #065f46; }
        .bs-complaint  { background: rgba(244,63,94,.1);  color: #9f1239; }
        .bs-maintenance{ background: rgba(100,116,139,.1); color: #334155; }
        .bs-approval   { background: rgba(99,102,241,.1); color: #4338ca; }
        .bs-admin      { background: rgba(197,160,89,.15); color: #92400e; }
        .bs-tenant     { background: rgba(15,23,42,.08); color: var(--primary); }

        /* ─ BUTTONS ─ */
        .btn-p {
            background: var(--primary); color: #fff; border: none; border-radius: 10px;
            font-size: 13px; font-weight: 700; padding: 9px 18px; cursor: pointer; transition: all .18s;
            display: inline-flex; align-items: center; gap: 6px; text-decoration: none; font-family: inherit;
        }
        .btn-p:hover { background: #1e293b; color: #fff; transform: translateY(-1px); }
        .btn-g {
            background: var(--secondary); color: var(--primary); border: none; border-radius: 10px;
            font-size: 13px; font-weight: 700; padding: 9px 18px; cursor: pointer; transition: all .18s;
            display: inline-flex; align-items: center; gap: 6px; text-decoration: none; font-family: inherit;
        }
        .btn-g:hover { background: #d4aa6a; color: var(--primary); transform: translateY(-1px); }
        .btn-ghost {
            background: rgba(15,23,42,.06); color: var(--text); border: none; border-radius: 10px;
            font-size: 13px; font-weight: 700; padding: 9px 18px; cursor: pointer; transition: all .18s;
            display: inline-flex; align-items: center; gap: 6px; text-decoration: none; font-family: inherit;
        }
        .btn-ghost:hover { background: rgba(15,23,42,.1); color: var(--text); }
        .ico-btn {
            width: 33px; height: 33px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;
            font-size: 14px; border: none; cursor: pointer; transition: all .18s; text-decoration: none; font-family: inherit;
        }
        .ico-btn.e  { background: rgba(15,23,42,.07); color: var(--primary); }
        .ico-btn.e:hover  { background: var(--primary); color: #fff; }
        .ico-btn.d  { background: rgba(244,63,94,.08); color: var(--danger); }
        .ico-btn.d:hover  { background: var(--danger); color: #fff; }
        .ico-btn.ok { background: rgba(16,185,129,.1); color: var(--success); }
        .ico-btn.ok:hover { background: var(--success); color: #fff; }
        .ico-btn.x  { background: rgba(244,63,94,.08); color: var(--danger); }
        .ico-btn.x:hover  { background: var(--danger); color: #fff; }

        /* ─ INPUTS ─ */
        .inp {
            border: 1.5px solid var(--border); border-radius: 10px; padding: 9px 13px;
            font-size: 13px; font-weight: 500; font-family: inherit; color: var(--text); background: #fff; transition: border .18s;
        }
        .inp:focus { outline: none; border-color: var(--secondary); }
        .inp-search { padding-left: 36px; width: 220px; }
        .inp-wrap { position: relative; }
        .inp-wrap .inp-icon { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 14px; pointer-events: none; }
        .form-inp {
            width: 100%; border: 1.5px solid var(--border); border-radius: 12px; padding: 11px 14px;
            font-size: 14px; font-weight: 500; font-family: inherit; color: var(--text); background: #fff; transition: border .18s, box-shadow .18s;
        }
        .form-inp:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(15,23,42,.07); }
        .form-lbl { font-size: 12px; font-weight: 700; color: #334155; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 6px; display: block; }

        /* ─ TOAST ─ */
        .toast-box {
            position: fixed; top: 76px; right: 22px; z-index: 9999; display: flex; flex-direction: column; gap: 8px;
        }
        .toast-item {
            display: flex; align-items: center; gap: 11px; background: #fff; border: 1px solid var(--border);
            border-radius: 13px; padding: 13px 16px; min-width: 280px; max-width: 360px;
            box-shadow: 0 8px 24px rgba(0,0,0,.09); animation: tIn .3s ease;
        }
        .toast-item.ok  { border-left: 4px solid var(--success); }
        .toast-item.err { border-left: 4px solid var(--danger); }
        .toast-item.warn{ border-left: 4px solid var(--warning); }
        .toast-item.ok  .ti { color: var(--success); }
        .toast-item.err .ti { color: var(--danger); }
        .toast-item.warn .ti{ color: var(--warning); }
        .ti { font-size: 18px; flex-shrink: 0; }
        .tm { font-size: 13px; font-weight: 600; color: var(--text); flex: 1; }
        .tc { background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 16px; padding: 0; }
        @keyframes tIn { from { opacity: 0; transform: translateX(28px); } to { opacity: 1; transform: translateX(0); } }

        /* ─ AVATAR ─ */
        .ava {
            width: 33px; height: 33px; border-radius: 9px; background: rgba(15,23,42,.08);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 800; color: var(--primary); flex-shrink: 0;
        }

        /* ─ EMPTY ─ */
        .empty { text-align: center; padding: 50px 20px; }
        .empty i { font-size: 44px; color: #cbd5e1; display: block; margin-bottom: 12px; }
        .empty p { font-size: 15px; font-weight: 700; color: var(--muted); margin: 0 0 4px; }
        .empty span { font-size: 13px; color: #94a3b8; }

        /* ─ PROGRESS ─ */
        .prog-bar { background: #f1f5f9; border-radius: 8px; height: 8px; overflow: hidden; }
        .prog-fill { height: 100%; border-radius: 8px; transition: width 1s ease; }
    </style>
    @stack('styles')
</head>
<body>

{{-- TOAST --}}
<div class="toast-box" id="toastBox">
    @if(session('success'))
    <div class="toast-item ok">
        <i class="bi bi-check-circle-fill ti"></i>
        <span class="tm">{{ session('success') }}</span>
        <button class="tc" onclick="this.closest('.toast-item').remove()">&times;</button>
    </div>
    @endif
    @if(session('error'))
    <div class="toast-item err">
        <i class="bi bi-x-circle-fill ti"></i>
        <span class="tm">{{ session('error') }}</span>
        <button class="tc" onclick="this.closest('.toast-item').remove()">&times;</button>
    </div>
    @endif
</div>

{{-- SIDEBAR --}}
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">S</div>
        <div>
            <p class="brand-name">SiProperti</p>
            <p class="brand-sub">Admin Panel</p>
        </div>
    </div>

    <nav class="sidebar-nav">
        <span class="nav-label">Overview</span>
        <a href="/admin/dashboard" class="s-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <span class="nav-label">Properti</span>
        <a href="/admin/units" class="s-link {{ request()->is('admin/units*') ? 'active' : '' }}">
            <i class="bi bi-building"></i> Unit Management
        </a>
        <a href="/admin/tenants" class="s-link {{ request()->is('admin/tenants*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Tenant Management
        </a>

        <span class="nav-label">Transaksi</span>
        <a href="/admin/bookings" class="s-link {{ request()->is('admin/bookings*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> Booking
            @php $pb = \App\Models\Booking::where('status','pending')->count(); @endphp
            @if($pb > 0)<span class="badge-n">{{ $pb }}</span>@endif
        </a>
        <a href="/admin/billings" class="s-link {{ request()->is('admin/billings*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Billing
            @php $ub = \App\Models\Billing::where('status','unpaid')->count(); @endphp
            @if($ub > 0)<span class="badge-n">{{ $ub }}</span>@endif
        </a>

        <span class="nav-label">Support</span>
        <a href="/admin/complaints" class="s-link {{ request()->is('admin/complaints*') ? 'active' : '' }}">
            <i class="bi bi-megaphone"></i> Complaint
            @php $pc = \App\Models\Complaint::where('status','pending')->count(); @endphp
            @if($pc > 0)<span class="badge-n">{{ $pc }}</span>@endif
        </a>
        <a href="/admin/maintenance" class="s-link {{ request()->is('admin/maintenance*') ? 'active' : '' }}">
            <i class="bi bi-tools"></i> Maintenance
            @php $pm = \App\Models\MaintenanceRequest::where('status','pending')->count(); @endphp
            @if($pm > 0)<span class="badge-n">{{ $pm }}</span>@endif
        </a>

        <span class="nav-label">Laporan</span>
        <a href="/admin/history" class="s-link {{ request()->is('admin/history*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i> Activity History
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="s-user">
            <div class="s-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
            <div>
                <p class="s-uname">{{ auth()->user()->name ?? 'Admin' }}</p>
                <p class="s-urole">Administrator</p>
            </div>
        </div>
        <form action="/admin/logout" method="POST">
            @csrf
            <button type="submit" class="s-link" style="color:#f87171;background:rgba(244,63,94,.1);">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</aside>

{{-- TOPBAR --}}
<header class="topbar">
    <div>
        <p class="page-ttl">@yield('page-title', 'Dashboard')</p>
        <p class="page-sub">@yield('page-sub', 'SiProperti — Property Management System')</p>
    </div>
    <span class="topbar-date"><i class="bi bi-calendar3 me-1"></i>{{ now()->isoFormat('D MMMM Y') }}</span>
</header>

{{-- CONTENT --}}
<main class="main-wrap">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto dismiss toasts
    setTimeout(() => document.querySelectorAll('.toast-item').forEach(t => t.remove()), 4500);
</script>
@stack('scripts')
</body>
</html>
