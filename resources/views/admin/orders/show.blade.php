@extends('layouts.admin')

@section('title', 'Order ' . $order->invoice_number)

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-[#2c241e]">Order {{ $order->invoice_number }}</h1>
                    @if ($order->trashed())
                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-800 text-xs font-bold">
                            LOGICAL DELETE
                        </span>
                    @endif
                </div>
                <p class="text-sm text-[#7c6655] mt-1">
                    Order ID #{{ $order->id }} · Branch: {{ $order->branch?->name ?? 'N/A' }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ $order->trashed() ? route('orders.deleted') : route('orders.index') }}"
                   class="px-3.5 py-2 rounded-lg border border-[#d7ccc8] bg-white text-sm font-semibold text-[#4a2c18] hover:bg-[#f5f1ea] transition">
                    ← Back
                </a>

                <a href="{{ route('orders.edit', $order) }}"
                   class="px-4 py-2 rounded-lg bg-[#6f4e37] hover:bg-[#4a2c18] text-white text-sm font-semibold transition">
                    Edit Order
                </a>

                @if (auth()->user()->isAdmin())
                    @if ($order->trashed())
                        <form method="POST" action="{{ route('orders.restore', $order) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition cursor-pointer">
                                Restore Order
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('orders.destroy', $order) }}"
                              onsubmit="return confirm('Logically delete order {{ $order->invoice_number }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition cursor-pointer">
                                Delete Order
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </div>

        @if (session('success'))
            <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-[#e0d6cc] border-t-4 border-t-[#6f4e37] p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                <div>
                    <p class="text-xs font-bold uppercase text-[#7c6655]">Invoice Number</p>
                    <p class="text-base font-bold text-[#2c241e] mt-1">{{ $order->invoice_number }}</p>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase text-[#7c6655]">Current Status</p>
                    <p class="mt-1">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-[#f5f1ea] border border-[#d7ccc8] text-[#2c241e]">
                            {{ $order->status }}
                        </span>
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase text-[#7c6655]">Customer / Company Name</p>
                    <p class="font-medium text-[#2c241e] mt-1">{{ $order->customer_name ?? 'N/A' }}</p>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase text-[#7c6655]">Unique Customer Number</p>
                    <p class="font-mono text-[#2c241e] mt-1">{{ $order->customer_number ?? 'N/A' }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-xs font-bold uppercase text-[#7c6655]">Customer Fiscal Information</p>
                    <p class="text-[#2c241e] mt-1 whitespace-pre-line">{{ $order->fiscal_info ?? 'N/A' }}</p>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase text-[#7c6655]">Date & Time of Order</p>
                    <p class="text-[#2c241e] mt-1">{{ optional($order->ordered_at ?? $order->created_at)->format('Y-m-d H:i') }}</p>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase text-[#7c6655]">Total Amount</p>
                    <p class="text-base font-bold text-[#2c241e] mt-1">${{ number_format((float) $order->total_amount, 2) }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-xs font-bold uppercase text-[#7c6655]">Delivery Address</p>
                    <p class="text-[#2c241e] mt-1">{{ $order->delivery_address ?? 'N/A' }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-xs font-bold uppercase text-[#7c6655]">Notes / Additional Information</p>
                    <p class="text-[#2c241e] mt-1 whitespace-pre-line">{{ $order->notes ?: 'No additional notes.' }}</p>
                </div>

                <div class="pt-4 border-t border-[#efe9e2]">
                    <p class="text-xs font-bold uppercase text-[#7c6655]">Registered By</p>
                    <p class="text-[#2c241e] mt-1">{{ $order->employee?->name ?? 'System / Seeded' }}</p>
                </div>

                <div class="pt-4 border-t border-[#efe9e2]">
                    <p class="text-xs font-bold uppercase text-[#7c6655]">Deletion Status</p>
                    <p class="text-[#2c241e] mt-1">
                        @if ($order->trashed())
                            Logically deleted on {{ $order->deleted_at->format('Y-m-d H:i') }}
                        @else
                            Active
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection