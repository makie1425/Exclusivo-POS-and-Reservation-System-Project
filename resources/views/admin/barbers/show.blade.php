<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $barber->name }} • Reviews</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin:0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at top left,#111827,#020617);
            color:#e5e7eb;
        }
        a { color: inherit; text-decoration: none; }

        .page {
            max-width: 960px;
            margin: 24px auto 40px;
            padding: 0 16px;
        }
        .back-link {
            font-size: 13px;
            color:#9ca3af;
            margin-bottom:8px;
            display:inline-block;
        }
        .title-row {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:16px;
        }
        .title-main {
            font-size:24px;
            font-weight:700;
        }
        .badge {
            display:inline-flex;
            align-items:center;
            gap:4px;
            font-size:12px;
            border-radius:999px;
            padding:3px 9px;
            border:1px solid #1f2937;
            background:#020617;
            margin-top:4px;
        }
        .dot {
            width:6px;
            height:6px;
            border-radius:999px;
            background:#22c55e; /* default, overridden inline if needed */
        }

        .rating-big {
            font-size:14px;
            margin-top:6px;
            color:#e5e7eb;
        }

        .columns {
            display:grid;
            grid-template-columns: minmax(0,1.4fr) minmax(0,1fr);
            gap:16px;
            margin-top:18px;
        }
        .card {
            border-radius:16px;
            background:#020617;
            border:1px solid #111827;
            padding:12px 14px;
        }
        .card-title {
            font-size:14px;
            font-weight:600;
            margin-bottom:6px;
        }
        .card-sub {
            font-size:12px;
            color:#9ca3af;
            margin-bottom:8px;
        }
        .alert-success {
            margin-bottom:8px;
            border-radius:10px;
            padding:7px 10px;
            font-size:12px;
            background:#ecfdf3;
            color:#166534;
            border:1px solid #bbf7d0;
        }

        .review-item {
            border-bottom:1px solid #111827;
            padding:8px 0;
            font-size:13px;
        }
        .review-head {
            display:flex;
            justify-content:space-between;
            font-size:12px;
            margin-bottom:2px;
        }
        .review-name { font-weight:600; }
        .review-date { color:#6b7280; }
        .review-comment { font-size:13px; color:#e5e7eb; }

        .field {
            display:flex;
            flex-direction:column;
            gap:3px;
            font-size:12px;
            margin-bottom:8px;
        }
        .field label { color:#9ca3af; }
        .field input,
        .field textarea,
        .field select {
            border-radius:8px;
            border:1px solid #1f2937;
            padding:7px 9px;
            font-size:13px;
            background:#020617;
            color:#e5e7eb;
        }
        textarea { min-height:70px; resize:vertical; }
        .btn-primary {
            border-radius:999px;
            border:none;
            background:#3b82f6;
            color:#f9fafb;
            padding:7px 14px;
            font-size:13px;
            cursor:pointer;
        }

        @media (max-width: 768px) {
            .columns {
                grid-template-columns: minmax(0,1fr);
            }
        }
    </style>
</head>
<body>
<div class="page">
    <a href="{{ route('admin.barbers.index') }}" class="back-link">← Back to Barbers</a>

    <div class="title-row">
        <div>
            <div class="title-main">{{ $barber->name }}</div>

            {{-- status badge --}}
            <div class="badge">
                @php
                    $status = strtolower($barber->status ?? 'available');
                    $dotColor = $status === 'available' ? '#22c55e' : '#f97316';
                @endphp
                <span class="dot" style="background: {{ $dotColor }}"></span>
                <span>{{ ucfirst($status) }}</span>
            </div>

            {{-- average rating (safe) --}}
            <div class="rating-big">
                @php
                    $avg = $barber->average_rating
                        ?? (isset($barber->reviews) && $barber->reviews->count()
                            ? $barber->reviews->avg('rating')
                            : null);
                @endphp

                @if($avg)
                    ⭐ {{ number_format($avg, 1) }} overall rating
                @else
                    <span style="color:#9ca3af;">No rating yet.</span>
                @endif
            </div>
        </div>
    </div>

    <div class="columns">
        {{-- Reviews list --}}
        <section class="card">
            <div class="card-title">Customer Reviews</div>
            <div class="card-sub">Newest first.</div>

            @forelse($barber->reviews ?? collect() as $review)
                <article class="review-item">
                    <div class="review-head">
                        <span class="review-name">{{ $review->customer_name ?? 'Anonymous' }}</span>
                        <span class="review-date">
                            ⭐ {{ $review->rating ?? '—' }}
                            • {{ optional($review->created_at)->format('M d, Y') }}
                        </span>
                    </div>
                    @if(!empty($review->comment))
                        <div class="review-comment">{{ $review->comment }}</div>
                    @endif
                </article>
            @empty
                <p style="font-size:13px;color:#9ca3af;">No reviews yet for this barber.</p>
            @endforelse
        </section>

        {{-- Add review --}}
        <section class="card">
            <div class="card-title">Add Review</div>
            <div class="card-sub">Record customer feedback and rating.</div>

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert-success" style="background:#fef2f2;color:#991b1b;border-color:#fecaca;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.barbers.reviews.store', $barber->id) }}">
                @csrf

                <div class="field">
                    <label for="customer_name">Customer Name</label>
                    <input
                        id="customer_name"
                        name="customer_name"
                        required
                        value="{{ old('customer_name') }}"
                    >
                </div>

                <div class="field">
                    <label for="rating">Rating (1–5)</label>
                    <select id="rating" name="rating" required>
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ old('rating', 5) == $i ? 'selected' : '' }}>
                                {{ $i }} ★
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="field">
                    <label for="comment">Comment</label>
                    <textarea id="comment" name="comment">{{ old('comment') }}</textarea>
                </div>

                <button type="submit" class="btn-primary">Save Review</button>
            </form>
        </section>
    </div>
</div>
</body>
</html>
