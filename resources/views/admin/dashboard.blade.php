<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard • Exclusivo Barber</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Simple modern font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-main: #0b0c10;
            --bg-sidebar: #050608;
            --bg-card: #14151c;
            --accent: #3b82f6;
            --accent-soft: rgba(59,130,246,0.12);
            --accent-strong: #2563eb;
            --border-soft: #1f212b;
            --text-main: #f9fafb;
            --text-muted: #9ca3af;
            --danger: #ef4444;
            --success: #22c55e;
            --warning: #facc15;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Poppins", system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background: radial-gradient(circle at top left, #111827, #020617);
            color: var(--text-main);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* ===== LAYOUT ===== */
        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR (same structure as reservations) ===== */
        .sidebar-fixed {
            position: fixed;
            inset-block: 0;
            left: 0;
            width: 240px;
            background: #050505;
            border-right: 1px solid #111827;
            display: flex;
            flex-direction: column;
        }

        .sidebar {
            width: 240px;
            background: var(--bg-sidebar);
            border-right: 1px solid #111827;
            padding: 18px 16px;
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 6px 14px;
            border-bottom: 1px solid #111827;
            margin-bottom: 12px;
        }

        .logo-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 20%, #f97316, #b91c1c);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
            color: #fff;
        }

        .logo-text-main {
            font-size: 16px;
            font-weight: 600;
        }

        .logo-text-sub {
            font-size: 11px;
            color: var(--text-muted);
        }

        .sidebar-nav {
            margin-top: 8px;
        }

        .nav-section-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: #4b5563;
            padding: 10px 8px 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 10px;
            margin-bottom: 4px;
            border-radius: 8px;
            font-size: 13px;
            color: #d1d5db;
            cursor: pointer;
            transition: background 0.15s, color 0.15s, transform 0.1s;
        }

        .nav-item .nav-icon {
            width: 22px;
            text-align: center;
            font-size: 16px;
        }

        .nav-item span.label {
            flex: 1;
        }

        .nav-item.active {
            background: linear-gradient(90deg, var(--accent), transparent);
            color: #f9fafb;
        }

        .nav-item:hover {
            background: #111827;
            transform: translateX(1px);
        }

        .nav-bottom {
            margin-top: auto;
            padding-top: 8px;
            border-top: 1px solid #111827;
            font-size: 12px;
            color: #4b5563;
        }

        /* ===== MAIN CONTENT WRAPPER ===== */
        .main {
            margin-left: 240px;
            width: calc(100% - 240px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            height: 72px;
            padding: 16px 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #111827;
            backdrop-filter: blur(16px);
            background: linear-gradient(to right, rgba(15,23,42,0.92), rgba(15,23,42,0.86));
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .topbar-left {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 0.03em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .page-title span.pill {
            font-size: 11px;
            padding: 3px 8px;
            border-radius: 999px;
            background: var(--accent-soft);
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 0.16em;
        }

        .page-subtitle {
            font-size: 12px;
            color: var(--text-muted);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .search-wrapper {
            position: relative;
            width: 260px;
        }

        .search-input {
            width: 100%;
            padding: 7px 32px 7px 10px;
            border-radius: 999px;
            border: 1px solid #1f2937;
            background: #020617;
            color: var(--text-main);
            font-size: 12px;
            outline: none;
        }

        .search-input::placeholder {
            color: #6b7280;
        }

        .search-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 14px;
            color: #6b7280;
        }

        .icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            border: 1px solid #1f2937;
            background: #020617;
            color: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.15s, transform 0.1s, border-color 0.15s;
        }

        .icon-btn:hover {
            background: #111827;
            border-color: var(--accent);
            transform: translateY(-1px);
        }

        .profile-wrapper {
            position: relative;
        }

        .profile-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            border: 1px solid #1f2937;
            background: #020617;
            padding: 4px 10px;
            cursor: pointer;
            font-size: 12px;
            color: #e5e7eb;
        }

        .profile-name {
            max-width: 110px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .profile-avatar {
            width: 26px;
            height: 26px;
            border-radius: 999px;
            background: radial-gradient(circle at 30% 20%, #f97316, #991b1b);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
        }

        .profile-dropdown {
            position: absolute;
            right: 0;
            margin-top: 6px;
            min-width: 180px;
            background: #020617;
            border-radius: 10px;
            box-shadow: 0 16px 40px rgba(0,0,0,0.7);
            border: 1px solid #111827;
            padding: 6px 0;
            display: none;
            z-index: 30;
        }

        .profile-dropdown.active {
            display: block;
        }

        .dropdown-item {
            padding: 7px 12px;
            font-size: 12px;
            color: #e5e7eb;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background: #111827;
        }

        .dropdown-item span.icon {
            width: 18px;
            text-align: center;
        }

        /* ===== CONTENT ===== */
        .content {
            padding: 18px 26px 32px;
        }

        .content-row {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(0, 1.2fr);
            gap: 16px;
        }

        /* STAT CARDS */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .stat-card {
            border-radius: 14px;
            background: radial-gradient(circle at top left, #1f2937, #020617);
            border: 1px solid rgba(31,41,55,0.9);
            padding: 10px 12px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right, rgba(59,130,246,0.16), transparent 60%);
            opacity: 0.7;
            pointer-events: none;
        }

        .stat-label {
            font-size: 11px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 20px;
            font-weight: 700;
        }

        .stat-pill {
            position: absolute;
            right: 8px;
            top: 8px;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 999px;
            background: #111827;
            color: #9ca3af;
            border: 1px solid #1f2937;
        }

        .stat-accent { color: var(--accent); }
        .stat-success { color: var(--success); }
        .stat-warning { color: var(--warning); }
        .stat-danger  { color: var(--danger); }

        /* BIG CARD LEFT */
        .card {
            border-radius: 18px;
            background: radial-gradient(circle at top left, #111827, #020617);
            border: 1px solid #111827;
            padding: 14px 14px 14px;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .card-title {
            font-size: 14px;
            font-weight: 600;
        }

        .card-sub {
            font-size: 11px;
            color: var(--text-muted);
        }

        .time-filter {
            display: inline-flex;
            gap: 6px;
            font-size: 11px;
            background: #020617;
            border-radius: 999px;
            padding: 2px;
        }

        .time-filter button {
            border-radius: 999px;
            border: none;
            padding: 3px 10px;
            background: transparent;
            color: #9ca3af;
            cursor: pointer;
            font-size: 11px;
        }

        .time-filter button.active {
            background: var(--accent);
            color: #f9fafb;
        }

        .reservation-list {
            margin: 0;
            padding: 0;
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .reservation-item {
            padding: 7px 9px;
            border-radius: 10px;
            background: #020617;
            border: 1px solid #111827;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
        }

        .reservation-left {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .reservation-name {
            font-weight: 500;
        }

        .reservation-meta {
            font-size: 11px;
            color: var(--text-muted);
        }

        .reservation-tag {
            font-size: 10px;
            padding: 3px 7px;
            border-radius: 999px;
            border: 1px solid #1f2937;
            background: #020617;
        }

        .tag-pending {
            color: var(--warning);
            border-color: rgba(250,204,21,0.4);
        }

        .tag-finished {
            color: var(--success);
            border-color: rgba(34,197,94,0.4);
        }

        /* RIGHT COLUMN CARDS */
        .mini-card-stack {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .barbers-list,
        .activity-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .barber-item,
        .activity-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            padding: 6px 8px;
            border-radius: 10px;
            background: #020617;
            border: 1px solid #111827;
        }

        .activity-label {
            color: var(--text-muted);
            font-size: 11px;
        }

        .activity-time {
            font-size: 11px;
            color: #6b7280;
        }

        /* NOTIFICATION DROPDOWN */
        .notif-dropdown {
            position: absolute;
            right: 52px;
            top: 48px;
            min-width: 220px;
            background: #020617;
            border-radius: 10px;
            box-shadow: 0 16px 40px rgba(0,0,0,0.7);
            border: 1px solid #111827;
            padding: 6px 0;
            display: none;
            z-index: 25;
        }

        .notif-dropdown.active {
            display: block;
        }

        .notif-item {
            padding: 7px 12px;
            font-size: 12px;
            color: #e5e7eb;
            border-bottom: 1px solid #111827;
        }

        .notif-item:last-child {
            border-bottom: none;
        }

        .notif-empty {
            font-size: 11px;
            color: #9ca3af;
        }

        /* TOAST (for search) */
        .toast {
            position: fixed;
            bottom: 18px;
            right: 18px;
            min-width: 200px;
            max-width: 260px;
            padding: 8px 12px;
            border-radius: 10px;
            background: #020617;
            border: 1px solid var(--accent);
            font-size: 11px;
            color: #e5e7eb;
            box-shadow: 0 10px 30px rgba(0,0,0,0.7);
            opacity: 0;
            transform: translateY(10px);
            pointer-events: none;
            transition: opacity 0.2s, transform 0.2s;
            z-index: 50;
        }

        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 960px) {
            .sidebar {
                display: none;
            }
            .main {
                margin-left: 0;
                width: 100%;
            }
            .content-row {
                grid-template-columns: minmax(0, 1fr);
            }
            .stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .search-wrapper {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .stat-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="layout">
        <!-- SIDEBAR -->
        <aside class="sidebar-fixed">
    <div class="sidebar-logo">
        <div class="logo-circle">E</div>
        <div>
            <div class="logo-text-main">Exclusivo Barber</div>
            <div class="logo-text-sub">Admin Panel</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>

        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}"
           class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <div class="nav-icon">📊</div>
            <span>Dashboard</span>
        </a>

        {{-- Reservations --}}
        <a href="{{ route('admin.reservations.index') }}"
           class="nav-item {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
            <div class="nav-icon">📅</div>
            <span>Reservations</span>
        </a>

        {{-- Staff / Barbers --}}
        <a href="{{ route('admin.barbers.index') }}"
           class="nav-item {{ request()->routeIs('admin.barbers.*') ? 'active' : '' }}">
            <div class="nav-icon">💈</div>
            <span>Staff</span>
        </a>

        {{-- Services --}}
        <a href="{{ route('admin.services.index') }}"
           class="nav-item {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
            <div class="nav-icon">🍽️</div>
            <span>Services</span>
        </a>

        <div class="nav-section-label">System</div>

        {{-- Reports --}}
        <a href="{{ route('admin.reports.transactions') }}"
           class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <div class="nav-icon">📊</div>
            <span>Reports</span>
        </a>

       
        {{-- POS (Point Of Sale) --}}
        <a href="{{ route('admin.pos.index') }}"
        class="nav-item {{ request()->routeIs('admin.pos.*') ? 'active' : '' }}">
            <div class="nav-icon">💳</div>
            <span>POS (Point Of Sale)</span>
        </a>
    </nav>

    <div class="nav-bottom">
        <div>Signed in as:</div>
        <div style="margin-top:2px;color:#e5e7eb;">
            {{ auth('admin')->user()->name ?? 'Super Admin' }}
        </div>
    </div>
</aside>

    <!-- MAIN AREA -->
    <div class="main">
        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-left">
                <div class="page-title">
                    Dashboard
                    <span class="pill">Live overview</span>
                </div>
                <div class="page-subtitle">
                    Welcome back, {{ $admin->name ?? 'Super Admin' }} — here’s what’s happening today.
                </div>
            </div>

            <div class="topbar-right">
                <div class="search-wrapper">
                    <input type="text" id="globalSearch" class="search-input" placeholder="Search customer, barber, or date…">
                    <span class="search-icon">🔍</span>
                </div>

                <div class="profile-wrapper">
                    <button class="icon-btn" id="notifBtn" title="Notifications">
                        🔔
                    </button>
                    <div class="notif-dropdown" id="notifDropdown">
                        <div class="notif-item notif-empty">
                            No new notifications for now.
                        </div>
                    </div>
                </div>

                <div class="profile-wrapper">
                    <button class="profile-btn" id="profileBtn">
                        <span class="profile-name">{{ $admin->name ?? 'Super Admin' }}</span>
                        <span class="profile-avatar">
                            {{ strtoupper(mb_substr($admin->name ?? 'A', 0, 1)) }}
                        </span>
                    </button>
                    <div class="profile-dropdown" id="profileDropdown">
                        <div class="dropdown-item">
                            <span class="icon">👤</span> Profile
                        </div>
                        <a href="{{ route('admin.logout') }}" class="dropdown-item">
                            <span class="icon">🚪</span> Logout
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="content">
            <!-- STAT CARDS -->
            <section class="stat-grid">
                <div class="stat-card">
                    <div class="stat-pill">Today</div>
                    <div class="stat-label">Reservations Today</div>
                    <div class="stat-value stat-accent">
                        {{ $stats['today_reservations'] ?? 0 }}
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-pill">Barbers</div>
                    <div class="stat-label">Available Barbers</div>
                    <div class="stat-value stat-success">
                        {{ $stats['available_barbers'] ?? 0 }}
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-pill">Customers</div>
                    <div class="stat-label">Total Customers</div>
                    <div class="stat-value">
                        {{ $stats['total_customers'] ?? 0 }}
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-pill">Billing</div>
                    <div class="stat-label">Pending Payments</div>
                    <div class="stat-value stat-warning">
                        {{ $stats['pending_payments'] ?? 0 }}
                    </div>
                </div>
            </section>

            <!-- MAIN ROW -->
            <section class="content-row">
                <!-- LEFT big card -->
                <section class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-title">Upcoming Reservations</div>
                            <div class="card-sub">Next customers in queue (demo placeholders)</div>
                        </div>
                        <div class="time-filter">
                            <button class="active" type="button">Today</button>
                            <button type="button">Week</button>
                        </div>
                    </div>

                    <ul class="reservation-list" id="reservationList">
                        <li class="reservation-item" data-search="john doe billete ronnel 9:30">
                            <div class="reservation-left">
                                <span class="reservation-name">John Doe</span>
                                <span class="reservation-meta">Billete Ronnel • 09:30 AM</span>
                            </div>
                            <span class="reservation-tag tag-pending">Pending</span>
                        </li>
                        <li class="reservation-item" data-search="maria santos joshua rago 10:00">
                            <div class="reservation-left">
                                <span class="reservation-name">Maria Santos</span>
                                <span class="reservation-meta">Joshua Rago • 10:00 AM</span>
                            </div>
                            <span class="reservation-tag tag-pending">Pending</span>
                        </li>
                        <li class="reservation-item" data-search="kevin cruz reuel laceda 01:30 finished">
                            <div class="reservation-left">
                                <span class="reservation-name">Kevin Cruz</span>
                                <span class="reservation-meta">Reuel Laceda • 01:30 PM</span>
                            </div>
                            <span class="reservation-tag tag-finished">Finished</span>
                        </li>
                        <li class="reservation-item" data-search="angelica reyes deonix tabios 03:00">
                            <div class="reservation-left">
                                <span class="reservation-name">Angelica Reyes</span>
                                <span class="reservation-meta">Deonix Tabios • 03:00 PM</span>
                            </div>
                            <span class="reservation-tag tag-pending">Pending</span>
                        </li>
                    </ul>
                </section>

                <!-- RIGHT small cards -->
                <section class="mini-card-stack">
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <div class="card-title">Barbers</div>
                                <div class="card-sub">Current lineup</div>
                            </div>
                        </div>
                        <ul class="barbers-list">
                            <li class="barber-item">
                                <span>Billete Ronnel</span>
                                <span class="activity-label">3 bookings</span>
                            </li>
                            <li class="barber-item">
                                <span>Joshua Rago</span>
                                <span class="activity-label">2 bookings</span>
                            </li>
                            <li class="barber-item">
                                <span>Reuel Laceda</span>
                                <span class="activity-label">1 booking</span>
                            </li>
                            <li class="barber-item">
                                <span>Deonix Tabios</span>
                                <span class="activity-label">Walk-ins</span>
                            </li>
                        </ul>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <div>
                                <div class="card-title">Recent Activity</div>
                                <div class="card-sub">Today’s highlights</div>
                            </div>
                        </div>
                        <ul class="activity-list">
                            <li class="activity-item">
                                <div>
                                    <div>New reservation created</div>
                                    <div class="activity-label">Maria Santos • Skin fade</div>
                                </div>
                                <div class="activity-time">09:15</div>
                            </li>
                            <li class="activity-item">
                                <div>
                                    <div>Payment completed</div>
                                    <div class="activity-label">Kevin Cruz • ₱250</div>
                                </div>
                                <div class="activity-time">09:05</div>
                            </li>
                            <li class="activity-item">
                                <div>
                                    <div>Review received</div>
                                    <div class="activity-label">5 ★ • Billete Ronnel</div>
                                </div>
                                <div class="activity-time">08:50</div>
                            </li>
                        </ul>
                    </div>
                </section>
            </section>
        </main>
    </div>
</div>

<!-- Toast for search -->
<div class="toast" id="toast"></div>

<script>
    // --- Profile dropdown ---
    const profileBtn = document.getElementById('profileBtn');
    const profileDropdown = document.getElementById('profileDropdown');
    const notifBtn = document.getElementById('notifBtn');
    const notifDropdown = document.getElementById('notifDropdown');
    const toast = document.getElementById('toast');

    if (profileBtn) {
        profileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            profileDropdown.classList.toggle('active');
            notifDropdown.classList.remove('active');
        });
    }

    if (notifBtn) {
        notifBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            notifDropdown.classList.toggle('active');
            profileDropdown.classList.remove('active');
        });
    }

    document.addEventListener('click', () => {
        profileDropdown.classList.remove('active');
        notifDropdown.classList.remove('active');
    });

    // --- Simple toast (used by search) ---
    let toastTimeout = null;
    function showToast(message) {
        toast.textContent = message;
        toast.classList.add('show');
        if (toastTimeout) clearTimeout(toastTimeout);
        toastTimeout = setTimeout(() => {
            toast.classList.remove('show');
        }, 2200);
    }

    // --- Search functionality: filter upcoming reservations ---
    const searchInput = document.getElementById('globalSearch');
    const reservationItems = document.querySelectorAll('#reservationList .reservation-item');

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            const q = searchInput.value.trim().toLowerCase();

            reservationItems.forEach(item => {
                const text = item.dataset.search.toLowerCase();
                item.style.display = text.includes(q) ? 'flex' : 'none';
            });
        });

        // Optional: toast on Enter
        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                const q = searchInput.value.trim();
                if (q.length > 0) {
                    showToast('Search: "' + q + '" (demo only, filters list below).');
                }
            }
        });
    }
</script>
</body>
</html>
