@extends('layouts.admin')

@section('title', 'Order Management')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[#2c241e]">Active Orders</h1>
            <p class="text-sm text-[#7c6655] mt-1">
                Create, search, filter, and manage active customer orders.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            @if (auth()->user()->isAdmin())
                <a href="{{ route('orders.deleted') }}"
                   class="px-4 py-2.5 rounded-lg bg-white border border-[#d7ccc8] hover:border-[#6f4e37] text-[#4a2c18] text-sm font-semibold transition">
                    Deleted Orders ({{ $deletedCount }})
                </a>
            @endif

            <a href="{{ route('orders.create') }}"
               class="px-4 py-2.5 rounded-lg bg-[#6f4e37] hover:bg-[#4a2c18] text-white text-sm font-semibold shadow-sm transition">
                + Create New Order
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    {{-- Barra de búsqueda y filtros --}}
    <form method="GET" action="{{ route('orders.index') }}"
          class="bg-white rounded-xl shadow-sm border border-[#e0d6cc] p-5 mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Invoice Number</label>
                <input type="text" name="invoice_number" value="{{ request('invoice_number') }}"
                       placeholder="e.g. KOP-00001"
                       class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm focus:outline-none focus:border-[#6f4e37]">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Customer # or Name</label>
                <input type="text" name="customer_number" value="{{ request('customer_number') }}"
                       placeholder="e.g. CUST-1024"
                       class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm focus:outline-none focus:border-[#6f4e37]">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Order Date</label>
                <input type="date" name="date" value="{{ request('date') }}"
                       class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm focus:outline-none focus:border-[#6f4e37]">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Status</label>
                <select name="status"
                        class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm bg-white focus:outline-none focus:border-[#6f4e37]">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="flex-1 bg-[#2c241e] hover:bg-[#4a2c18] text-white text-sm font-semibold px-4 py-2 rounded-lg transition cursor-pointer">
                    Filter
                </button>
                <a href="{{ route('orders.index') }}"
                   class="px-3 py-2 rounded-lg border border-[#d7ccc8] text-sm text-[#7c6655] hover:bg-[#f5f1ea] transition">
                    Clear
                </a>
            </div>
        </div>
    </form>

    {{-- Tabla de órdenes activas --}}
    <div class="bg-white rounded-xl shadow-sm border border-[#e0d6cc] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#e0d6cc] text-sm">
                <thead class="bg-[#faf8f5] text-[#7c6655] text-xs uppercase font-bold">
                    <tr>
                        <th class="px-5 py-3.5 text-left">Invoice #</th>
                        <th class="px-5 py-3.5 text-left">Customer</th>
                        <th class="px-5 py-3.5 text-left">Customer #</th>
                        <th class="px-5 py-3.5 text-left">Date & Time</th>
                        <th class="px-5 py-3.5 text-left">Status</th>
                        <th class="px-5 py-3.5 text-right">Total</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#efe9e2]">
                    @forelse ($orders as $order)
                        @php
                            $badgeClass = match ($order->status) {
                                'Ordered' => 'bg-amber-100 text-amber-900',
                                'In process' => 'bg-blue-100 text-blue-900',
                                'In route' => 'bg-purple-100 text-purple-900',
                                'Delivered' => 'bg-emerald-100 text-emerald-900',
                                default => 'bg-stone-100 text-stone-800',
                            };
                        @endphp
                        <tr class="hover:bg-[#faf8f5] transition">
                            <td class="px-5 py-3.5 font-bold text-[#2c241e]">
                                {{ $order->invoice_number }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#2c241e]">{{ $order->customer_name ?? 'N/A' }}</div>
                                <div class="text-xs text-[#7c6655]">{{ $order->branch?->name ?? 'No branch' }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-[#4a2c18] font-mono text-xs">
                                {{ $order->customer_number ?? '—' }}
                            </td>
                            <td class="px-5 py-3.5 text-[#7c6655]">
                                {{ optional($order->ordered_at ?? $order->created_at)->format('Y-m-d H:i') }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right font-semibold text-[#2c241e]">
                                ${{ number_format((float) $order->total_amount, 2) }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('orders.show', $order) }}"
                                       class="px-2.5 py-1.5 rounded-md bg-[#f5f1ea] hover:bg-[#e6ddd3] text-[#2c241e] text-xs font-semibold transition">
                                        View
                                    </a>
                                    <a href="{{ route('orders.edit', $order) }}"
                                       class="px-2.5 py-1.5 rounded-md bg-[#6f4e37] hover:bg-[#4a2c18] text-white text-xs font-semibold transition">
                                        Edit
                                    </a>
                                    @if (auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('orders.destroy', $order) }}"
                                              onsubmit="return confirm('Move order {{ $order->invoice_number }} to Deleted Orders?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-md bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition cursor-pointer">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-[#7c6655]">
                                No active orders matched your search criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="px-5 py-4 border-t border-[#e0d6cc] bg-[#faf8f5]">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection