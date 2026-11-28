@extends('layouts.admin')

@section('title', 'Edit Order ' . $order->invoice_number)

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#2c241e]">Edit Order {{ $order->invoice_number }}</h1>
                <p class="text-sm text-[#7c6655] mt-1">
                    @if ($canEditAllFields)
                        Admin permissions: you may modify all fields of this order.
                    @else
                        Collaborator permissions: you may update status, delivery address, total amount, and notes.
                    @endif
                </p>
            </div>
            <a href="{{ route('orders.show', $order) }}"
               class="text-sm font-semibold text-[#6f4e37] hover:underline">
                ← Back to Details
            </a>
        </div>

        @if ($order->trashed())
            <div class="mb-5 p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 text-sm font-medium">
                This order is currently logically deleted. You may edit its information here and restore it afterwards.
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('orders.update', $order) }}"
              class="bg-white rounded-xl shadow-sm border border-[#e0d6cc] border-t-4 border-t-[#6f4e37] p-6 space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Invoice Number</label>
                    <input type="text" value="{{ $order->invoice_number }}" readonly
                           class="w-full rounded-lg border border-[#d7ccc8] bg-[#f5f1ea] px-3 py-2 text-sm font-bold text-[#2c241e]">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Order Status *</label>
                    <select name="status" required
                            class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm bg-white font-semibold focus:outline-none focus:border-[#6f4e37]">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', $order->status) === $status)>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Customer / Company Name</label>
                    <input type="text" name="customer_name"
                           value="{{ old('customer_name', $order->customer_name) }}"
                           @disabled(! $canEditAllFields)
                           class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm {{ $canEditAllFields ? 'focus:outline-none focus:border-[#6f4e37]' : 'bg-[#f5f1ea] text-[#7c6655]' }}">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Unique Customer Number</label>
                    <input type="text" name="customer_number"
                           value="{{ old('customer_number', $order->customer_number) }}"
                           @disabled(! $canEditAllFields)
                           class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm {{ $canEditAllFields ? 'focus:outline-none focus:border-[#6f4e37]' : 'bg-[#f5f1ea] text-[#7c6655]' }}">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Customer Fiscal Information</label>
                <textarea name="fiscal_info" rows="2" @disabled(! $canEditAllFields)
                          class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm {{ $canEditAllFields ? 'focus:outline-none focus:border-[#6f4e37]' : 'bg-[#f5f1ea] text-[#7c6655]' }}">{{ old('fiscal_info', $order->fiscal_info) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Date & Time of Order</label>
                    <input type="datetime-local" name="ordered_at"
                           value="{{ old('ordered_at', optional($order->ordered_at ?? $order->created_at)->format('Y-m-d\TH:i')) }}"
                           @disabled(! $canEditAllFields)
                           class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm {{ $canEditAllFields ? 'focus:outline-none focus:border-[#6f4e37]' : 'bg-[#f5f1ea] text-[#7c6655]' }}">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Branch</label>
                    <select name="branch_id" @disabled(! $canEditAllFields)
                            class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm {{ $canEditAllFields ? 'bg-white focus:outline-none focus:border-[#6f4e37]' : 'bg-[#f5f1ea] text-[#7c6655]' }}">
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(old('branch_id', $order->branch_id) == $branch->id)>
                                {{ $branch->name }} ({{ $branch->branch_type }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Delivery Address *</label>
                <input type="text" name="delivery_address"
                       value="{{ old('delivery_address', $order->delivery_address) }}" required
                       class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm focus:outline-none focus:border-[#6f4e37]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Total Amount ($)</label>
                    <input type="number" step="0.01" min="0" name="total_amount"
                           value="{{ old('total_amount', $order->total_amount) }}"
                           class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm focus:outline-none focus:border-[#6f4e37]">
                </div>

                @if ($canEditAllFields)
                    <div>
                        <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Linked Customer Account</label>
                        <select name="user_id"
                                class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm bg-white focus:outline-none focus:border-[#6f4e37]">
                            <option value="">— None —</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" @selected(old('user_id', $order->user_id) == $customer->id)>
                                    {{ $customer->name }} ({{ $customer->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Notes / Additional Information</label>
                <textarea name="notes" rows="3"
                          class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm focus:outline-none focus:border-[#6f4e37]">{{ old('notes', $order->notes) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#e0d6cc]">
                <a href="{{ route('orders.show', $order) }}"
                   class="px-4 py-2 rounded-lg border border-[#d7ccc8] text-sm font-semibold text-[#7c6655] hover:bg-[#f5f1ea] transition">
                    Cancel
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-[#6f4e37] hover:bg-[#4a2c18] text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                    Update Order
                </button>
            </div>
        </form>
    </div>
@endsection