@extends('admin.layout')

@section('title', 'Reports')
@section('page_title', 'Reports')

@section('extra_css')
<style>
    .report-panel {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .filters {
        background: #0f1116;
        padding: 16px;
        border-radius: 8px;
        border: 1px solid #222;
    }

    .filters form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        align-items: end;
    }

    .filters label {
        display: flex;
        flex-direction: column;
        font-size: 12px;
        color: #97a2c0;
    }

    .filters input,
    .filters select {
        margin-top: 6px;
        padding: 8px 10px;
        border-radius: 6px;
        border: 1px solid #333;
        background: #141821;
        color: #fff;
    }

    .filters button,
    .filters .reset-link {
        padding: 10px 14px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-weight: 600;
    }

    .filters .actions {
        display: flex;
        gap: 8px;
    }

    .filters button {
        background: #2563eb;
        color: #fff;
    }

    .filters .reset-link {
        background: transparent;
        border: 1px solid #444;
        color: #9ca3af;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .summary-card {
        padding: 20px;
        background: #101214;
        border-radius: 8px;
        border: 1px solid #222;
    }

    .summary-card h3 {
        margin-bottom: 4px;
        font-size: 16px;
        color: #96d3ff;
    }

    .summary-card .amount {
        font-size: 26px;
        font-weight: bold;
        margin-bottom: 4px;
    }

    .table-card {
        background: #0f1116;
        border-radius: 8px;
        border: 1px solid #222;
        padding: 16px;
    }

    .table-card h4 {
        margin-bottom: 12px;
        font-size: 15px;
        color: #fefefe;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    table thead th {
        font-weight: 600;
        text-align: left;
        padding: 10px 8px;
        border-bottom: 1px solid #2f2f2f;
        color: #9ca3af;
    }

    table tbody td {
        padding: 10px 8px;
        border-bottom: 1px solid #1f1f1f;
    }

    table tbody tr:last-child td {
        border-bottom: none;
    }

    .empty-state {
        padding: 14px;
        text-align: center;
        color: #9ca3af;
    }
</style>
@endsection

@section('content')
    <div class="report-panel">

        {{-- Filters --}}
        <div class="filters">
            <form method="GET" action="{{ route('admin.reports.transactions') }}">
                <label>
                    Date From
                    <input type="date" name="date_from" value="{{ $filters['date_from'] }}">
                </label>

                <label>
                    Date To
                    <input type="date" name="date_to" value="{{ $filters['date_to'] }}">
                </label>

                <label>
                    Service
                    <select name="service_id">
                        <option value="">All services</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" {{ $filters['service_id'] == $service->id ? 'selected' : '' }}>
                                {{ $service->name }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Barber
                    <select name="barber_id">
                        <option value="">All barbers</option>
                        @foreach($barbers as $barber)
                            <option value="{{ $barber->id }}" {{ $filters['barber_id'] == $barber->id ? 'selected' : '' }}>
                                {{ $barber->name }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <div class="actions">
                    <button type="submit">Filter</button>
                    <a href="{{ route('admin.reports.transactions') }}" class="reset-link">Reset</a>
                </div>
            </form>
        </div>

        {{-- Total Sales --}}
        <div class="summary-card">
            <h3>Total Sales</h3>
            <div class="amount">₱{{ number_format($totalSales, 2) }}</div>
            <small>Date range: {{ $filters['date_from'] }} — {{ $filters['date_to'] }}</small>
        </div>

        {{-- Walk-in Transactions --}}
        <div class="table-card">
            <h4>Walk-in Transactions ({{ $walkins->count() }})</h4>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Barber</th>
                        <th>Services</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Method</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($walkins as $order)
                    <tr>
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->barber?->name ?? 'Unassigned' }}</td>
                        <td>{{ $order->items->pluck('service_name')->unique()->join(', ') ?: '—' }}</td>
                        <td>₱{{ number_format($order->total, 2) }}</td>
                        <td>{{ ucfirst($order->status) }}</td>
                        <td>{{ $order->payment_method ? ucfirst($order->payment_method) : 'Pending' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">No walk-in transactions found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Reservation Transactions --}}
        <div class="table-card">
            <h4>Reservation Transactions ({{ $reservations->count() }})</h4>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Barber</th>
                        <th>Reservation</th>
                        <th>Services</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($reservations as $order)
                    <tr>
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->barber?->name ?? 'Unassigned' }}</td>
                        <td>#{{ $order->reservation?->id ?? '—' }}</td>
                        <td>{{ $order->items->pluck('service_name')->unique()->join(', ') ?: '—' }}</td>
                        <td>₱{{ number_format($order->total, 2) }}</td>
                        <td>{{ ucfirst($order->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">No reservation transactions found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection
