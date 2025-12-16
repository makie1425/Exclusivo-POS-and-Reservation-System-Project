<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Barbers â€¢ Exclusivo Barber</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

        <style>
        :root {
            --bg-main: #030712;
            --bg-card: #0f172a;
            --bg-panel: #050b1c;
            --border-soft: #1f2937;
            --text-main: #e2e8f0;
            --text-muted: #94a3b8;
            --accent: #f97316;
            --accent-soft: rgba(249,115,22,.18);
            --danger: #ef4444;
            --success: #22c55e;
            --shadow-soft: 0 20px 50px rgba(0, 0, 0, .55);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at 15% 15%, #111827, var(--bg-main));
            color: var(--text-main);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .app-layout {
            display: flex;
            min-height: 100vh;
            background: var(--bg-main);
        }

        .sidebar-fixed {
            position: fixed;
            inset-block: 0;
            left: 0;
            width: 240px;
            background: linear-gradient(180deg, #060b16, #090f1c);
            border-right: 1px solid var(--border-soft);
            display: flex;
            flex-direction: column;
            color: var(--text-main);
            box-shadow: 4px 0 30px rgba(0, 0, 0, .35);
        }

        .sidebar-logo {
            padding: 18px 18px 10px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-circle {
            width: 36px;
            height: 36px;
            border-radius: 999px;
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
            margin-top: 10px;
            padding: 0 10px;
        }

        .nav-section-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: var(--text-muted);
            margin: 8px 2px 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 8px 10px;
            margin-bottom: 4px;
            border-radius: 8px;
            font-size: 13px;
            color: #d1d5db;
            cursor: pointer;
            transition: background 0.15s, color 0.15s, transform 0.1s;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, .04);
            transform: translateX(1px);
        }

        .nav-item.active {
            background: linear-gradient(90deg, var(--accent), rgba(249, 115, 22, 0.35));
            color: #fff;
        }

        .nav-icon {
            width: 22px;
            text-align: center;
            margin-right: 6px;
            font-size: 15px;
        }

        .nav-bottom {
            margin-top: auto;
            padding: 10px 16px 16px;
            font-size: 11px;
            color: var(--text-muted);
            border-top: 1px solid rgba(255, 255, 255, .06);
        }

        .barbers-shell {
            margin-left: 240px;
            width: calc(100% - 240px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            position: sticky;
            top: 0;
            padding: 14px 26px 10px;
            border-bottom: 1px solid rgba(255, 255, 255, .06);
            backdrop-filter: blur(18px);
            background: linear-gradient(to right, rgba(9, 12, 24, 0.92), rgba(9, 13, 27, 0.9));
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 20;
        }

        .top-left {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pill {
            font-size: 11px;
            padding: 3px 9px;
            border-radius: 999px;
            background: var(--accent-soft);
            color: var(--accent);
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .page-sub {
            font-size: 12px;
            color: var(--text-muted);
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-input,
        .select-filter {
            border-radius: 999px;
            border: 1px solid var(--border-soft);
            background: rgba(255, 255, 255, .02);
            color: var(--text-main);
            padding: 6px 12px;
            font-size: 12px;
            min-width: 180px;
        }

        .select-filter {
            padding: 5px 10px;
        }

        .btn-primary {
            border-radius: 999px;
            border: none;
            background: var(--accent);
            color: #f9fafb;
            padding: 7px 14px;
            font-size: 13px;
            cursor: pointer;
            box-shadow: var(--shadow-soft);
        }

        .btn-ghost {
            border-radius: 999px;
            border: 1px solid var(--border-soft);
            background: rgba(255, 255, 255, .02);
            color: var(--text-main);
            padding: 5px 10px;
            font-size: 12px;
            cursor: pointer;
        }

        .main {
            padding: 18px 26px 30px;
        }

        .alert {
            margin-bottom: 10px;
            border-radius: 10px;
            padding: 7px 10px;
            font-size: 12px;
            border: 1px solid transparent;
        }

        .alert-success {
            background: rgba(34, 197, 94, .13);
            border-color: rgba(34, 197, 94, .45);
            color: #bbf7d0;
        }

        .alert-error {
            background: rgba(239, 68, 68, .15);
            border-color: rgba(239, 68, 68, .55);
            color: #fecaca;
        }

        .barber-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            margin-top: 12px;
        }

        .barber-card,
        .add-card {
            border-radius: 16px;
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            padding: 14px 14px 12px;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-soft);
        }

        .barber-header {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar-circle {
            width: 56px;
            height: 56px;
            border-radius: 999px;
            background: radial-gradient(circle at 30% 20%, #334155, #020617);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
            color: var(--text-main);
        }

        .barber-name {
            font-weight: 600;
        }

        .barber-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            margin-top: 2px;
        }

        .barber-status span {
            color: var(--text-muted);
        }

        .dot-online,
        .dot-offline {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: var(--success);
        }

        .dot-offline {
            background: rgba(255, 255, 255, .35);
        }

        .rating-row {
            margin-top: 6px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .barber-footer {
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            gap: 6px;
        }

        .small-btn {
            flex: 1;
            padding: 5px 8px;
            font-size: 11px;
            border-radius: 999px;
            border: 1px solid var(--border-soft);
            background: rgba(255, 255, 255, .02);
            color: var(--text-main);
            cursor: pointer;
        }

        .small-btn-danger {
            border-color: rgba(239, 68, 68, .5);
            color: #fecaca;
        }

        .add-card {
            align-items: center;
            justify-content: center;
            text-align: center;
            border-style: dashed;
            border-color: rgba(255, 255, 255, .15);
            cursor: pointer;
            gap: 4px;
        }

        .add-plus {
            font-size: 28px;
            margin-bottom: 6px;
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(5, 6, 15, 0.85);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 50;
        }

        .modal-backdrop.show {
            display: flex;
        }

        .modal-panel {
            width: 420px;
            max-width: 94%;
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-soft);
            padding: 18px 20px 20px;
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 18px;
        }

        .x-btn {
            border-radius: 999px;
            border: 1px solid var(--border-soft);
            background: rgba(255, 255, 255, .02);
            color: var(--text-main);
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .modal-body {
            display: flex;
            flex-direction: column;
            gap: 9px;
            margin-top: 4px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 3px;
            font-size: 12px;
        }

        .field label {
            color: var(--text-muted);
        }

        .field input,
        .field select {
            border-radius: 8px;
            border: 1px solid var(--border-soft);
            padding: 7px 9px;
            font-size: 13px;
            background: rgba(255, 255, 255, .02);
            color: var(--text-main);
        }

        .modal-footer {
            margin-top: 12px;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        @media (max-width: 960px) {
            .sidebar-fixed {
                display: none;
            }

            .barbers-shell {
                margin-left: 0;
                width: 100%;
            }
        }

        .tab-selection {
            display: flex;
            border-bottom: 2px solid var(--border-soft);
            padding-bottom: 10px;
            gap: 12px;
            margin-bottom: 20px;
        }

        .tab-label {
            padding: 15px 32px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 5px;
            font-weight: 600;
            color: var(--text-main);
        }

        .tab-label:hover {
            background: var(--accent-soft);
        }

        .tab-label.active {
            border-bottom: 2px solid var(--accent);
            color: var(--accent);
        }

        .attendance-wrapper {
            margin-top: 6px;
            border-radius: 14px;
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            padding: 10px 14px 12px;
            box-shadow: var(--shadow-soft);
        }

        .attendance-header-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .attendance-header-row h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }

        .attendance-header-row p {
            margin: 0;
            font-size: 11px;
            color: var(--text-muted);
        }

        .attendance-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .attendance-table th,
        .attendance-table td {
            padding: 8px 8px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .attendance-table th {
            text-align: left;
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .attendance-row:last-child td {
            border-bottom: none;
        }

        .att-barber-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .att-barber-meta {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .att-barber-name {
            font-weight: 600;
            font-size: 13px;
        }

        .att-barber-label {
            font-size: 11px;
            color: var(--text-muted);
        }

        .att-current-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            border: 1px solid var(--border-soft);
        }

        .att-badge-active {
            border-color: rgba(34, 197, 94, .45);
            background: rgba(34, 197, 94, .12);
            color: #bbf7d0;
        }

        .att-badge-inactive {
            border-color: rgba(148, 163, 184, .55);
            background: rgba(15, 23, 42, .85);
            color: var(--text-muted);
        }

        .att-status-pills {
            display: inline-flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .status-pill {
            border-radius: 999px;
            border: 1px solid var(--border-soft);
            background: rgba(255, 255, 255, .02);
            color: var(--text-main);
            padding: 4px 9px;
            font-size: 11px;
            cursor: pointer;
            transition: background .18s, border-color .18s, color .18s, transform .08s;
        }

        .status-pill:hover {
            background: rgba(255, 255, 255, .06);
            transform: translateY(-1px);
        }

        .status-present {
            border-color: rgba(34, 197, 94, .55);
        }

        .status-absent {
            border-color: rgba(239, 68, 68, .55);
        }

        .status-half {
            border-color: rgba(59, 130, 246, .55);
        }

        .status-leave {
            border-color: rgba(250, 204, 21, .55);
        }

        .status-pill.active {
            background: var(--accent-soft);
            border-color: var(--accent);
            color: #fff;
        }
    </style>
</head>
<body>
<div class="app-layout">

    {{-- SIDEBAR --}}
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

    {{-- RIGHT SIDE --}}
    <div class="barbers-shell">

        {{-- TOPBAR --}}
        <header class="topbar">
            <div class="top-left">
                <div class="page-title">
                    Staff Management
                </div>
                <!-- Tab Buttons for Barbers and Attendance -->
                <div class="tab-selection">
                    <div class="tab-label active" id="barbers-tab" onclick="changeTab('barbers')">Barbers</div>
                    <div class="tab-label" id="attendance-tab" onclick="changeTab('attendance')">Attendance</div>
                </div>
            </div>

            <div class="top-right">
                <!-- Filter form -->
                <form method="GET" action="{{ route('admin.barbers.index') }}" style="display:flex; gap:6px; align-items:center;">
                    <input type="text"
                           name="q"
                           class="search-input"
                           placeholder="Search barbersâ€¦"
                           value="{{ $search }}">
                    <select name="status" class="select-filter" onchange="this.form.submit()">
                        <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Status</option>
                        <option value="available" {{ $status === 'available' ? 'selected' : '' }}>Available</option>
                        <option value="inactive"  {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    <select name="rating" class="select-filter" onchange="this.form.submit()">
                        <option value="all"  {{ $ratingSort === 'all' ? 'selected' : '' }}>All Ratings</option>
                        <option value="high" {{ $ratingSort === 'high' ? 'selected' : '' }}>Highest first</option>
                        <option value="low"  {{ $ratingSort === 'low' ? 'selected' : '' }}>Lowest first</option>
                    </select>
                    <button type="submit" class="btn-ghost">Filter</button>
                </form>

                <button class="btn-primary" id="open-add-modal">Add Barber</button>
            </div>
        </header>

        {{-- MAIN --}}
        <main class="main">

            {{-- ALERTS --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            {{-- BARBERS TAB CONTENT --}}
            <div id="barbers-content" style="display:block;">
                <section class="barber-grid">
                    @foreach($barbers as $barber)
                        @php
                            $statusValue = $barber->status ?? 'present';
                            $statusLabelMap = [
                                'present'  => 'Active',
                                'absent'   => 'Absent',
                                'half_day' => 'Half Day',
                                'leave'    => 'Leave',
                            ];
                            $statusLabel = $statusLabelMap[$statusValue] ?? ucfirst($statusValue);
                            $isPresent   = $statusValue === 'present';
                        @endphp
                        <article class="barber-card" data-barber-id="{{ $barber->id }}">
                            <div class="barber-header">
                                <div class="avatar-circle">
                                    {{ strtoupper(mb_substr($barber->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="barber-name">{{ $barber->name }}</div>
                                    <div class="barber-status">
                                        <span class="{{ $barber->status === 'available' ? 'dot-online' : 'dot-offline' }}"></span>
                                        <span>{{ $barber->status === 'available' ? 'Active' : 'Inactive' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Rating row -->
                            

                            <div class="barber-footer">
                                <button class="small-btn"
                                        data-edit-id="{{ $barber->id }}"
                                        data-edit-name="{{ $barber->name }}"
                                        data-edit-status="{{ $statusValue }}">
                                    Edit
                                </button>

                                <a href="{{ route('admin.barbers.show', $barber->id) }}" class="small-btn">
                                    Reviews
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.barbers.destroy', $barber->id) }}"
                                      onsubmit="return confirm('Delete this barber and all their reservations & reviews?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="small-btn small-btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach

                    {{-- Add-new card (always last) --}}
                    <article class="add-card" id="open-add-card">
                        <div class="add-plus">+</div>
                        <div>Add New Barber</div>
                    </article>
                </section>
            </div>

            {{-- ATTENDANCE TAB CONTENT --}}
            <div id="attendance-content" style="display:none;">
                <section class="attendance-wrapper">
                    <div class="attendance-header-row">
                        <h2>Attendance</h2>
                    </div>

                    <table class="attendance-table">
                        <thead>
                        <tr>
                            <th>Barber</th>
                            <th style="width:140px;">Current Status</th>
                            <th style="width:260px;">Set as</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($barbers as $barber)
                            @php
                                $statusValue = $barber->status ?? 'present';
                                $statusLabelMap = [
                                    'present'  => 'Present',
                                    'absent'   => 'Absent',
                                    'half_day' => 'Half Day',
                                    'leave'    => 'Leave',
                                ];
                                $statusLabel = $statusLabelMap[$statusValue] ?? ucfirst($statusValue);
                                $isPresent   = $statusValue === 'present';
                            @endphp
                            <tr class="attendance-row" data-barber-id="{{ $barber->id }}">
                                <td>
                                    <div class="att-barber-cell">
                                        <div class="avatar-circle">
                                            {{ strtoupper(mb_substr($barber->name, 0, 1)) }}
                                        </div>
                                        <div class="att-barber-meta">
                                            <div class="att-barber-name">{{ $barber->name }}</div>
                                            <div class="att-barber-label">
                                                {{ $isPresent ? 'Currently available' : 'Currently unavailable' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="att-current-badge {{ $isPresent ? 'att-badge-active' : 'att-badge-inactive' }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td>
                                    <div class="att-status-pills">
                                        <button
                                            type="button"
                                            class="status-pill status-present {{ $statusValue === 'present' ? 'active' : '' }}"
                                            data-barber-id="{{ $barber->id }}"
                                            data-status="present">
                                            Present
                                        </button>
                                        <button
                                            type="button"
                                            class="status-pill status-absent {{ $statusValue === 'absent' ? 'active' : '' }}"
                                            data-barber-id="{{ $barber->id }}"
                                            data-status="absent">
                                            Absent
                                        </button>
                                        <button
                                            type="button"
                                            class="status-pill status-half {{ $statusValue === 'half_day' ? 'active' : '' }}"
                                            data-barber-id="{{ $barber->id }}"
                                            data-status="half_day">
                                            Half Day
                                        </button>
                                        <button
                                            type="button"
                                            class="status-pill status-leave {{ $statusValue === 'leave' ? 'active' : '' }}"
                                            data-barber-id="{{ $barber->id }}"
                                            data-status="leave">
                                            Leave
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </section>
            </div>

            {{-- (Old placeholder kept but id changed so it doesn't conflict) --}}
            <div id="attendance-content-placeholder" style="display:none;">
                <div>Attendance management will be shown here.</div>
            </div>

        </main>
    </div>
</div>

{{-- ADD / EDIT MODAL --}}
<div class="modal-backdrop" id="barber-modal">
    <div class="modal-panel">
        <div class="modal-header">
            <h2 id="modal-title">Add Barber</h2>
            <button class="x-btn" id="close-modal-btn">x</button>
        </div>

        {{-- form will switch between store & update --}}
        <form id="barber-form" method="POST">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <div class="modal-body">
                <div class="field">
                    <label for="barber_name">Name</label>
                    <input id="barber_name" name="name" required>
                </div>

                <div class="field">
                    <label for="barber_status">Status</label>
                    <select id="barber_status" name="status" required>
                        <option value="available">Available</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-ghost" id="cancel-modal-btn">Cancel</button>
                <button type="submit" class="btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Attendance Modal (kept but not used) -->
<div id="attendance-modal" class="modal-backdrop">
    <div class="modal-panel">
        <div class="modal-header">
            <h2>Attendance</h2>
            <button class="x-btn" id="close-attendance-modal-btn">âœ•</button>
        </div>
        <div class="modal-body">
            <button class="attendance-btn present">Present</button>
            <button class="attendance-btn absent">Absent</button>
            <button class="attendance-btn half-shift">Half Shift</button>
            <button class="attendance-btn leave">Leave</button>
        </div>
    </div>
</div>

<script>
    // ========= MODAL (Add/Edit barber) =========
    const addModal      = document.getElementById('barber-modal');
    const openAddBtn    = document.getElementById('open-add-modal');
    const openAddCard   = document.getElementById('open-add-card');
    const closeModalBtn = document.getElementById('close-modal-btn');
    const cancelModalBtn= document.getElementById('cancel-modal-btn');
    const modalTitle    = document.getElementById('modal-title');
    const barberForm    = document.getElementById('barber-form');
    const formMethod    = document.getElementById('form-method');
    const nameInput     = document.getElementById('barber_name');
    const statusSelect  = document.getElementById('barber_status');

    function openAddModal() {
        modalTitle.textContent = 'Add Barber';
        barberForm.action = "{{ route('admin.barbers.store') }}";
        formMethod.value = 'POST';
        nameInput.value = '';
        statusSelect.value = 'present';
        addModal.classList.add('show');
    }

    function openEditModal(id, name, status) {
        modalTitle.textContent = 'Edit Barber';
        barberForm.action = "{{ url('admin/barbers') }}/" + id;
        formMethod.value = 'PUT';
        nameInput.value = name;
        statusSelect.value = status || 'present';
        addModal.classList.add('show');
    }

    function closeModal() {
        addModal.classList.remove('show');
    }

    if (openAddBtn)  openAddBtn.addEventListener('click', openAddModal);
    if (openAddCard) openAddCard.addEventListener('click', openAddModal);
    if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
    if (cancelModalBtn) cancelModalBtn.addEventListener('click', closeModal);

    addModal.addEventListener('click', (e) => {
        if (e.target === addModal) closeModal();
    });

    document.querySelectorAll('[data-edit-id]').forEach(btn => {
        btn.addEventListener('click', () => {
            const id     = btn.dataset.editId;
            const name   = btn.dataset.editName;
            const status = btn.dataset.editStatus;
            openEditModal(id, name, status);
        });
    });

    // ========= TABS (Barbers / Attendance) =========
    function changeTab(tab) {
        document.querySelectorAll('.tab-label').forEach(t => t.classList.remove('active'));

        if (tab === 'barbers') {
            document.getElementById('barbers-tab').classList.add('active');
            document.getElementById('barbers-content').style.display    = 'block';
            document.getElementById('attendance-content').style.display = 'none';
        } else {
            document.getElementById('attendance-tab').classList.add('active');
            document.getElementById('attendance-content').style.display = 'block';
            document.getElementById('barbers-content').style.display    = 'none';
        }
    }

    document.getElementById('barbers-tab').addEventListener('click', () => changeTab('barbers'));
    document.getElementById('attendance-tab').addEventListener('click', () => changeTab('attendance'));
    changeTab('barbers'); // default

    // ========= ATTENDANCE STATUS (Present / Absent / Half Day / Leave) =========
    const statusButtons = document.querySelectorAll('.status-pill');
    const updateStatusUrlTemplate = "{{ url('admin/barbers') }}/__ID__/status";

    statusButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const barberId  = btn.dataset.barberId;
            const state     = btn.dataset.status; // present | absent | half_day | leave
            const url       = updateStatusUrlTemplate.replace('__ID__', barberId);

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: state })
            })
            .then(res => res.json())
            .then(data => {
                const ok         = (data.ok ?? data.success) ?? false;
                const status     = data.status || state;
                const isPresent  = status === 'present';

                if (!ok && !status) return;

                const statusLabelMap = {
                    'present': 'Present',
                    'absent': 'Absent',
                    'half_day': 'Half Day',
                    'leave': 'Leave'
                };
                const statusLabel = statusLabelMap[status] || status;

                // 1) Update pills row
                const row = btn.closest('.attendance-row');
                if (row) {
                    row.querySelectorAll('.status-pill').forEach(p => {
                        p.classList.toggle('active', p.dataset.status === status);
                    });

                    const badge = row.querySelector('.att-current-badge');
                    if (badge) {
                        badge.textContent = statusLabel;
                        badge.classList.toggle('att-badge-active', isPresent);
                        badge.classList.toggle('att-badge-inactive', !isPresent);
                    }

                    const label = row.querySelector('.att-barber-label');
                    if (label) {
                        label.textContent = isPresent
                            ? 'Currently available'
                            : 'Currently unavailable';
                    }
                }

                // 2) Update Barber card status dot + label
                const card = document.querySelector(`.barber-card[data-barber-id="${barberId}"]`);
                if (card) {
                    const dot  = card.querySelector('.barber-status .dot-online, .barber-status .dot-offline');
                    const text = card.querySelector('.barber-status span:last-child');

                    if (dot) {
                        dot.classList.toggle('dot-online', isPresent);
                        dot.classList.toggle('dot-offline', !isPresent);
                    }
                    if (text) {
                        text.textContent = statusLabel;
                    }
                }

                console.log('Barber status updated', { barberId, status });
            })
            .catch(err => {
                console.error('Failed to update status', err);
            });
        });
    });
</script>

</body>
</html>

