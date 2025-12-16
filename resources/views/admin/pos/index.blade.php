@extends('admin.layout')

@section('title', 'POS')

@section('extra_css')
    <style>
        :root {
            --panel-bg: #111827;
            --card-bg: #141b2c;
            --border: #1f2937;
            --accent: #2563eb;
            --accent-strong: #4f46e5;
            --muted: #9ca3af;
        }

        .pos-page {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .pos-header {
            background: var(--panel-bg);
            border-radius: 16px;
            border: 1px solid var(--border);
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pos-header h1 {
            margin: 0;
            font-size: 20px;
        }

        .pos-header small {
            color: var(--muted);
            font-size: 12px;
        }

        .pos-header-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn {
            border-radius: 999px;
            border: none;
            padding: 8px 16px;
            font-size: 12px;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
        }

        .btn-secondary {
            border: 1px solid var(--border);
            background: transparent;
            color: #fff;
        }

        .pos-main-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 16px;
        }

        .pos-column {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .pos-panel {
            background: rgba(8, 14, 28, 0.9);
            border-radius: 16px;
            border: 1px solid var(--border);
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .pos-panel h3 {
            margin: 0;
            font-size: 15px;
        }

        .card-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-height: 420px;
            overflow-y: auto;
        }

        .pos-card {
            background: var(--card-bg);
            border-radius: 12px;
            border: 1px solid var(--border);
            padding: 12px 14px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .pos-card header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .identity strong {
            font-size: 14px;
        }

        .identity span,
        .meta span {
            font-size: 11px;
            color: var(--muted);
        }

        .services {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .chip {
            font-size: 11px;
            padding: 3px 8px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.04);
        }

        .pos-card-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap;
        }

        .pos-card-actions button {
            padding: 6px 10px;
            border-radius: 8px;
            border: 1px solid transparent;
            font-size: 12px;
            cursor: pointer;
        }

        .btn-start {
            border-color: var(--accent);
            background: rgba(37, 99, 235, 0.1);
            color: #fff;
        }

        .btn-complete,
        .btn-pay {
            background: var(--accent-strong);
            color: #fff;
        }

        .badge {
            font-size: 10px;
            padding: 3px 6px;
            border-radius: 999px;
            border: 1px solid rgba(59, 130, 246, 0.4);
            color: #93c5fd;
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(8, 12, 20, 0.85);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 90;
        }

        .modal-panel {
            background: var(--panel-bg);
            border-radius: 16px;
            border: 1px solid var(--border);
            padding: 18px;
            width: min(100%, 480px);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .modal-close {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: transparent;
            color: #fff;
            cursor: pointer;
            font-size: 16px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 10px;
        }

        .form-control,
        .form-control select,
        .form-control input {
            width: 100%;
            padding: 8px 10px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.04);
            color: #fff;
            font-size: 13px;
        }

        .service-checkbox {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .payment-details {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .payment-details .row {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: var(--muted);
        }

        .payment-details input {
            border-radius: 8px;
        }

        .hidden {
            display: none !important;
        }

        @media (max-width: 768px) {
            .pos-main-grid {
                grid-template-columns: 1fr;
            }

            .pos-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
@endsection

@section('page_title')
    POINT OF SALE
@endsection

@section('content')
    <div class="pos-page">
        <div class="pos-header">
            <div>
                <h1>Point of Sale</h1>
                <small>Manage walk-ins, reservations, and payments without leaving this screen.</small>
            </div>
            <div class="pos-header-actions">
                <button class="btn btn-secondary" id="btn-refresh-queues" type="button">Refresh</button>
                <button class="btn btn-primary" id="btn-open-walkin-modal" type="button">Add Walk-In</button>
            </div>
        </div>

        <div class="pos-main-grid">
            <div class="pos-column">
                <section class="pos-panel">
                    <h3>Waiting Walk-Ins</h3>
                    <div class="card-list" id="walkin-waiting-list">
                        @forelse($walkinWaiting as $order)
                            <article class="pos-card" data-order-id="{{ $order->id }}"
                                     data-service="{{ $order->items->pluck('service_name')->join(', ') }}"
                                     data-price="{{ $order->total ?? $order->subtotal }}"
                                     data-name="{{ $order->customer_name }}"
                                     data-phone="{{ $order->customer_phone }}"
                                     data-barber-name="{{ optional($order->barber)->name ?: 'Unassigned' }}">
                                <header>
                                    <div class="identity">
                                        <strong>{{ $order->customer_name }}</strong>
                                        <span>{{ $order->customer_phone }}</span>
                                    </div>
                                    <span class="badge">Walk-in</span>
                                </header>
                                <div class="services">
                                    @foreach($order->items as $item)
                                        <span class="chip">{{ $item->service_name }} &#8369;{{ number_format($item->price, 2) }}</span>
                                    @endforeach
                                </div>
                                <div class="meta">
                                    <span>Subtotal: &#8369;{{ number_format($order->total ?? $order->subtotal, 2) }}</span>
                                    <span>{{ optional($order->barber)->name ? 'Barber: ' . $order->barber->name : 'No barber yet' }}</span>
                                </div>
                                <div class="pos-card-actions">
                                    <button type="button" class="btn btn-start" data-action="start">Start Service</button>
                                </div>
                            </article>
                        @empty
                            <div class="muted">No walk-ins waiting at the moment.</div>
                        @endforelse
                    </div>
                </section>

                <section class="pos-panel">
                    <h3>Scheduled Reservations</h3>
                    <div class="card-list" id="scheduled-reservations-list">
                        @forelse($scheduledReservations as $reservation)
                            <article class="pos-card" data-reservation-id="{{ $reservation->id }}"
                                     data-service="{{ $reservation->services->pluck('name')->join(', ') }}"
                                     data-barber-name="{{ optional($reservation->barber)->name ?: 'Unassigned' }}"
                                     data-price="{{ $reservation->total ?? $reservation->services->sum('price') ?? 0 }}"
                                     data-name="{{ $reservation->first_name }} {{ $reservation->last_name }}"
                                     data-phone="{{ $reservation->contact_number }}">
                                <header>
                                    <div class="identity">
                                        <strong>{{ $reservation->first_name }} {{ $reservation->last_name }}</strong>
                                        <span>{{ $reservation->time->format('g:i A') ?? $reservation->time }}</span>
                                    </div>
                                    <span class="badge">Reservation</span>
                                </header>
                                <div class="services">
                                    @foreach($reservation->services as $service)
                                        <span class="chip">{{ $service->name }} &#8369;{{ number_format($service->price, 2) }}</span>
                                    @endforeach
                                </div>
                                <div class="meta">
                                    <span>Date: {{ \Carbon\Carbon::parse($reservation->date)->format('M d, Y') }}</span>
                                    <span>Barber: {{ optional($reservation->barber)->name ?: 'TBD' }}</span>
                                </div>
                                <div class="pos-card-actions">
                                    <button type="button" class="btn btn-start" data-action="start">Check In</button>
                                </div>
                            </article>
                        @empty
                            <div class="muted">No reservations scheduled today.</div>
                        @endforelse
                    </div>
                </section>
            </div>
            <div class="pos-column">
                <section class="pos-panel">
                    <h3>In Progress</h3>
                    <div class="card-list" id="in-progress-list">
                        @forelse($walkinInProgress as $order)
                            <article class="pos-card" data-order-id="{{ $order->id }}"
                                     data-service="{{ $order->items->pluck('service_name')->join(', ') }}"
                                     data-price="{{ $order->total ?? $order->subtotal }}"
                                     data-name="{{ $order->customer_name }}"
                                     data-phone="{{ $order->customer_phone }}"
                                     data-barber-name="{{ optional($order->barber)->name ?: 'Unassigned' }}">
                                <header>
                                    <div class="identity">
                                        <strong>{{ $order->customer_name }}</strong>
                                        <span>{{ $order->customer_phone }}</span>
                                    </div>
                                    <span class="badge">Walk-in</span>
                                </header>
                                <div class="services">
                                    @foreach($order->items as $item)
                                        <span class="chip">{{ $item->service_name }} &#8369;{{ number_format($item->price, 2) }}</span>
                                    @endforeach
                                </div>
                                <div class="meta">
                                    <span>Barber: {{ optional($order->barber)->name ?: 'Unassigned' }}</span>
                                    <span>Subtotal: &#8369;{{ number_format($order->total ?? $order->subtotal, 2) }}</span>
                                </div>
                                <div class="pos-card-actions">
                                    <button type="button" class="btn btn-complete" data-action="complete">Complete Service</button>
                                </div>
                            </article>
                        @empty
                            <div class="muted">No walk-ins currently in service.</div>
                        @endforelse

                        @forelse($inProgressReservations as $order)
                            <article class="pos-card" data-order-id="{{ $order->id }}"
                                     data-service="{{ $order->items->pluck('service_name')->join(', ') }}"
                                     data-price="{{ $order->total ?? $order->subtotal }}"
                                     data-name="{{ $order->customer_name }}"
                                     data-phone="{{ $order->customer_phone }}"
                                     data-barber-name="{{ optional($order->barber)->name ?: 'Unassigned' }}">
                                <header>
                                    <div class="identity">
                                        <strong>{{ $order->customer_name }}</strong>
                                        <span>Reservation #{{ $order->reservation_id }}</span>
                                    </div>
                                    <span class="badge">Reservation</span>
                                </header>
                                <div class="services">
                                    @foreach($order->items as $item)
                                        <span class="chip">{{ $item->service_name }} &#8369;{{ number_format($item->price, 2) }}</span>
                                    @endforeach
                                </div>
                                <div class="meta">
                                    <span>Barber: {{ optional($order->barber)->name ?: 'Unassigned' }}</span>
                                    <span>Subtotal: &#8369;{{ number_format($order->total ?? $order->subtotal, 2) }}</span>
                                </div>
                                <div class="pos-card-actions">
                                    <button type="button" class="btn btn-complete" data-action="complete">Complete Service</button>
                                </div>
                            </article>
                        @empty
                            <div class="muted">No reservations currently in service.</div>
                        @endforelse
                    </div>
                </section>

                <section class="pos-panel">
                    <h3>Ready for Payment</h3>
                    <div class="card-list" id="completed-list">
                        @forelse($completedForPayment as $order)
                            <article class="pos-card" data-order-id="{{ $order->id }}"
                                     data-service="{{ $order->items->pluck('service_name')->join(', ') }}"
                                     data-price="{{ $order->total ?? $order->subtotal }}"
                                     data-name="{{ $order->customer_name }}"
                                     data-phone="{{ $order->customer_phone }}"
                                     data-barber-name="{{ optional($order->barber)->name ?: 'Unassigned' }}">
                                <header>
                                    <div class="identity">
                                        <strong>{{ $order->customer_name }}</strong>
                                        <span>{{ optional($order->barber)->name ?: 'Unassigned barber' }}</span>
                                    </div>
                                    <span class="badge">Completed</span>
                                </header>
                                <div class="services">
                                    @foreach($order->items as $item)
                                        <span class="chip">{{ $item->service_name }} &#8369;{{ number_format($item->price, 2) }}</span>
                                    @endforeach
                                </div>
                                <div class="meta">
                                    <span>Subtotal: &#8369;{{ number_format($order->total ?? $order->subtotal, 2) }}</span>
                                    <span>Tap to pay</span>
                                </div>
                                <div class="pos-card-actions">
                                    <button type="button" class="btn btn-pay" data-action="pay">Open Payment</button>
                                </div>
                            </article>
                        @empty
                            <div class="muted">No completed services waiting for payment.</div>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>
    <div id="walkin-modal" class="modal-backdrop hidden">
        <div class="modal-panel">
            <div class="modal-header">
                <div>
                    <h2 style="margin:0;">Add Walk-In</h2>
                    <p style="margin:0;color:var(--muted);font-size:12px;">Assign barbers and services.</p>
                </div>
                <button type="button" class="modal-close" data-modal-close>&times;</button>
            </div>
            <form id="walkin-form" method="POST" action="{{ route('admin.pos.walkin.store') }}">
                @csrf
                <div class="form-grid">
                    <label class="form-control">
                        <span style="font-size:11px;">Customer Name</span>
                        <input type="text" name="customer_name" placeholder="Full name" required>
                    </label>
                    <label class="form-control">
                        <span style="font-size:11px;">Phone Number</span>
                        <input type="text" name="customer_phone" placeholder="Phone number">
                    </label>
                </div>
                <label class="form-control">
                    <span style="font-size:11px;">Assign Barber</span>
                    <select name="barber_id">
                        <option value="">Unassigned</option>
                        @foreach($barbers as $barber)
                            <option value="{{ $barber->id }}">{{ $barber->name }}</option>
                        @endforeach
                    </select>
                </label>
                <div>
                    <div style="font-size:11px;color:var(--muted);margin-bottom:4px;">Select services</div>
                    <div class="form-grid">
                        @foreach($services as $service)
                            <label class="service-checkbox">
                                <input type="checkbox" name="service_ids[]" value="{{ $service->id }}">
                                {{ $service->name }} (&#8369;{{ number_format($service->price, 2) }})
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                    <button type="submit" class="btn btn-primary">Add to Queue</button>
                </div>
            </form>
        </div>
    </div>

    <div id="payment-modal" class="modal-backdrop hidden">
        <div class="modal-panel">
            <div class="modal-header">
                <div>
                    <h2 style="margin:0;">Confirm Payment</h2>
                    <p style="margin:0;color:var(--muted);font-size:12px;">Collect cash and finalize the order.</p>
                </div>
                <button type="button" class="modal-close" data-modal-close>&times;</button>
            </div>
            <div class="payment-details">
                <div class="row">
                    <span>Customer</span>
                    <strong id="payment-customer-name">-</strong>
                </div>
                <div class="row">
                    <span>Phone</span>
                    <strong id="payment-customer-phone">-</strong>
                </div>
                <div class="row">
                    <span>Barber</span>
                    <strong id="payment-barber-name">-</strong>
                </div>
                <div class="row">
                    <span>Services</span>
                    <strong id="payment-services">-</strong>
                </div>
                <div class="row">
                    <span>Subtotal</span>
                    <strong id="payment-subtotal">&#8369;0.00</strong>
                </div>
                <div class="row">
                    <span>Amount Received</span>
                    <input id="payment-received" type="number" min="0" step="0.01" value="0">
                </div>
                <div class="row">
                    <span>Change</span>
                    <strong id="payment-change">&#8369;0.00</strong>
                </div>
            </div>
            <div class="payment-actions">
                <input type="hidden" id="payment-order-id">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                <button type="button" class="btn btn-primary" id="btn-confirm-payment">Complete Payment</button>
            </div>
        </div>
    </div>
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        const walkinModal = document.getElementById('walkin-modal');
        const paymentModal = document.getElementById('payment-modal');
        const paymentOrderIdInput = document.getElementById('payment-order-id');
        const paymentCustomerName = document.getElementById('payment-customer-name');
        const paymentCustomerPhone = document.getElementById('payment-customer-phone');
        const paymentBarberName = document.getElementById('payment-barber-name');
        const paymentServices = document.getElementById('payment-services');
        const paymentSubtotal = document.getElementById('payment-subtotal');
        const paymentReceived = document.getElementById('payment-received');
        const paymentChange = document.getElementById('payment-change');
        const inProgressList = document.getElementById('in-progress-list');
        const completedList = document.getElementById('completed-list');
        const confirmPaymentButton = document.getElementById('btn-confirm-payment');
        if (confirmPaymentButton) {
            confirmPaymentButton.disabled = true;
        }
        const currencySymbol = '?';

        function toggleModal(modal, show = true) {
            if (!modal) return;
            modal.classList.toggle('hidden', !show);
        }

        document.querySelectorAll('[data-modal-close]').forEach(btn => {
            btn.addEventListener('click', () => {
                toggleModal(walkinModal, false);
                toggleModal(paymentModal, false);
            });
        });

        walkinModal?.addEventListener('click', event => {
            if (event.target === walkinModal) {
                toggleModal(walkinModal, false);
            }
        });

        paymentModal?.addEventListener('click', event => {
            if (event.target === paymentModal) {
                toggleModal(paymentModal, false);
            }
        });

        document.getElementById('btn-open-walkin-modal')?.addEventListener('click', () => {
            toggleModal(walkinModal, true);
        });

        document.getElementById('btn-refresh-queues')?.addEventListener('click', () => {
            location.reload();
        });

        function parseCurrency(value) {
            return Number((value || '').replace(/[^\\d.-]/g, '')) || 0;
        }

        function openPaymentModal(card) {
            if (!card) return;
            const subtotal = Number(card.dataset.price || 0);
            paymentOrderIdInput.value = card.dataset.orderId || '';
            paymentCustomerName.textContent = card.dataset.name || '-';
            paymentCustomerPhone.textContent = card.dataset.phone || '-';
            paymentBarberName.textContent = card.dataset.barberName || 'Unassigned';
            paymentServices.textContent = card.dataset.service || '-';
            paymentSubtotal.textContent = `${currencySymbol}${subtotal.toFixed(2)}`;
            paymentSubtotal.dataset.value = subtotal;
            paymentReceived.value = '';
            paymentChange.textContent = `${currencySymbol}0.00`;
            updatePaymentButtonState();
            toggleModal(paymentModal, true);
        }

        function updateChange() {
            if (!paymentReceived.value) {
                paymentChange.textContent = `${currencySymbol}0.00`;
                return;
            }
            const subtotal = Number(paymentSubtotal.dataset.value ?? parseCurrency(paymentSubtotal.textContent)) || 0;
            const received = Number(paymentReceived.value);
            const change = received - subtotal;
            paymentChange.textContent = `${currencySymbol}${change.toFixed(2)}`;
        }

        function updatePaymentButtonState() {
            if (!paymentSubtotal || !paymentReceived || !confirmPaymentButton) {
                return;
            }
            const subtotal = Number(paymentSubtotal.dataset.value ?? parseCurrency(paymentSubtotal.textContent)) || 0;
            const received = Number(paymentReceived.value);
            const hasValue = String(paymentReceived.value).trim() !== '';
            const isValid = hasValue && !Number.isNaN(received) && received >= subtotal;
            confirmPaymentButton.disabled = !isValid;
        }

        paymentReceived?.addEventListener('input', () => {
            updateChange();
            updatePaymentButtonState();
        });

        document.getElementById('btn-confirm-payment')?.addEventListener('click', async () => {
            const orderId = paymentOrderIdInput.value;
            if (!orderId) {
                alert('Select an order before confirming payment.');
                return;
            }
            const received = Number(paymentReceived.value) || 0;
            const subtotal = parseCurrency(paymentSubtotal.textContent);
            if (received < subtotal) {
                alert('Amount received must cover the subtotal.');
                return;
            }
            try {
                const response = await fetch('/admin/pos/confirm-payment', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        order_id: orderId,
                        amount_received: received,
                        payment_method: 'cash',
                    }),
                });
                const payload = await response.json();
                if (response.ok && payload.success) {
                    document.querySelector(`[data-order-id="${payload.data?.order_id}"]`)?.remove();
                    alert(payload.message || 'Payment recorded.');
                    toggleModal(paymentModal, false);
                } else {
                    alert(payload.message || 'Payment failed.');
                }
            } catch (error) {
                console.error('Payment error', error);
                alert('Unable to complete payment.');
            }
        });

        function moveCard(card, list) {
            if (!card || !list) return;
            list.prepend(card);
        }

        async function handleStart(card) {
            if (!card) return;
            const reservationId = card.dataset.reservationId;
            const orderId = card.dataset.orderId;
            try {
                if (reservationId && !orderId) {
                    const response = await fetch(`/admin/pos/from-reservation/${reservationId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({}),
                    });
                    const payload = await response.json();
                    if (!response.ok || !payload.success) {
                        alert(payload.message || 'Unable to check in the reservation.');
                        return;
                    }
                    card.dataset.orderId = payload.order_id;
                    if (typeof payload.total !== 'undefined') {
                        card.dataset.price = payload.total;
                        const metaSpan = card.querySelector('.meta span:first-child');
                        if (metaSpan) {
                            metaSpan.textContent = `Subtotal: ${currencySymbol}${Number(payload.total || 0).toFixed(2)}`;
                        }
                    }
                } else if (orderId) {
                    const response = await fetch(`/admin/pos/${orderId}/start`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({}),
                    });
                    if (!response.ok) {
                        alert('Unable to start this order.');
                        return;
                    }
                }
                moveCard(card, inProgressList);
                card.querySelector('[data-action="start"]')?.remove();
                if (!card.querySelector('[data-action="complete"]')) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'btn btn-complete';
                    btn.dataset.action = 'complete';
                    btn.textContent = 'Complete Service';
                    card.querySelector('.pos-card-actions')?.appendChild(btn);
                }
            } catch (error) {
                console.error('Start service error', error);
                alert('Unable to start the service.');
            }
        }

        async function handleComplete(card) {
            if (!card) return;
            const orderId = card.dataset.orderId;
            if (!orderId) {
                alert('Order ID missing.');
                return;
            }
            try {
                const response = await fetch(`/admin/pos/${orderId}/complete`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                });
                const payload = await response.json();
                if (!response.ok || !payload.success) {
                    alert(payload.message || 'Unable to complete the service.');
                    return;
                }
                moveCard(card, completedList);
                openPaymentModal(card);
            } catch (error) {
                console.error('Complete service error', error);
                alert('Unable to mark service as completed.');
            }
        }

        document.addEventListener('click', event => {
            const startBtn = event.target.closest('[data-action="start"]');
            if (startBtn) {
                event.preventDefault();
                handleStart(startBtn.closest('.pos-card'));
                return;
            }

            const completeBtn = event.target.closest('[data-action="complete"]');
            if (completeBtn) {
                event.preventDefault();
                handleComplete(completeBtn.closest('.pos-card'));
                return;
            }

            const payBtn = event.target.closest('[data-action="pay"]');
            if (payBtn) {
                event.preventDefault();
                openPaymentModal(payBtn.closest('.pos-card'));
            }
        });
    </script>
@endsection
