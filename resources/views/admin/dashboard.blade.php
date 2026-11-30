@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php $roleName = $user->role?->name; @endphp

    <div class="bg-white rounded-xl shadow-sm border border-[#e0d6cc] border-t-4 border-t-[#6f4e37] p-6 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#2c241e]">Welcome, {{ $user->name }}</h1>
            <p class="text-sm text-[#7c6655] mt-1">
                Kopion & La Capital del Café — Administrative Operations Panel
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('orders.lifecycle') }}"
               class="px-4 py-1.5 rounded-lg bg-[#6f4e37] hover:bg-[#4a2c18] text-white text-sm font-semibold transition">
                Order Lifecycle Board →
            </a>
            <a href="{{ route('orders.track') }}" target="_blank"
               class="px-3.5 py-1.5 rounded-lg bg-[#f5f1ea] hover:bg-[#e6ddd3] border border-[#d7ccc8] text-[#4a2c18] text-sm font-medium transition">
                Public Tracking
            </a>
            <span class="px-3.5 py-1.5 rounded-lg bg-[#2c241e] text-[#faf8f5] text-sm font-semibold">
                Role: {{ $roleName }}
            </span>
            @if ($user->branch)
                <span class="px-3.5 py-1.5 rounded-lg bg-[#f5f1ea] border border-[#d7ccc8] text-[#4a2c18] text-sm font-medium">
                    Branch: {{ $user->branch->name ?? ('Branch #' . $user->branch->id) }}
                </span>
            @endif
        </div>
    </div>

    <h2 class="text-xs font-bold uppercase tracking-wider text-[#7c6655] mb-4">
        Available Modules for Your Role
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @if ($user->hasAnyRole(\App\Models\Role::STAFF))
            <a href="{{ route('orders.lifecycle') }}" class="block bg-white hover:border-[#6f4e37] border-2 border-[#6f4e37]/40 rounded-xl p-6 shadow-sm transition">
                <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded bg-[#6f4e37] text-white mb-3">All Staff Workflow</span>
                <h3 class="text-lg font-bold text-[#2c241e]">Order Lifecycle Board</h3>
                <p class="text-sm text-[#7c6655] mt-1">Track and advance orders strictly by role: Ordered → In process → In route → Delivered.</p>
                <p class="text-xs font-bold text-[#6f4e37] mt-4">Open Lifecycle Board ({{ $stats['total_orders'] }} Orders) →</p>
            </a>
        @endif

        @if ($user->isAdmin())
            <a href="{{ route('admin.users.index') }}" class="block bg-white hover:border-[#6f4e37] border border-[#e0d6cc] rounded-xl p-6 shadow-sm transition">
                <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded bg-[#2c241e] text-[#faf8f5] mb-3">{{ \App\Models\Role::ADMIN }} Only</span>
                <h3 class="text-lg font-bold text-[#2c241e]">User & Role Management</h3>
                <p class="text-sm text-[#7c6655] mt-1">Register users, assign roles, edit profiles, and activate or deactivate accounts.</p>
                <p class="text-xs font-bold text-[#6f4e37] mt-4">Active Staff: {{ $stats['active_employees'] }} →</p>
            </a>

            <a href="{{ route('modules.approvals') }}" class="block bg-white hover:border-[#6f4e37] border border-[#e0d6cc] rounded-xl p-6 shadow-sm transition">
                <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded bg-[#2c241e] text-[#faf8f5] mb-3">{{ \App\Models\Role::ADMIN }} Only</span>
                <h3 class="text-lg font-bold text-[#2c241e]">One-Click Approvals & Finances</h3>
                <p class="text-sm text-[#7c6655] mt-1">Authorize inventory restock requests, cash vouchers, and global branch cutoffs.</p>
                <p class="text-xs font-bold text-[#6f4e37] mt-4">Open Module →</p>
            </a>
        @endif

        @if ($user->hasAnyRole(\App\Models\Role::INVENTORY))
            <a href="{{ route('modules.inventory') }}" class="block bg-white hover:border-[#6f4e37] border border-[#e0d6cc] rounded-xl p-6 shadow-sm transition">
                <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded bg-[#6f4e37] text-white mb-3">{{ implode(' & ', \App\Models\Role::INVENTORY) }}</span>
                <h3 class="text-lg font-bold text-[#2c241e]">Smart Inventory & Catalog</h3>
                <p class="text-sm text-[#7c6655] mt-1">Manage stationery/cafeteria products, internal store supplies, prices, and promotions.</p>
                <p class="text-xs font-bold text-[#6f4e37] mt-4">Open Module →</p>
            </a>
        @endif

        @if ($user->hasAnyRole(\App\Models\Role::SALES))
            <a href="{{ route('orders.index') }}" class="block bg-white hover:border-[#6f4e37] border border-[#e0d6cc] rounded-xl p-6 shadow-sm transition">
                <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded bg-[#e6ddd3] text-[#2c241e] mb-3">{{ implode(' & ', \App\Models\Role::SALES) }}</span>
                <h3 class="text-lg font-bold text-[#2c241e]">Smart-Print Queue & Orders</h3>
                <p class="text-sm text-[#7c6655] mt-1">Process printing jobs, update order statuses, capture sales, and track branch attendance.</p>
                <p class="text-xs font-bold text-[#6f4e37] mt-4">Total Orders: {{ $stats['total_orders'] }} →</p>
            </a>
        @endif
    </div>
@endsection