<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Services • Exclusivo Barber</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        :root {
            --bg-main: #020617;
            --bg-surface: #020617;
            --bg-card: #020617;
            --border-soft: #1f2937;
            --text-main: #e5e7eb;
            --text-muted: #9ca3af;
            --accent: #3b82f6;
            --danger: #ef4444;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #020617;
            color: var(--text-main);
        }

        a { color: inherit; text-decoration: none; }

        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        /* ================= SIDEBAR ================= */
        .sidebar-fixed {
            position: fixed;
            inset-block: 0;
            left: 0;
            width: 240px;
            background: #050505;
            border-right: 1px solid #0b1120;
            display: flex;
            flex-direction: column;
        }
        .sidebar-logo {
            padding: 18px 18px 10px;
            border-bottom: 1px solid #0b1120;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo-circle {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: #111827;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
            color: #facc15;
        }
        .logo-text-main { font-size: 16px; font-weight: 600; }
        .logo-text-sub  { font-size: 11px; color: var(--text-muted); }

        .sidebar-nav { margin-top: 10px; padding: 0 10px; }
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
            transition: background 0.12s, color 0.12s, transform .08s;
        }
        .nav-item:hover {
            background: #0b1120;
            transform: translateX(1px);
        }
        .nav-item.active {
            background: #111827;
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
            border-top: 1px solid #0b1120;
        }

        /* ================= RIGHT SIDE SHELL ================= */
        .services-shell {
            margin-left: 240px;
            width: calc(100% - 240px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: radial-gradient(circle at top left,#020617,#020617);
        }

        .topbar {
            position: sticky;
            top: 0;
            padding: 14px 26px 10px;
            border-bottom: 1px solid #0b1120;
            background: #020617;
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
            font-size: 22px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .pill {
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 999px;
            border: 1px solid #1f2937;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: .16em;
        }
        .page-sub {
            font-size: 12px;
            color: var(--text-muted);
        }

        .top-right {
            display:flex;
            align-items:center;
            gap:10px;
        }

        .btn-primary {
            border-radius: 6px;
            border: 1px solid #2563eb;
            background: #1d4ed8;
            color: #f9fafb;
            padding: 6px 14px;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-primary:hover {
            background:#1e40af;
        }
        .btn-ghost {
            border-radius: 6px;
            border: 1px solid #1f2937;
            background: #020617;
            color: var(--text-main);
            padding: 5px 10px;
            font-size: 12px;
            cursor: pointer;
            display:inline-flex;
            align-items:center;
            gap:6px;
        }
        .btn-ghost:hover {
            background:#0b1120;
        }

        .main {
            padding: 18px 26px 30px;
        }

        /* ALERTS */
        .alert {
            margin-bottom: 10px;
            border-radius: 8px;
            padding: 7px 10px;
            font-size: 12px;
        }
        .alert-success { background:#ecfdf3; color:#166534; border:1px solid #bbf7d0; }
        .alert-error   { background:#fef2f2; color:#991b1b; border:1px solid #fecaca; }

        /* ================= TABS / FILTERS ================= */
        .services-tabs {
            display:inline-flex;
            padding:2px;
            border-radius:999px;
            background:#020617;
            border:1px solid #1f2937;
            gap:2px;
            margin-bottom:12px;
        }
        .services-tab {
            border:none;
            border-radius:999px;
            padding:5px 11px;
            font-size:11px;
            color:var(--text-muted);
            background:transparent;
            cursor:pointer;
            display:flex;
            align-items:center;
            gap:6px;
        }
        .services-tab span.count {
            font-size:10px;
            padding:1px 6px;
            border-radius:999px;
            background:#020617;
            border:1px solid #1f2937;
            color:#9ca3af;
        }
        .services-tab.active {
            background:#111827;
            color:#f9fafb;
        }

        .services-toolbar {
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:14px;
            gap:10px;
        }
        .services-toolbar-left {
            font-size:12px;
            color:var(--text-muted);
        }

        /* ============== GRID + CARDS (new compact tiles) ============== */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 16px;
        }

        /* main card */
        .service-card {
            position: relative;
            border-radius: 14px;
            background: #020617;
            border: 1px solid #1f2937;
            box-shadow: 0 14px 30px rgba(0,0,0,.55);
            padding: 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* inactive look (JS still uses this class) */
        .service-card.service-inactive-card {
            opacity: .7;
            border-style: dashed;
        }

        /* top strip (category + price) */
        .service-top-strip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 14px;
            background: #0b1120;
        }

        .service-category-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            color: #e5e7eb;
        }

        .service-category-pill-icon {
            width: 18px;
            height: 18px;
            border-radius: 999px;
            border: 1px solid #1f2937;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            background: #020617;
        }

        .service-price-pill {
            font-size: 12px;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(22,163,74,.12);
            color: #bbf7d0;
            border: 1px solid rgba(34,197,94,.45);
        }

        /* middle content */
        .service-body {
            padding: 14px 16px 10px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .service-name {
            font-size: 15px;
            font-weight: 600;
        }

        .service-description {
            font-size: 12px;
            color: #9ca3af;
            min-height: 32px;
        }

        /* bottom bar (meta + actions) */
        .service-footer {
            padding: 8px 14px 10px;
            border-top: 1px solid #111827;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .service-meta {
            font-size: 11px;
            color: #6b7280;
        }

        /* status + buttons */
        .service-footer-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .badge-active,
        .badge-inactive {
            font-size: 10px;
            padding: 2px 7px;
            border-radius: 999px;
            border: 1px solid transparent;
        }

        .badge-active {
            color: #bbf7d0;
            border-color: rgba(34,197,94,.4);
            background: rgba(22,163,74,.12);
        }

        .badge-inactive {
            color: #fecaca;
            border-color: rgba(248,113,113,.4);
            background: rgba(127,29,29,.25);
        }

        .service-actions {
            display: flex;
            gap: 6px;
        }

        .small-btn {
            padding: 4px 8px;
            font-size: 11px;
            border-radius: 6px;
            border: 1px solid #374151;
            background: #020617;
            color: #e5e7eb;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .small-btn:hover {
            background: #111827;
        }

        .small-btn-danger {
            border-color: #b91c1c;
            color: #fecaca;
        }

        .small-btn-danger:hover {
            background: #7f1d1d;
        }

        /* ================= MODAL ================= */
        .modal-backdrop {
            position:fixed;
            inset:0;
            background:rgba(15,23,42,0.78);
            display:none;
            align-items:center;
            justify-content:center;
            z-index:50;
        }
        .modal-backdrop.show { display:flex; }

        .modal-panel {
            width:430px;
            max-width:96%;
            background:#020617;
            border-radius:12px;
            border:1px solid #1f2937;
            box-shadow:0 18px 45px rgba(0,0,0,.9);
            padding:16px 18px 16px;
        }
        .modal-header {
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:6px;
        }
        .modal-header h2 {
            margin:0;
            font-size:17px;
        }

        .x-btn {
            border-radius:999px;
            border:1px solid #1f2937;
            background:#020617;
            color:#e5e7eb;
            width:28px;
            height:28px;
            display:flex;
            align-items:center;
            justify-content:center;
            cursor:pointer;
        }
        .x-btn:hover {
            background:#111827;
        }

        .modal-body {
            display:flex;
            flex-direction:column;
            gap:9px;
            margin-top:4px;
        }
        .field {
            display:flex;
            flex-direction:column;
            gap:3px;
            font-size:12px;
        }
        .field label {
            color:#9ca3af;
            display:flex;
            align-items:center;
            justify-content:space-between;
        }
        .field label span.helper {
            font-size:10px;
            color:#6b7280;
        }
        .field input,
        .field select,
        .field textarea {
            border-radius:6px;
            border:1px solid #1f2937;
            padding:7px 9px;
            font-size:13px;
            background:#020617;
            color:#e5e7eb;
        }
        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            outline:none;
            border-color:#3b82f6;
        }
        .field textarea {
            resize:vertical;
            min-height:60px;
        }
        .field-row {
            display:flex;
            gap:8px;
        }
        .field-half { flex:1; }

        .field-inline {
            display:flex;
            align-items:center;
            gap:6px;
            font-size:12px;
            margin-top:4px;
        }
        .field-inline input[type="checkbox"] {
            accent-color:#3b82f6;
        }

        .modal-footer {
            margin-top:12px;
            display:flex;
            justify-content:flex-end;
            gap:8px;
        }

        .text-danger {
            color:#f97373;
            font-size:11px;
        }

        @media(max-width:960px){
            .sidebar-fixed{ display:none; }
            .services-shell{
                margin-left:0;
                width:100%;
            }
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

            <a href="{{ route('admin.dashboard') }}"
               class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <div class="nav-icon">📊</div>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.reservations.index') }}"
               class="nav-item {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
                <div class="nav-icon">📅</div>
                <span>Reservations</span>
            </a>

            <a href="{{ route('admin.barbers.index') }}"
               class="nav-item {{ request()->routeIs('admin.barbers.*') ? 'active' : '' }}">
                <div class="nav-icon">💈</div>
                <span>Staff</span>
            </a>

            <a href="{{ route('admin.services.index') }}"
               class="nav-item {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <div class="nav-icon">🧴</div>
                <span>Services</span>
            </a>

            <div class="nav-section-label">System</div>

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
    <div class="services-shell">

        {{-- TOPBAR --}}
        <header class="topbar">
            <div class="top-left">
                <div class="page-title">
                    Services
                    <span class="pill">Menu & Pricing</span>
                </div>
                <div class="page-sub">
                    Compact overview of your menu. Edit prices and availability in one place.
                </div>
            </div>

            <div class="top-right">
                <button class="btn-primary" id="open-add-service">
                    + Add Service
                </button>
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

            {{-- TABS --}}
            <div class="services-tabs" id="services-tabs">
                @php
                    $totalCount = $services->count();
                @endphp

                <button class="services-tab active" data-category="all">
                    All
                    <span class="count">{{ $totalCount }}</span>
                </button>

                @foreach($categories as $category)
                    @php
                        $countForCat = $services->where('service_category_id', $category->id)->count();
                    @endphp
                    <button class="services-tab" data-category="{{ $category->id }}">
                        {{ $category->name }}
                        <span class="count">{{ $countForCat }}</span>
                    </button>
                @endforeach
            </div>

            {{-- TOOLBAR --}}
            <div class="services-toolbar">
                <div class="services-toolbar-left">
                    Click a category tab to filter. <strong>Active</strong> services appear in Reservations.
                </div>
                <button class="btn-ghost" id="toggle-inactive-btn">
                    Toggle inactive visibility
                </button>
            </div>

            {{-- GRID --}}
            <section class="services-grid" id="services-grid">
                @forelse($services as $service)
                    @php
                        $catName = $service->category->name ?? 'Uncategorized';
                    @endphp
                    <article
                        class="service-card {{ $service->is_active ? '' : 'service-inactive-card' }}"
                        data-category-id="{{ $service->service_category_id }}"
                        data-is-active="{{ $service->is_active ? '1' : '0' }}"
                        data-service-id="{{ $service->id }}"
                        data-service-name="{{ $service->name }}"
                        data-service-category-id="{{ $service->service_category_id }}"
                        data-service-description="{{ $service->description }}"
                        data-service-price="{{ $service->price }}"
                        data-service-active="{{ $service->is_active ? '1' : '0' }}"
                    >
                        {{-- TOP STRIP --}}
                        <div class="service-top-strip">
                            <div class="service-category-pill">
                                <div class="service-category-pill-icon">💈</div>
                                <span>{{ $catName }}</span>
                            </div>

                            <div class="service-price-pill">
                                ₱{{ number_format($service->price, 2) }}
                            </div>
                        </div>

                        {{-- BODY --}}
                        <div class="service-body">
                            <div class="service-name">
                                {{ $service->name }}
                            </div>
                            <div class="service-description">
                                {{ $service->description ?: 'No description set yet.' }}
                            </div>
                        </div>

                        {{-- FOOTER --}}
                        <div class="service-footer">
                            <div class="service-meta">
                                ID #{{ $service->id }}
                            </div>

                            <div class="service-footer-right">
                                @if($service->is_active)
                                    <span class="badge-active">Active</span>
                                @else
                                    <span class="badge-inactive">Inactive</span>
                                @endif

                                <div class="service-actions">
                                    <button
                                        type="button"
                                        class="small-btn btn-edit-service"
                                    >
                                        ✏️ Edit
                                    </button>

                                    <form method="POST"
                                          action="{{ route('admin.services.destroy', $service) }}"
                                          onsubmit="return confirm('Delete this service? Existing reservations keep historical pricing.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="small-btn small-btn-danger">
                                            🗑 Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <p style="font-size:12px;color:var(--text-muted);">
                        No services yet. Click <strong>“Add Service”</strong> to create your first menu item.
                    </p>
                @endforelse
            </section>

        </main>
    </div>
</div>

{{-- ADD / EDIT SERVICE MODAL --}}
<div class="modal-backdrop" id="service-modal">
    <div class="modal-panel">
        <div class="modal-header">
            <h2 id="service-modal-title">Add Service</h2>
            <button class="x-btn" id="service-modal-close">✕</button>
        </div>

        <form id="service-form" method="POST">
            @csrf
            <input type="hidden" name="_method" id="service-form-method" value="POST">

            <div class="modal-body">
                <div class="field">
                    <label for="service_name">
                        Service Name
                        <span class="helper">Shown in reservations & receipts</span>
                    </label>
                    <input id="service_name" name="name" required>
                </div>

                <div class="field-row">
                    <div class="field field-half">
                        <label for="service_category_id">
                            Category
                            <span class="helper">For grouping & filters</span>
                        </label>
                        <select id="service_category_id" name="service_category_id" required>
                            <option value="">Choose category…</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field field-half">
                        <label for="service_price">
                            Price (₱)
                            <span class="helper">Standard price</span>
                        </label>
                        <input id="service_price"
                               name="price"
                               type="number"
                               min="0"
                               step="0.01"
                               required>
                    </div>
                </div>

                <div class="field">
                    <label for="service_description">
                        Description
                        <span class="helper">Optional note for staff or customers</span>
                    </label>
                    <textarea id="service_description"
                              name="description"
                              placeholder="e.g. Classic cut with basic styling included."></textarea>
                </div>

                <div class="field-inline">
                    <input type="checkbox" id="service_is_active" name="is_active" checked>
                    <label for="service_is_active">Service is active & bookable</label>
                </div>

                @error('is_active')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-ghost" id="service-modal-cancel">
                    Cancel
                </button>
                <button type="submit" class="btn-primary">
                    Save Service
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // ====== TABS (client-side filter) ======
    const tabButtons = document.querySelectorAll('.services-tab');
    const serviceCards = document.querySelectorAll('.service-card');
    let inactiveHidden = false;

    tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            tabButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const cat = btn.dataset.category;
            serviceCards.forEach(card => {
                const cardCat = card.dataset.categoryId;
                const isActive = card.dataset.isActive === '1';

                let match = (cat === 'all') || (String(cardCat) === String(cat));
                if (inactiveHidden && !isActive) {
                    match = false;
                }
                card.style.display = match ? 'flex' : 'none';
            });
        });
    });

    const toggleInactiveBtn = document.getElementById('toggle-inactive-btn');
    if (toggleInactiveBtn) {
        toggleInactiveBtn.addEventListener('click', () => {
            inactiveHidden = !inactiveHidden;
            const activeTab = document.querySelector('.services-tab.active');
            if (activeTab) activeTab.click();
        });
    }

    // ====== MODAL LOGIC (Add / Edit) ======
    const serviceModal = document.getElementById('service-modal');
    const serviceModalTitle = document.getElementById('service-modal-title');
    const serviceModalClose = document.getElementById('service-modal-close');
    const serviceModalCancel = document.getElementById('service-modal-cancel');
    const serviceForm = document.getElementById('service-form');
    const serviceFormMethod = document.getElementById('service-form-method');

    const inputName = document.getElementById('service_name');
    const inputCategoryId = document.getElementById('service_category_id');
    const inputPrice = document.getElementById('service_price');
    const inputDescription = document.getElementById('service_description');
    const inputIsActive = document.getElementById('service_is_active');

    const openAddBtn = document.getElementById('open-add-service');

    function openModal() {
        serviceModal.classList.add('show');
    }
    function closeModal() {
        serviceModal.classList.remove('show');
    }

    // Add mode
    if (openAddBtn) {
        openAddBtn.addEventListener('click', () => {
            serviceModalTitle.textContent = 'Add Service';
            serviceForm.action = "{{ route('admin.services.store') }}";
            serviceFormMethod.value = 'POST';

            inputName.value = '';
            inputCategoryId.value = '';
            inputPrice.value = '';
            inputDescription.value = '';
            inputIsActive.checked = true;

            openModal();
        });
    }

    // Edit mode
    document.querySelectorAll('.btn-edit-service').forEach(btn => {
        btn.addEventListener('click', () => {
            const card = btn.closest('.service-card');
            if (!card) return;

            const id          = card.dataset.serviceId;
            const name        = card.dataset.serviceName;
            const categoryId  = card.dataset.serviceCategoryId;
            const description = card.dataset.serviceDescription || '';
            const price       = card.dataset.servicePrice;
            const isActive    = card.dataset.serviceActive === '1';

            serviceModalTitle.textContent = 'Edit Service';
            serviceForm.action = "{{ url('services') }}/" + id;
            serviceFormMethod.value = 'PUT';

            inputName.value = name;
            inputCategoryId.value = categoryId;
            inputPrice.value = price;
            inputDescription.value = description;
            inputIsActive.checked = isActive;

            openModal();
        });
    });

    if (serviceModalClose)  serviceModalClose.addEventListener('click', closeModal);
    if (serviceModalCancel) serviceModalCancel.addEventListener('click', closeModal);

    serviceModal.addEventListener('click', (e) => {
        if (e.target === serviceModal) closeModal();
    });
</script>
</body>
</html>
