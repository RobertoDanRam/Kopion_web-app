@extends('layouts.admin')

@section('title', 'Order Lifecycle Board')

@push('styles')
    <style>
        .lifecycle-board {
            --bg: #f5f1ea;
            --surface: #ffffff;
            --ink: #2c241e;
            --muted: #7c6655;
            --brand: #6f4e37;
            --brand-dark: #4a2c18;
            --soft-fill: #e6ddd3;
            --border: #e0d6cc;
            --ordered: #b91c1c;
            --ordered-bg: #fee2e2;
            --processing: #c2410c;
            --processing-bg: #ffedd5;
            --route: #854d0e;
            --route-bg: #fef9c3;
            --green: #15803d;
            --green-bg: #dcfce7;
            --red: #b91c1c;
            --red-bg: #fee2e2;
        }
        .lifecycle-board .hero-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-top: 4px solid var(--brand);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 2px rgba(44, 36, 30, 0.05);
        }
        .lifecycle-board .role-pill {
            display: inline-block;
            background: var(--ink);
            color: #faf8f5;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 8px;
        }
        .lifecycle-board .alert {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-weight: 500;
            font-size: 0.9rem;
        }
        .lifecycle-board .alert-success { background: var(--green-bg); color: var(--green); border: 1px solid #86efac; }
        .lifecycle-board .alert-error { background: var(--red-bg); color: var(--red); border: 1px solid #fca5a5; }
        .lifecycle-board .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }
        .lifecycle-board .kpi-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px 18px;
            color: inherit;
            display: block;
            box-shadow: 0 1px 2px rgba(44, 36, 30, 0.04);
        }
        .lifecycle-board .kpi-card.kpi-ordered { border-top: 4px solid var(--ordered); }
        .lifecycle-board .kpi-card.kpi-processing { border-top: 4px solid var(--processing); }
        .lifecycle-board .kpi-card.kpi-route { border-top: 4px solid var(--route); }
        .lifecycle-board .kpi-card.kpi-delivered { border-top: 4px solid var(--green); }
        .lifecycle-board .kpi-label { font-size: 0.78rem; color: var(--muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; }
        .lifecycle-board .kpi-value { font-size: 1.85rem; font-weight: 800; margin-top: 4px; }
        .lifecycle-board .filter-bar {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }
        .lifecycle-board .filter-bar input,
        .lifecycle-board .filter-bar select {
            padding: 9px 12px;
            border: 1px solid #d7ccc8;
            border-radius: 8px;
            font-size: 0.88rem;
            background: #fff;
            color: var(--ink);
        }
        .lifecycle-board .filter-bar input { flex: 1; min-width: 220px; }
        .lifecycle-board .btn {
            padding: 9px 15px;
            border-radius: 8px;
            border: none;
            font-size: 0.86rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background-color 0.15s ease;
        }
        .lifecycle-board .btn-dark { background: var(--brand); color: #fff; }
        .lifecycle-board .btn-dark:hover { background: var(--brand-dark); }
        .lifecycle-board .btn-outline { background: var(--bg); color: var(--brand-dark); border: 1px solid #d7ccc8; }
        .lifecycle-board .btn-outline:hover { background: var(--soft-fill); }
        .lifecycle-board .btn-warn { background: var(--bg); color: var(--brand-dark); border: 1px solid #d7ccc8; font-size: 0.8rem; padding: 6px 10px; }
        .lifecycle-board .btn-warn:hover { background: var(--soft-fill); }
        .lifecycle-board .order-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
            box-shadow: 0 1px 2px rgba(44, 36, 30, 0.04);
        }
        .lifecycle-board .order-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 12px;
            margin-bottom: 14px;
        }
        .lifecycle-board .invoice-code { font-size: 1.15rem; font-weight: 700; color: var(--ink); }
        .lifecycle-board .branch-pill {
            display: inline-block;
            background: var(--bg);
            border: 1px solid #d7ccc8;
            color: var(--brand-dark);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 2px 9px;
            border-radius: 6px;
        }
        .lifecycle-board .meta-line { font-size: 0.85rem; color: var(--muted); margin-top: 4px; }
        .lifecycle-board .status-badge {
            padding: 5px 13px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .lifecycle-board .status-ordered { background: var(--ordered-bg); color: var(--ordered); }
        .lifecycle-board .status-in-process { background: var(--processing-bg); color: var(--processing); }
        .lifecycle-board .status-in-route { background: var(--route-bg); color: var(--route); }
        .lifecycle-board .status-delivered { background: var(--green-bg); color: var(--green); }
        .lifecycle-board .stepper {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 16px;
        }
        .lifecycle-board .step {
            padding: 8px 10px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            text-align: center;
            background: var(--bg);
            color: var(--muted);
            border: 1px solid var(--border);
        }
        .lifecycle-board .step.done { background: var(--soft-fill); color: var(--brand-dark); border-color: #d7ccc8; }
        .lifecycle-board .step.current { background: var(--brand); color: #fff; border-color: var(--brand); }
        .lifecycle-board .order-body {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 16px;
            align-items: start;
        }
        @media (max-width: 760px) {
            .lifecycle-board .order-body { grid-template-columns: 1fr; }
            .lifecycle-board .stepper { grid-template-columns: repeat(2, 1fr); }
        }
        .lifecycle-board .notes-box {
            background: #faf8f5;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 0.83rem;
            color: var(--ink);
            white-space: pre-line;
            margin-top: 8px;
        }
        .lifecycle-board .actions-panel {
            background: #faf8f5;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .lifecycle-board .locked-hint {
            font-size: 0.82rem;
            color: var(--muted);
            background: var(--bg);
            padding: 9px 11px;
            border-radius: 8px;
            border: 1px dashed #d7ccc8;
        }
        .lifecycle-board .shortage-form {
            display: flex;
            gap: 6px;
            margin-top: 4px;
        }
        .lifecycle-board .shortage-form input {
            flex: 1;
            padding: 6px 8px;
            font-size: 0.8rem;
            border: 1px solid #d7ccc8;
            border-radius: 6px;
            background: #fff;
        }
    </style>
@endpush

@section('content')
<div class="lifecycle-board">
    <div class="hero-card">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#2c241e]">Order Lifecycle Board</h1>
                <p class="text-sm text-[#7c6655] mt-1">
                    Strict Sequential Workflow: <strong>Ordered → In process → In route → Delivered</strong>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <span class="role-pill">{{ $roleLabel }}</span>
                @if(in_array($roleKey, ['admin', 'collaborator'], true) && Route::has('orders.create'))
                    <a href="{{ route('orders.create') }}" class="btn btn-dark">+ Create New Order</a>
                @endif
                <a href="{{ route('orders.track') }}" target="_blank" rel="noopener" class="btn btn-outline">
                    Public Customer Tracking
                </a>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-[#e0d6cc] text-xs sm:text-sm text-[#7c6655]">
            @if($roleKey === 'admin')
                <strong>Full Oversight:</strong> Can manage users/roles, create orders, oversee all stages, and authorize any lifecycle transition.
            @elseif($roleKey === 'editor')
                <strong>Inventory &amp; Production Permissions:</strong> Can move <strong>Ordered → In process → In route</strong> and log supply shortages. Cannot create orders or mark final delivery.
            @elseif($roleKey === 'collaborator')
                <strong>Counter Sales &amp; Delivery Permissions:</strong> Can <strong>create new orders (Ordered)</strong> and confirm final handoff (<strong>In route → Delivered</strong>). Warehouse preparation is restricted to Editor.
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    {{-- Indicadores visuales por etapa (sin enlace, el filtrado se hace abajo) --}}
    <section class="kpi-grid">
        <div class="kpi-card kpi-ordered">
            <div class="kpi-label">1. Ordered</div>
            <div class="kpi-value" style="color: var(--ordered);">{{ $counts['Ordered'] }}</div>
        </div>
        <div class="kpi-card kpi-processing">
            <div class="kpi-label">2. In process</div>
            <div class="kpi-value" style="color: var(--processing);">{{ $counts['In process'] }}</div>
        </div>
        <div class="kpi-card kpi-route">
            <div class="kpi-label">3. In route</div>
            <div class="kpi-value" style="color: var(--route);">{{ $counts['In route'] }}</div>
        </div>
        <div class="kpi-card kpi-delivered">
            <div class="kpi-label">4. Delivered</div>
            <div class="kpi-value" style="color: var(--green);">{{ $counts['Delivered'] }}</div>
        </div>
    </section>

    <form method="GET" action="{{ route('orders.lifecycle') }}" class="filter-bar">
        <input type="text" name="search" value="{{ $searchTerm }}" placeholder="Search by Invoice # (KOP-00051), Customer #, or Customer Name...">
        <select name="status">
            <option value="">All Statuses</option>
            @foreach(['Ordered', 'In process', 'In route', 'Delivered'] as $st)
                <option value="{{ $st }}" {{ $selectedStatus === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-dark">Filter</button>
        <a href="{{ route('orders.lifecycle') }}" class="btn btn-outline">Clear</a>
    </form>

    @php
        $stages = ['Ordered', 'In process', 'In route', 'Delivered'];
    @endphp

    @forelse($orders as $order)
        @php
            $currentIndex = array_search($order->status, $stages, true);
            $currentIndex = $currentIndex === false ? 0 : $currentIndex;
            $nextStatus = $nextStatusMap[$order->status] ?? null;
            $transitionKey = $nextStatus ? "{$order->status}->{$nextStatus}" : null;
            $canAdvance = $transitionKey && in_array($roleKey, $transitionRoles[$transitionKey] ?? [], true);

            $badgeClass = match ($order->status) {
                'Ordered'    => 'status-ordered',
                'In process' => 'status-in-process',
                'In route'   => 'status-in-route',
                'Delivered'  => 'status-delivered',
                default      => 'status-ordered',
            };
        @endphp

        <article class="order-card">
            <div class="order-header">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="invoice-code">{{ $order->invoice_number }}</span>
                        @if($order->branch)
                            <span class="branch-pill">{{ $order->branch->name }}</span>
                        @endif
                    </div>
                    <div class="meta-line">
                        <strong>Customer:</strong> {{ $order->customer_name }}
                        ({{ $order->customer_number }})
                        &bull;
                        <strong>Total:</strong> ${{ number_format((float) $order->total_amount, 2) }} MXN
                        &bull;
                        <strong>Updated:</strong> {{ $order->updated_at?->format('Y-m-d H:i') }}
                    </div>
                </div>
                <span class="status-badge {{ $badgeClass }}">{{ $order->status }}</span>
            </div>

            <div class="stepper">
                @foreach($stages as $idx => $stageName)
                    <div class="step {{ $idx < $currentIndex ? 'done' : ($idx === $currentIndex ? 'current' : '') }}">
                        {{ $idx + 1 }}. {{ $stageName }}
                    </div>
                @endforeach
            </div>

            <div class="order-body">
                <div>
                    <div style="font-size: 0.88rem;">
                        <strong>Delivery / Pickup Location:</strong> {{ $order->delivery_address ?? 'Branch Counter' }}
                    </div>
                    <div class="notes-box"><strong>Lifecycle Log &amp; Notes:</strong>
{{ $order->notes ?: 'No notes recorded yet.' }}</div>
                </div>

                <div class="actions-panel">
                    @if($order->status === 'Delivered')
                        <div class="locked-hint" style="background: var(--green-bg); color: var(--green); border-color: #86efac;">
                            Lifecycle completed. Order is visible as <strong>Delivered</strong> on the public customer tracker.
                        </div>
                        <a href="{{ route('orders.track', ['invoice_number' => $order->invoice_number, 'customer_number' => $order->customer_number]) }}"
                           target="_blank"
                           rel="noopener"
                           class="btn btn-outline"
                           style="justify-content: center;">
                            Verify on Public Customer Screen
                        </a>
                    @elseif($canAdvance)
                        <form method="POST" action="{{ route('orders.lifecycle.advance', $order) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="target_status" value="{{ $nextStatus }}">

                            @if($nextStatus === 'In process')
                                <button type="submit" class="btn btn-dark" style="width: 100%; justify-content: center;">
                                    Start Processing (Ordered → In process)
                                </button>
                            @elseif($nextStatus === 'In route')
                                <button type="submit" class="btn btn-dark" style="width: 100%; justify-content: center;">
                                    Mark Ready / Dispatch (In process → In route)
                                </button>
                            @elseif($nextStatus === 'Delivered')
                                <button type="submit" class="btn btn-dark" style="width: 100%; justify-content: center;">
                                    Confirm Customer Delivery (In route → Delivered)
                                </button>
                            @endif
                        </form>
                    @else
                        <div class="locked-hint">
                            @if($nextStatus === 'In process' || $nextStatus === 'In route')
                                <strong>Waiting for Editor (Inventory/Production):</strong> Only an Editor or Admin can advance this order to <strong>{{ $nextStatus }}</strong>.
                            @elseif($nextStatus === 'Delivered')
                                <strong>Waiting for Collaborator (Counter Delivery):</strong> Only a Collaborator or Admin can confirm final delivery (<strong>Delivered</strong>).
                            @endif
                        </div>
                    @endif

                    @if(in_array($roleKey, ['editor', 'admin'], true) && in_array($order->status, ['Ordered', 'In process'], true))
                        <form method="POST" action="{{ route('orders.lifecycle.shortage', $order) }}" class="shortage-form">
                            @csrf
                            @method('PATCH')
                            <input type="text" name="shortage_detail" placeholder="Optional: Flag missing paper/USB/toner..." required>
                            <button type="submit" class="btn btn-warn">Flag Shortage</button>
                        </form>
                    @endif

                    <a href="{{ route('orders.track', ['invoice_number' => $order->invoice_number, 'customer_number' => $order->customer_number]) }}"
                       target="_blank"
                       rel="noopener"
                       style="font-size: 0.8rem; color: var(--brand); text-decoration: underline;">
                        Open Customer View for {{ $order->invoice_number }}
                    </a>
                </div>
            </div>
        </article>
    @empty
        <div class="order-card" style="text-align: center; color: var(--muted);">
            No active orders match your current filter.
        </div>
    @endforelse
</div>
@endsection