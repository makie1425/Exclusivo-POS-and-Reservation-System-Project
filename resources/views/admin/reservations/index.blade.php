<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reservations • Exclusivo Barber</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        :root {
            --bg-main: #020617;
            --bg-panel: #020617;
            --bg-card: #020617;
            --border-soft: #1e293b;
            --text-main: #e5e7eb;
            --text-muted: #9ca3af;
            --accent: #3b82f6;
            --accent-soft: rgba(59,130,246,.14);
            --danger: #ef4444;
            --success: #22c55e;
            --warning: #facc15;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at top left,#111827,#020617);
            color: var(--text-main);
        }

        a { color: inherit; text-decoration: none; }

        /* LAYOUT WRAPPER */
        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        /* ======== SIDEBAR (FIXED, SAME LOOK AS DASHBOARD) ======== */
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

        .sidebar-logo {
            padding: 18px 18px 10px;
            border-bottom: 1px solid #111827;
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
            color: #6b7280;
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
            background: #111827;
            transform: translateX(1px);
        }

        .nav-item.active {
            background: linear-gradient(90deg, var(--accent), transparent);
            color: #f9fafb;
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
            color: #6b7280;
            border-top: 1px solid #111827;
        }

        /* RIGHT SIDE CONTENT */
        .reservations-shell {
            margin-left: 240px; /* same as sidebar width */
            width: calc(100% - 240px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .res-topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            padding: 14px 26px 10px;
            border-bottom: 1px solid #111827;
            backdrop-filter: blur(18px);
            background: linear-gradient(to right,rgba(15,23,42,0.96),rgba(15,23,42,0.9));
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .res-top-left {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .res-title {
            font-size: 24px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .res-pill {
            font-size: 11px;
            padding: 3px 9px;
            border-radius: 999px;
            background: var(--accent-soft);
            color: var(--accent);
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .res-sub {
            font-size: 12px;
            color: var(--text-muted);
        }

        .res-top-right {
            display:flex;
            align-items:center;
            gap:10px;
        }

        .top-chip {
            display:flex;
            align-items:center;
            gap:8px;
            padding:4px 10px;
            border-radius:999px;
            border:1px solid #1f2937;
            background:#020617;
            font-size:12px;
        }

        .top-avatar {
            width:26px;
            height:26px;
            border-radius:999px;
            background:radial-gradient(circle at 30% 20%,#f97316,#991b1b);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:13px;
            font-weight:600;
        }

        /* TABS */
        .res-tabs {
            display:inline-flex;
            padding:3px;
            border-radius:999px;
            background:#020617;
            border:1px solid #1f2937;
            gap:3px;
        }

        .res-tab {
            border:none;
            border-radius:999px;
            padding:4px 12px;
            font-size:11px;
            color:var(--text-muted);
            background:transparent;
            cursor:pointer;
        }
        .res-tab.active{
            background:var(--accent);
            color:#f9fafb;
        }

        /* MAIN CONTENT */
        .res-main {
            padding:18px 26px 30px;
        }

        .toolbar-row {
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:14px;
        }

        .toolbar-left {
            display:flex;
            align-items:center;
            gap:10px;
            font-size:13px;
        }

        .btn-ghost {
            border-radius:999px;
            border:1px solid #1f2937;
            background:#020617;
            color:var(--text-main);
            padding:5px 10px;
            font-size:12px;
            cursor:pointer;
        }

        .btn-primary {
            border-radius:999px;
            border:none;
            background:var(--accent);
            color:#f9fafb;
            padding:7px 14px;
            font-size:13px;
            cursor:pointer;
            display:inline-flex;
            align-items:center;
            gap:6px;
        }

        .date-label {
            font-weight:600;
        }

        /* CALENDAR GRID */
        .calendar-shell {
            border-radius:18px;
            background:radial-gradient(circle at top left,#111827,#020617);
            border:1px solid #111827;
            box-shadow:0 16px 40px rgba(0,0,0,.6);
            overflow:hidden;
        }

        .cal-head-row {
            display:grid;
            grid-template-columns:80px repeat(auto-fit,minmax(180px,1fr));
            background:#020617;
            border-bottom:1px solid #111827;
            font-size:12px;
            color:#9ca3af;
        }
        .cal-head-cell {
            padding:9px 12px;
            border-right:1px solid #111827;
        }
        .cal-head-cell:last-child{border-right:none;}

        .cal-body {
            max-height:560px;
            overflow-y:auto;
        }

        .cal-row {
            display:grid;
            grid-template-columns:80px repeat(auto-fit,minmax(180px,1fr));
            border-bottom:1px solid #111827;
            min-height:54px;
        }
        .cal-row:last-child{border-bottom:none;}

        .cal-time {
            background:#020617;
            border-right:1px solid #111827;
            font-size:11px;
            color:#6b7280;
            padding:8px 10px;
        }

        .cal-cell {
            position:relative;
            padding:6px 8px;
            border-right:1px solid #111827;
        }
        .cal-cell:last-child{border-right:none;}

        .slot-available {
            font-size:11px;
            color:#374151;
            opacity:.6;
        }

        .slot-card {
            font-size:11px;
            background:#ecfeff1a;
            border-radius:9px;
            border:1px solid #38bdf8;
            padding:6px 8px;
        }
        .slot-name {
            font-weight:600;
            margin-bottom:2px;
        }
        .slot-meta {
            font-size:10px;
            color:#9ca3af;
        }

        /* PANELS UNDER CALENDAR (tabs) */
        .panel {
            margin-top:16px;
            border-radius:14px;
            background:#020617;
            border:1px solid #111827;
            padding:12px 14px;
            display:none;
        }
        .panel.active{display:block;}

        .panel-title{
            font-size:13px;
            font-weight:600;
            margin-bottom:6px;
        }
        .panel-sub{
            font-size:11px;
            color:#9ca3af;
            margin-bottom:8px;
        }

        .table-simple{
            width:100%;
            border-collapse:collapse;
            font-size:12px;
        }
        .table-simple th,
        .table-simple td{
            padding:6px 8px;
            border-bottom:1px solid #111827;
        }
        .table-simple th{
            text-align:left;
            font-size:11px;
            color:#9ca3af;
            font-weight:500;
        }
        /* Inactive barbers in calendar / dropdown */
        .barber-inactive-head {
            color: #6b7280;
            background: #020617;
            opacity: 0.55;
        }

        .barber-inactive-cell {
            background: rgba(15,23,42,.85);
        }

        .slot-unavailable {
            font-size: 11px;
            color: #4b5563;
            opacity: .8;
        }

        .barber-unavailable-option {
            color: #6b7280;
        }

        /* ALERTS */
        .alert {
            margin-bottom:10px;
            border-radius:10px;
            padding:7px 10px;
            font-size:12px;
        }
        .alert-success{background:#ecfdf3; color:#166534; border:1px solid #bbf7d0;}
        .alert-error{background:#fef2f2; color:#991b1b; border:1px solid #fecaca;}

        /* MODAL */
        .modal-backdrop{
            position:fixed;
            inset:0;
            background:rgba(15,23,42,0.75);
            display:none;
            align-items:center;
            justify-content:center;
            z-index:50;
        }
        .modal-backdrop.show{display:flex;}

        .modal-panel{
            width:430px;
            max-width:94%;
            background:#020617;
            border-radius:16px;
            border:1px solid #111827;
            box-shadow:0 26px 70px rgba(0,0,0,.9);
            padding:18px 20px 20px;
        }
        .modal-header{
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:8px;
        }
        .modal-header h2{
            margin:0;
            font-size:18px;
        }
        .x-btn{
            border-radius:999px;
            border:1px solid #1f2937;
            background:#020617;
            color:#e5e7eb;
            width:30px;
            height:30px;
            display:flex;
            align-items:center;
            justify-content:center;
            cursor:pointer;
        }
        .modal-body{
            display:flex;
            flex-direction:column;
            gap:9px;
            margin-top:4px;
        }
        .field-row{
            display:flex;
            gap:8px;
        }
        .field{
            flex:1;
            display:flex;
            flex-direction:column;
            gap:3px;
            font-size:12px;
        }
        .field label{
            color:#9ca3af;
        }
        .field input,
        .field select{
            border-radius:8px;
            border:1px solid #1f2937;
            padding:7px 9px;
            font-size:13px;
            background:#020617;
            color:#e5e7eb;
        }
        .modal-footer{
            margin-top:12px;
            display:flex;
            justify-content:flex-end;
            gap:8px;
        }
        .text-danger{
            color:#f97373;
            font-size:11px;
        }

        @media(max-width:960px){
            .sidebar-fixed{display:none;}
            .reservations-shell{
                margin-left:0;
                width:100%;
            }
        }
    </style>
</head>
<body>
<div class="app-layout">

    {{-- ================= FIXED SIDEBAR WITH NAVIGATION ================= --}}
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

    {{-- ================= RIGHT SIDE ================= --}}
    <div class="reservations-shell">

        {{-- TOPBAR --}}
        <header class="res-topbar">
            <div class="res-top-left">
                <div class="res-title">
                    Reservations
                    <span class="res-pill">Today’s schedule</span>
                </div>
                <div class="res-sub">
                    Full view of today’s appointments and barber assignments.
                </div>
            </div>

            <div class="res-top-right">
                <div class="res-tabs">
                    <button class="res-tab active" data-panel="panel-reservations">Reservations</button>
                    <button class="res-tab" data-panel="panel-barbers">Barbers</button>
                    <button class="res-tab" data-panel="panel-history">History</button>
                </div>

                <div class="top-chip">
                    <div class="top-avatar">
                        {{ strtoupper(mb_substr($admin->name ?? 'A',0,1)) }}
                    </div>
                    <span>{{ $admin->name ?? 'Super Admin' }}</span>
                </div>
            </div>
        </header>

        {{-- MAIN --}}
        <main class="res-main">

            {{-- ALERTS --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            {{-- TOOLBAR --}}
            <div class="toolbar-row">
                <div class="toolbar-left">
                    <button class="btn-ghost" id="prev-day">&lt;</button>
                    <span class="date-label" id="date-label">
                        {{ \Carbon\Carbon::parse($date)->format('D, M j, Y') }}
                    </span>
                    <button class="btn-ghost" id="next-day">&gt;</button>
                    <button class="btn-ghost" id="today-btn">Today</button>
                </div>

                <div>
                    <button class="btn-primary" id="open-modal-btn">
                        + Add Reservation
                    </button>
                </div>
            </div>

            {{-- CALENDAR --}}
            <section class="calendar-shell">
                <div class="cal-head-row">
                    <div class="cal-head-cell">Time</div>
                    @foreach($barbers as $barber)
                        <div class="cal-head-cell {{ $barber->status !== 'available' ? 'barber-inactive-head' : '' }}">
                            {{ $barber->name }}
                        </div>
                    @endforeach
                </div>

                <div class="cal-body">
                    @foreach($timeSlots as $slot)
                        <div class="cal-row">
                            <div class="cal-time">
                                {{ \Carbon\Carbon::createFromFormat('H:i',$slot)->format('g:i A') }}
                            </div>

                            @foreach($barbers as $barber)
                                @php
                                    // find reservation for this barber + slot, normalizing time
                                    $collection = $reservations->get($barber->id);
                                    $booking = $collection
                                        ? $collection->first(function ($res) use ($slot) {
                                            $t = $res->time instanceof \Carbon\Carbon
                                                ? $res->time->format('H:i')
                                                : substr($res->time, 0, 5);
                                            return $t === $slot;
                                        })
                                        : null;
                                @endphp

                                <div class="cal-cell {{ $barber->status !== 'available' ? 'barber-inactive-cell' : '' }}">
                                    @if($booking)
                                        <div class="slot-card">
                                            <div class="slot-name">
                                                {{ $booking->first_name }} {{ $booking->last_name }}
                                            </div>
                                            <div class="slot-meta">
                                                {{ $booking->contact_number }}
                                                @if($booking->address)
                                                    • {{ $booking->address }}
                                                @endif

                                                @if($booking->services && $booking->services->isNotEmpty())
                                                    <br>
                                                    <span style="color:#e5e7eb;">
                                                        {{ $booking->services->pluck('name')->join(', ') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        @if($barber->status === 'available')
                                            <span class="slot-available">Available</span>
                                        @else
                                            <span class="slot-unavailable">Unavailable</span>
                                        @endif
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- PANELS FOR TABS --}}
            <section id="panel-reservations" class="panel active">
                <div class="panel-title">Today’s Reservations</div>
                <div class="panel-sub">All bookings for {{ \Carbon\Carbon::parse($date)->format('F j, Y') }}.</div>

                <table class="table-simple">
                    <thead>
                    <tr>
                        <th>Time</th>
                        <th>Customer</th>
                        <th>Barber</th>
                        <th>Contact</th>
                        <th>Address</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($reservations->flatten()->sortBy('time') as $r)
                        @php
                            $timeStr = $r->time instanceof \Carbon\Carbon
                                ? $r->time->format('H:i')
                                : substr($r->time, 0, 5);
                        @endphp
                        <tr>
                            <td>{{ \Carbon\Carbon::createFromFormat('H:i', $timeStr)->format('g:i A') }}</td>
                            <td>{{ $r->first_name }} {{ $r->last_name }}</td>
                            <td>{{ $barbers->firstWhere('id',$r->barber_id)?->name }}</td>
                            <td>{{ $r->contact_number }}</td>
                            <td>{{ $r->address }}</td>
                        </tr>
                    @endforeach
                    @if($reservations->flatten()->isEmpty())
                        <tr>
                            <td colspan="5">No reservations yet for today.</td>
                        </tr>
                    @endif
                    </tbody>
                </table>
            </section>

            <section id="panel-barbers" class="panel">
                <div class="panel-title">Barber Load Today</div>
                <div class="panel-sub">How many appointments each barber has today.</div>

                <table class="table-simple">
                    <thead>
                    <tr>
                        <th>Barber</th>
                        <th># of Bookings</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($barbers as $barber)
                        <tr>
                            <td>{{ $barber->name }}</td>
                            <td>{{ optional($reservations->get($barber->id))->count() ?? 0 }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </section>

            <section id="panel-history" class="panel">
                <div class="panel-title">Today’s History</div>
                <div class="panel-sub">
                    Past and upcoming entries for today (ordered by time).
                </div>

                <table class="table-simple">
                    <thead>
                    <tr>
                        <th>Time</th>
                        <th>Customer</th>
                        <th>Barber</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php
                        $nowTime = now()->format('H:i');
                    @endphp
                    @foreach($reservations->flatten()->sortBy('time') as $r)
                        @php
                            $timeStr = $r->time instanceof \Carbon\Carbon
                                ? $r->time->format('H:i')
                                : substr($r->time, 0, 5);
                        @endphp
                        <tr>
                            <td>{{ \Carbon\Carbon::createFromFormat('H:i', $timeStr)->format('g:i A') }}</td>
                            <td>{{ $r->first_name }} {{ $r->last_name }}</td>
                            <td>{{ $barbers->firstWhere('id',$r->barber_id)?->name }}</td>
                            <td>
                                @if($timeStr < $nowTime)
                                    <span style="color:var(--success)">Finished / Past</span>
                                @else
                                    <span style="color:var(--warning)">Upcoming</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    @if($reservations->flatten()->isEmpty())
                        <tr><td colspan="4">Nothing scheduled yet.</td></tr>
                    @endif
                    </tbody>
                </table>
            </section>

        </main>
    </div>
</div>

{{-- =============== MODAL =============== --}}
<div class="modal-backdrop" id="reservation-modal">
    <div class="modal-panel">
        <div class="modal-header">
            <h2>New Reservation</h2>
            <button class="x-btn" id="close-modal-btn">✕</button>
        </div>

        <form method="POST" action="{{ route('admin.reservations.store') }}">
            @csrf
            <div class="modal-body">
                <div class="field-row">
                    <div class="field">
                        <label for="first_name">First Name</label>
                        <input id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                    </div>
                    <div class="field">
                        <label for="last_name">Last Name</label>
                        <input id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                    </div>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="contact_number">Contact Number</label>
                        <input id="contact_number" name="contact_number" value="{{ old('contact_number') }}" required>
                    </div>
                    <div class="field">
                        <label for="address">Address</label>
                        <input id="address" name="address" value="{{ old('address') }}">
                    </div>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="barber_id">Specific Barber</label>
                        <select id="barber_id" name="barber_id" required>
                            <option value="">Choose barber…</option>
                            @foreach($barbers as $barber)
                                <option value="{{ $barber->id }}"
                                        @if($barber->status !== 'available') disabled class="barber-unavailable-option" @endif>
                                    {{ $barber->name }}
                                    @if($barber->status !== 'available') (Inactive) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="date">Date</label>
                        <input type="date" id="date" name="date"
                               value="{{ old('date',$date) }}" required>
                    </div>
                </div>

                <div class="field">
                    <label for="time">Time</label>
                    <select id="time" name="time" required>
                        <option value="">Choose time…</option>
                        @foreach($timeSlots as $slot)
                            <option value="{{ $slot }}">
                                {{ \Carbon\Carbon::createFromFormat('H:i',$slot)->format('g:i A') }}
                            </option>
                        @endforeach
                    </select>
                    <div id="time-error" class="text-danger" style="display:none;">
                        This barber is already booked at that time.
                    </div>
                </div>

                <div class="field">
                    <label>Services</label>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;">
                        @foreach($services as $service)
                            <label style="font-size:11px;border-radius:999px;border:1px solid #1f2937;padding:4px 8px;display:inline-flex;align-items:center;gap:4px;cursor:pointer;">
                                <input type="checkbox"
                                       name="service_ids[]"
                                       value="{{ $service->id }}"
                                       style="accent-color:#3b82f6;">
                                <span>
                                    {{ $service->name }}
                                    <span style="color:#9ca3af;">
                                        • ₱{{ number_format($service->price, 2) }}
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('service_ids')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-ghost" id="cancel-modal-btn">Cancel</button>
                <button type="submit" class="btn-primary" id="submit-btn">Save</button>
            </div>
        </form>
    </div>
</div>

@php
    // Flatten reservations for JS and make them simple arrays with normalized time
    $flatReservations = $reservations
        ->flatten()
        ->map(function ($r) {
            $timeStr = $r->time instanceof \Carbon\Carbon
                ? $r->time->format('H:i')
                : substr($r->time, 0, 5);

            $dateStr = $r->date instanceof \Carbon\Carbon
                ? $r->date->format('Y-m-d')
                : \Carbon\Carbon::parse($r->date)->format('Y-m-d');

            return [
                'barber_id' => $r->barber_id,
                'date'      => $dateStr,
                'time'      => $timeStr, // "HH:MM"
            ];
        })
        ->values();
@endphp

<script>
    // ===== Tabs =====
    document.querySelectorAll('.res-tab').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.res-tab').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));

            btn.classList.add('active');
            const panelId = btn.dataset.panel;
            document.getElementById(panelId).classList.add('active');
        });
    });

    // ===== Modal open/close =====
    const modal = document.getElementById('reservation-modal');
    const openModalBtn = document.getElementById('open-modal-btn');
    const closeModalBtn = document.getElementById('close-modal-btn');
    const cancelModalBtn = document.getElementById('cancel-modal-btn');

    const timeError = document.getElementById('time-error');
    const submitBtn = document.getElementById('submit-btn');
    const timeSelect = document.getElementById('time');

    function openModal(){
        modal.classList.add('show');
        if (timeError) timeError.style.display = 'none';
        if (submitBtn) submitBtn.disabled = false;
        if (timeSelect) timeSelect.value = '';
        refreshTimeOptions();
    }
    function closeModal(){ modal.classList.remove('show'); }

    if(openModalBtn) openModalBtn.addEventListener('click', openModal);
    if(closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
    if(cancelModalBtn) cancelModalBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', e => {
        if(e.target === modal) closeModal();
    });

    // ===== Date navigation (today / prev / next) =====
    const baseDate = new Date('{{ $date }}');
    const prevBtn = document.getElementById('prev-day');
    const nextBtn = document.getElementById('next-day');
    const todayBtn = document.getElementById('today-btn');

    function goToDate(d) {
        const y = d.getFullYear();
        const m = String(d.getMonth()+1).padStart(2,'0');
        const day = String(d.getDate()).padStart(2,'0');
        window.location.href = "{{ route('admin.reservations.index') }}?date=" + `${y}-${m}-${day}`;
    }

    if(prevBtn) prevBtn.addEventListener('click', () => {
        const d = new Date(baseDate);
        d.setDate(d.getDate()-1);
        goToDate(d);
    });
    if(nextBtn) nextBtn.addEventListener('click', () => {
        const d = new Date(baseDate);
        d.setDate(d.getDate()+1);
        goToDate(d);
    });
    if(todayBtn) todayBtn.addEventListener('click', () => goToDate(new Date()));

    // ===== Frontend double-booking: disable booked slots in dropdown =====
    const taken = @json($flatReservations);

    const barberSelect = document.getElementById('barber_id');
    const dateInput   = document.getElementById('date');

    function refreshTimeOptions() {
        if (!barberSelect || !dateInput || !timeSelect) return;

        const barberId = barberSelect.value;
        const dateVal  = dateInput.value;

        // reset all options
        Array.from(timeSelect.options).forEach(opt => {
            if (!opt.value) return; // skip placeholder
            opt.disabled = false;
            if (!opt.dataset.label) {
                opt.dataset.label = opt.textContent;
            } else {
                opt.textContent = opt.dataset.label;
            }
        });

        if (timeError) timeError.style.display = 'none';
        if (submitBtn) submitBtn.disabled = false;

        if (!barberId || !dateVal) return;

        // disable slots already taken for this barber + date
        taken.forEach(r => {
            if (String(r.barber_id) === String(barberId) && r.date === dateVal) {
                const opt = Array.from(timeSelect.options).find(o => o.value === r.time);
                if (opt) {
                    opt.disabled = true;
                    if (!opt.dataset.label) opt.dataset.label = opt.textContent;
                    opt.textContent = opt.dataset.label + ' (Booked)';
                }
            }
        });

        // if currently selected is now disabled, show warning
        const selectedVal = timeSelect.value;
        if (selectedVal) {
            const selectedOpt = Array.from(timeSelect.options).find(o => o.value === selectedVal);
            if (selectedOpt && selectedOpt.disabled) {
                if (timeError) timeError.textContent = 'This barber is already booked at that time.';
                if (timeError) timeError.style.display = 'block';
                if (submitBtn) submitBtn.disabled = true;
            }
        }
    }

    if (barberSelect) barberSelect.addEventListener('change', () => {
        if (timeSelect) timeSelect.value = '';
        refreshTimeOptions();
    });
    if (dateInput) dateInput.addEventListener('change', () => {
        if (timeSelect) timeSelect.value = '';
        refreshTimeOptions();
    });
    if (timeSelect) timeSelect.addEventListener('change', refreshTimeOptions);

    // initial state (for when form redisplays with errors)
    window.addEventListener('DOMContentLoaded', refreshTimeOptions);
</script>
</body>
</html>
