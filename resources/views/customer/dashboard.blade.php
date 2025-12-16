<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>
    <style>
        :root {
            --bg: #020617;
            --panel: #0b1323;
            --border: #1f2937;
            --text: #f8fafc;
            --muted: #94a3b8;
            --accent: #f97316;
            --accent-strong: #d97706;
            --success: #22c55e;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, 'Segoe UI', sans-serif;
            background: radial-gradient(circle at top, #111827, #020617 60%);
            color: var(--text);
        }

        .page {
            min-height: 100vh;
            padding: 24px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .hero {
            margin-bottom: 20px;
            padding: 24px;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.45);
        }

        .hero h1 {
            margin: 0;
            font-size: 28px;
        }

        .hero p {
            margin-top: 8px;
            color: var(--muted);
            font-size: 14px;
        }

        .alert {
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 16px;
            border: 1px solid transparent;
            font-size: 14px;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.15);
            border-color: rgba(34, 197, 94, 0.4);
        }

        .alert-error {
            background: rgba(244, 63, 94, 0.2);
            border-color: rgba(239, 68, 68, 0.5);
        }

        .grid {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 16px;
        }

        .panel h2 {
            margin: 0 0 10px;
            font-size: 18px;
            letter-spacing: 0.03em;
        }

        .panel small {
            color: var(--muted);
        }

        .reservation-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .reservation-card {
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 12px 14px;
            background: rgba(255, 255, 255, 0.02);
        }

        .reservation-card header {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .reservation-card ul {
            padding-left: 18px;
            margin: 0;
            font-size: 13px;
            color: var(--muted);
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        label {
            font-size: 13px;
            color: var(--muted);
        }

        input,
        select {
            width: 100%;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #0b152c;
            color: var(--text);
            font-size: 14px;
        }

        button {
            border: none;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            cursor: pointer;
            background: linear-gradient(135deg, var(--accent), var(--accent-strong));
            color: #fff;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 10px;
        }

        .service-chip {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 8px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.02);
        }

        .service-chip input {
            width: auto;
        }

        .helper {
            font-size: 12px;
            color: var(--muted);
        }

        .past-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .empty-state {
            padding: 12px;
            border-radius: 10px;
            border: 1px dashed rgba(255, 255, 255, 0.25);
            text-align: center;
            color: var(--muted);
        }

        .customer-shell {
            display: flex;
            min-height: 100vh;
            background: var(--bg);
        }

        .customer-sidebar {
            width: 220px;
            background: #050913;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
            gap: 22px;
            position: sticky;
            top: 0;
            align-self: flex-start;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f97316, #dc2626);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #fff;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .sidebar-link {
            display: block;
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--text);
            text-decoration: none;
            font-size: 14px;
            border: 1px solid transparent;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .sidebar-link.active {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .sidebar-link:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }

        .sidebar-logout {
            margin-top: auto;
            border: none;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 14px;
            cursor: pointer;
            background: linear-gradient(135deg, #ef4444, #b91c1c);
            color: #fff;
            width: 100%;
        }

        .customer-content {
            flex: 1;
            padding: 32px;
            overflow: auto;
        }

        .dashboard-section {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 20px;
        }

        .alerts {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .content-section {
            display: block;
        }

        .content-section.hidden {
            display: none;
        }

        .dashboard-panels {
            margin-top: 20px;
            display: grid;
            gap: 20px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }

        .dashboard-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-height: 200px;
        }

        .dashboard-card h3 {
            margin: 0;
            font-size: 16px;
        }

        .dashboard-detail {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .barber-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .barber-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
        }

        .badge-pill {
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 12px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .badge-available {
            color: #22c55e;
            border-color: rgba(34, 197, 94, 0.6);
        }

        .transaction-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .transaction-list li {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding-bottom: 8px;
        }

        .transaction-meta {
            text-align: right;
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 13px;
            color: #94a3b8;
        }

        .history-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 16px;
        }

        .history-grid h3 {
            margin-top: 0;
        }

        .history-grid > div {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            padding: 16px;
            min-height: 260px;
        }

        .field-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .field-row > div {
            flex: 1;
            min-width: 180px;
        }

        .settings-grid {
            margin-top: 14px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
        }

        .settings-label {
            font-size: 12px;
            color: var(--muted);
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .settings-value {
            font-size: 16px;
            margin: 0;
        }

        .settings-form {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-top: 16px;
        }

        .settings-fields,
        .settings-password {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
        }

        .settings-form label {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 13px;
            color: var(--muted);
        }

        @media (max-width: 960px) {
            .customer-shell {
                flex-direction: column;
            }

            .customer-sidebar {
                width: auto;
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            }

            .sidebar-nav {
                flex-direction: row;
                gap: 10px;
                flex-wrap: wrap;
            }

            .sidebar-logout {
                width: auto;
                padding: 8px 12px;
            }
        }

        @media (max-width: 600px) {
            .hero {
                padding: 18px;
            }
        }
    </style>
</head>
<body>
@php
    $customer = auth()->user();
    $customerName = trim((string) ($customer->first_name ?? '') . ' ' . ($customer->last_name ?? ''));
    if (! $customerName) {
        $customerName = $customer->name ?? $customer->username ?? 'Customer';
    }
    $customerEmail = $customer->email ?? 'N/A';
    $customerUsername = $customer->username ?? 'N/A';
@endphp

<div class="customer-shell">
    <aside class="customer-sidebar">
        <div class="sidebar-brand">
            <div class="brand-circle">E</div>
            <div>
                <strong>Exclusivo</strong>
                <small>Customer</small>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a href="#dashboard" class="sidebar-link" data-target="dashboard">Dashboard</a>
            <a href="#reservation" class="sidebar-link" data-target="reservation">Reservation</a>
            <a href="#history" class="sidebar-link" data-target="history">History</a>
            <a href="#settings" class="sidebar-link" data-target="settings">Settings</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-logout">Log out</button>
        </form>
    </aside>

    <main id="customer-content" class="customer-content">
        <div class="page">
            <section id="dashboard" class="dashboard-section content-section">
                <div class="hero">
                    <h1>Welcome back, {{ $customerName }}.</h1>
                    <p>Book your favorite barber, see upcoming visits, and manage your reservations without needing the admin portal.</p>
                </div>

                <div class="alerts">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-error">{{ $errors->first() }}</div>
                    @endif
                </div>

                <div class="dashboard-grid">
                    <article class="dashboard-card">
                        <h3>Personal Information</h3>
                        <div class="dashboard-detail">
                            <span>Full name</span>
                            <strong>{{ $customerName }}</strong>
                        </div>
                        <div class="dashboard-detail">
                            <span>Username</span>
                            <strong>{{ $customerUsername }}</strong>
                        </div>
                        <div class="dashboard-detail">
                            <span>Email</span>
                            <strong>{{ $customerEmail }}</strong>
                        </div>
                    </article>
                    <article class="dashboard-card">
                        <h3>Available Barbers</h3>
                        <p class="helper">Currently accepting appointments ({{ $barbers->count() }})</p>
                        <ul class="barber-list">
                            @forelse($barbers as $barber)
                                <li>
                                    <span>{{ $barber->name }}</span>
                                    <span class="badge-pill badge-available">Available</span>
                                </li>
                            @empty
                                <li class="empty-state">No barbers available right now.</li>
                            @endforelse
                        </ul>
                    </article>
                    <article class="dashboard-card">
                        <h3>Recent Transactions</h3>
                        @if($recentTransactions->isEmpty())
                            <div class="empty-state">No transactions recorded yet.</div>
                        @else
                            <ul class="transaction-list">
                                @foreach($recentTransactions as $transaction)
                                    <li>
                                        <div>
                                            <strong>{{ trim(($transaction->reservation?->first_name ?? '') . ' ' . ($transaction->reservation?->last_name ?? '')) ?: ($transaction->customer_name ?? 'Customer') }}</strong>
                                            <span>{{ $transaction->barber?->name ? 'with ' . $transaction->barber->name : 'Barber TBD' }}</span>
                                        </div>
                                        <div class="transaction-meta">
                                            <span>{{ $transaction->paid_at?->format('M j, g:i A') ?? 'Pending' }}</span>
                                            <strong>???{{ number_format($transaction->total ?? 0, 2) }}</strong>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </article>
                </div>
                <div class="dashboard-panels">
                    <section class="panel">
                        <h2>Upcoming Reservations</h2>
                        <small>Any confirmed visits you created with this account.</small>
                        @if($upcomingReservations->isEmpty())
                            <div class="empty-state">You have no upcoming reservations yet.</div>
                        @else
                            <div class="reservation-list">
                                @foreach($upcomingReservations as $reservation)
                                    <article class="reservation-card">
                                        <header>
                                            <strong>{{ \Carbon\Carbon::parse($reservation->date)->format('M j, Y') }}</strong>
                                            <span>{{ \Carbon\Carbon::parse($reservation->time)->format('g:i A') }}</span>
                                        </header>
                                        <p>
                                            Barber: <strong>{{ $reservation->barber->name ?? 'TBD' }}</strong>
                                            <br>
                                            Status: <span>{{ ucfirst($reservation->status) }}</span>
                                        </p>
                                        <ul>
                                            <li>Contact: {{ $reservation->contact_number }}</li>
                                            @if($reservation->address)
                                                <li>{{ $reservation->address }}</li>
                                            @endif
                                            @if($reservation->services->isNotEmpty())
                                                <li>Services: {{ $reservation->services->pluck('name')->join(', ') }}</li>
                                            @endif
                                        </ul>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </section>
                </div>
            </section>
            <section id="reservation" class="content-section panel hidden">
                <h2>Book a slot</h2>
                <small>Pick a barber, date, time, and services. We'll handle the rest.</small>
                <form method="POST" action="{{ route('customer.reservations.store') }}">
                    @csrf
                    <label for="contact_number">Phone number</label>
                    <input id="contact_number" name="contact_number" value="{{ old('contact_number') }}" placeholder="e.g. 0917-000-0000" required>

                    <label for="address">Address (optional)</label>
                    <input id="address" name="address" value="{{ old('address') }}" placeholder="Home or work address">

                    <label for="barber_id">Barber</label>
                    <select id="barber_id" name="barber_id" required>
                        <option value="">Choose barber</option>
                        @foreach($barbers as $barber)
                            <option value="{{ $barber->id }}" {{ old('barber_id') == $barber->id ? 'selected' : '' }}>
                                {{ $barber->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="field-row">
                        <div>
                            <label for="date">Date</label>
                            <input type="date" id="date" name="date" value="{{ old('date', today()->toDateString()) }}" required>
                        </div>
                        <div>
                            <label for="time">Time</label>
                            <select id="time" name="time" required>
                                <option value="">Select time</option>
                                @foreach($timeSlots as $slot)
                                    <option value="{{ $slot }}" {{ old('time') == $slot ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::createFromFormat('H:i', $slot)->format('g:i A') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('time')
                                <span class="helper" style="color:#fda4af;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <div style="margin-bottom:6px;">Services</div>
                        <div class="services-grid">
                            @foreach($services as $service)
                                <label class="service-chip">
                                    <input type="checkbox" name="service_ids[]" value="{{ $service->id }}" {{ in_array($service->id, old('service_ids', [])) ? 'checked' : '' }}>
                                    <span>
                                        <strong>{{ $service->name }}</strong>
                                        <br>
                                        <small>&#8369;{{ number_format($service->price, 2) }}</small>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('service_ids')
                            <span class="helper" style="color:#fda4af;">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit">Save reservation</button>
                </form>
            </section>

            <section id="history" class="content-section panel hidden" style="margin-top:20px;">
                <h2>Past bookings</h2>
                <small>Keep track of what you've already booked.</small>
                <div class="history-grid">
                    <div>
                        <h3>Reservation History</h3>
                        @if($pastReservations->isEmpty())
                            <div class="empty-state">No recorded history yet.</div>
                        @else
                            <div class="past-list">
                                @foreach($pastReservations as $reservation)
                                    <article class="reservation-card">
                                        <header>
                                            <strong>{{ \Carbon\Carbon::parse($reservation->date)->format('M j, Y') }}</strong>
                                            <span>{{ \Carbon\Carbon::parse($reservation->time)->format('g:i A') }}</span>
                                        </header>
                                        <p>Barber: {{ $reservation->barber->name ?? 'N/A' }}</p>
                                        <p class="helper">Services: {{ $reservation->services->pluck('name')->join(', ') ?: 'N/A' }}</p>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div>
                        <h3>Transaction History</h3>
                        @if($transactionHistory->isEmpty())
                            <div class="empty-state">No transactions yet.</div>
                        @else
                            <ul class="transaction-list">
                                @foreach($transactionHistory as $transaction)
                                    <li>
                                        <div>
                                            <strong>{{ trim(($transaction->reservation?->first_name ?? '') . ' ' . ($transaction->reservation?->last_name ?? '')) ?: ($transaction->customer_name ?? 'Customer') }}</strong>
                                            <span>{{ $transaction->barber?->name ? 'with ' . $transaction->barber->name : 'Barber TBD' }}</span>
                                        </div>
                                        <div class="transaction-meta">
                                            <span>{{ $transaction->paid_at?->format('M j, g:i A') ?? 'Pending' }}</span>
                                            <strong>???{{ number_format($transaction->total ?? 0, 2) }}</strong>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </section>

            <section id="settings" class="content-section panel hidden" style="margin-top:20px;">
                <h2>Settings</h2>
                <small>Update your profile and password.</small>
                <form method="POST" action="{{ route('customer.settings.update') }}" class="settings-form">
                    @csrf
                    <div class="settings-fields">
                        <label>
                            First Name
                            <input type="text" name="first_name" value="{{ old('first_name', $customer->first_name) }}">
                            @error('first_name')
                                <span class="helper" style="color:#fda4af;">{{ $message }}</span>
                            @enderror
                        </label>
                        <label>
                            Last Name
                            <input type="text" name="last_name" value="{{ old('last_name', $customer->last_name) }}">
                            @error('last_name')
                                <span class="helper" style="color:#fda4af;">{{ $message }}</span>
                            @enderror
                        </label>
                        <label>
                            Username
                            <input type="text" name="username" value="{{ old('username', $customer->username) }}">
                            @error('username')
                                <span class="helper" style="color:#fda4af;">{{ $message }}</span>
                            @enderror
                        </label>
                        <label>
                            Email
                            <input type="email" name="email" value="{{ old('email', $customer->email) }}">
                            @error('email')
                                <span class="helper" style="color:#fda4af;">{{ $message }}</span>
                            @enderror
                        </label>
                    </div>
                    <div class="settings-password">
                        <label>
                            New Password
                            <input type="password" name="password" placeholder="Leave blank to keep current password">
                            @error('password')
                                <span class="helper" style="color:#fda4af;">{{ $message }}</span>
                            @enderror
                        </label>
                        <label>
                            Confirm Password
                            <input type="password" name="password_confirmation">
                        </label>
                    </div>
                    <button type="submit">Save changes</button>
                </form>
            </section>
        </div>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sections = document.querySelectorAll('.content-section');
            const links = document.querySelectorAll('.sidebar-link[data-target]');
            const contentContainer = document.getElementById('customer-content');

            const showSection = (id) => {
                let matched = false;
                sections.forEach(section => {
                    const isActive = section.id === id;
                    section.classList.toggle('hidden', !isActive);
                    matched = matched || isActive;
                });
                links.forEach(link => {
                    link.classList.toggle('active', link.dataset.target === id);
                });
                if (matched && window.history.replaceState) {
                    window.history.replaceState(null, '', `#${id}`);
                }
                return matched;
            };

            const startingSection = window.location.hash.replace('#', '') || 'dashboard';
            if (!showSection(startingSection)) {
                showSection('dashboard');
            }

            links.forEach(link => {
                link.addEventListener('click', event => {
                    event.preventDefault();
                    const target = link.dataset.target;
                    if (!target) {
                        return;
                    }
                    if (showSection(target) && contentContainer) {
                        contentContainer.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                });
            });
        });
    </script>
</div>
</body>
</html>
