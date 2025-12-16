<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard') - Exclusivo Barber</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #111111;
            color: #f5f5f5;
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        /* ========== SIDEBAR ========== */
        .sidebar {
            width: 230px;
            background: #050505;
            border-right: 1px solid #222;
            display: flex;
            flex-direction: column;
        }

        .sidebar-logo {
            padding: 18px 18px 10px;
            border-bottom: 1px solid #222;
        }

        .logo-box {
            width: 100%;
            height: 70px;
            border-radius: 4px;
            border: 2px solid #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
            letter-spacing: 1px;
        }

        .logo-sub {
            font-size: 10px;
            margin-top: 4px;
        }

        .sidebar-nav {
            margin-top: 10px;
            padding: 0 8px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 7px 10px;
            margin-bottom: 4px;
            font-size: 13px;
            color: #dddddd;
            text-decoration: none;
            border-radius: 4px;
            transition: 0.2s ease;
        }

        .sidebar-link span.icon {
            width: 22px;
            text-align: center;
            margin-right: 6px;
            font-size: 13px;
        }

        .sidebar-link:hover {
            background: #202020;
        }

        .sidebar-link.active {
            background: #f5f5f5;
            color: #111111;
            font-weight: bold;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 10px 14px 16px;
            font-size: 11px;
            color: #777;
            border-top: 1px solid #222;
        }

        /* ========== MAIN AREA ========== */
        .content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: #111111;
            border-bottom: 1px solid #222;
            padding: 8px 24px;
            font-size: 14px;
            color: #888;
        }

        .content-inner {
            padding: 20px 24px 30px;
            background: #181818;
        }

        @yield('extra_css')
    </style>
</head>
<body>

<div class="app">

    {{-- ███ SIDEBAR ███ --}}
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-box">
                EXCLUSIVO
                <div class="logo-sub">BY FCVNDO</div>
            </div>
        </div>

        <nav class="sidebar-nav">

            {{-- DASHBOARD --}}
            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="icon">🏠</span> Dashboard
            </a>

            {{-- RESERVATIONS --}}
            <a href="{{ route('admin.reservations.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
                <span class="icon">📅</span> Reservations
            </a>

            {{-- BARBERS --}}
            <a href="{{ route('admin.barbers.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.barbers.*') ? 'active' : '' }}">
                <span class="icon">💈</span> Barbers
            </a>

            {{-- PICTURES (placeholder route) --}}
            <a href="#"
               class="sidebar-link">
                <span class="icon">🖼️</span> Pictures
            </a>

            {{-- Services --}}
            <a href="{{ route('admin.services.index') }}"
            class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <span class="icon">🍽️</span> Services
            </a>

            {{-- POS --}}
            <a href="{{ route('admin.pos.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.pos.*') ? 'active' : '' }}">
                <span class="icon">💳</span> POS (Point Of Sale)
            </a>

            {{-- REPORTS --}}
            <a href="{{ route('admin.reports.transactions') }}"
               class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <span class="icon">📊</span> Reports
            </a>

            {{-- LOGOUT --}}
            <a href="{{ route('admin.logout') }}" class="sidebar-link" style="margin-top:8px;">
                <span class="icon">⏏</span> Logout
            </a>

        </nav>

        <div class="sidebar-footer">
            © {{ date('Y') }} Exclusivo Barber
        </div>
    </aside>

    {{-- ███ CONTENT AREA ███ --}}
    <div class="content-wrapper">

        <div class="topbar">
            @yield('page_title', 'Dashboard')
        </div>

        <div class="content-inner">
            @yield('content')
        </div>

    </div>

</div>

</body>
</html>
