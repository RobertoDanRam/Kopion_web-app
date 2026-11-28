@extends('layouts.admin')

@section('title', 'Deleted Orders')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[#2c241e]">Deleted Orders (Logical Deletion)</h1>
            <p class="text-sm text-[#7c6655] mt-1">
                Inspect, search, edit, or restore logically deleted orders back to the active list.
            </p>
        </div>

        <a href="{{ route('orders.index') }}"
           class="px-4 py-2.5 rounded-lg bg-[#2c241e] hover:bg-[#4a2c18] text-white text-sm font-semibold transition">
            ← Back to Active Orders
        </a>
    </div>

    @if (session('success'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    {{-- Buscador de órdenes eliminadas --}}
    <form method="GET" action="{{ route('orders.deleted') }}"
          class="bg-white rounded-xl shadow-sm border border-[#e0d6cc] p-5 mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Invoice Number</label>
                <input type="text" name="invoice_number" value="{{ request('invoice_number') }}"
                       placeholder="e.g. KOP-00051"
                       class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm focus:outline-none focus:border-[#6f4e37]">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Customer # or Name</label>
                <input type="text" name="customer_number" value="{{ request('customer_number') }}"
                       placeholder="e.g. CUST-2026"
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
                    Search
                </button>
                <a href="{{ route('orders.deleted') }}"
                   class="px-3 py-2 rounded-lg border border-[#d7ccc8] text-sm text-[#7c6655] hover:bg-[#f5f1ea] transition">
                    Clear
                </a>
            </div>
        </div>
    </form>

    {{-- Tabla de eliminadas --}}
    <div class="bg-white rounded-xl shadow-sm border border-[#e0d6cc] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#e0d6cc] text-sm">
                <thead class="bg-[#faf8f5] text-[#7c6655] text-xs uppercase font-bold">
                    <tr>
                        <th class="px-5 py-3.5 text-left">Invoice #</th>
                        <th class="px-5 py-3.5 text-left">Customer</th>
                        <th class="px-5 py-3.5 text-left">Customer #</th>
                        <th class="px-5 py-3.5 text-left">Status</th>
                        <th class="px-5 py-3.5 text-left">Deleted At</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#efe9e2]">
                    @forelse ($orders as $order)
                        <tr class="bg-red-50/30 hover:bg-red-50/60 transition">
                            <td class="px-5 py-3.5 font-bold text-[#2c241e]">
                                {{ $order->invoice_number }}
                            </td>
                            <td class="px-5 py-3.5 text-[#2c241e]">
                                {{ $order->customer_name ?? 'N/A' }}
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-[#4a2c18]">
                                {{ $order->customer_number ?? '—' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-full bg-stone-200 text-stone-800 text-xs font-semibold">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-red-700 font-medium">
                                {{ $order->deleted_at->format('Y-m-d H:i') }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('orders.show', $order) }}"
                                       class="px-2.5 py-1.5 rounded-md bg-white border border-[#d7ccc8] hover:bg-[#f5f1ea] text-[#2c241e] text-xs font-semibold transition">
                                        View
                                    </a>
                                    <a href="{{ route('orders.edit', $order) }}"
                                       class="px-2.5 py-1.5 rounded-md bg-[#6f4e37] hover:bg-[#4a2c18] text-white text-xs font-semibold transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('orders.restore', $order) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition cursor-pointer">
                                            Restore
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-[#7c6655]">
                                No logically deleted orders found.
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