@extends('layouts.admin')

@section('title', 'Create Order')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#2c241e]">Create New Order</h1>
                <p class="text-sm text-[#7c6655] mt-1">
                    New orders receive a consecutive invoice number and start automatically as <strong>Ordered</strong>.
                </p>
            </div>
            <a href="{{ route('orders.index') }}"
               class="text-sm font-semibold text-[#6f4e37] hover:underline">
                ← Back to Orders
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <p class="font-bold mb-1">Please fix the following errors:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('orders.store') }}"
              class="bg-white rounded-xl shadow-sm border border-[#e0d6cc] border-t-4 border-t-[#6f4e37] p-6 space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-[#faf8f5] p-4 rounded-lg border border-[#e0d6cc]">
                <div>
                    <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Consecutive Invoice Number</label>
                    <input type="text" value="{{ $nextInvoiceNumber }}" readonly
                           class="w-full rounded-lg border border-[#d7ccc8] bg-[#f5f1ea] px-3 py-2 text-sm font-bold text-[#2c241e]">
                    <p class="text-xs text-[#7c6655] mt-1">Auto-assigned upon saving.</p>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Initial Order Status</label>
                    <input type="text" value="Ordered" readonly
                           class="w-full rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-sm font-bold text-amber-900">
                    <p class="text-xs text-[#7c6655] mt-1">Default status enforced automatically.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Customer / Company Name *</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" required
                           placeholder="e.g. Distribuidora Politécnica S.A."
                           class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm focus:outline-none focus:border-[#6f4e37]">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Unique Customer Number *</label>
                    <input type="text" name="customer_number" value="{{ old('customer_number') }}" required
                           placeholder="e.g. CUST-2026"
                           class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm focus:outline-none focus:border-[#6f4e37]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Customer Fiscal Information *</label>
                <textarea name="fiscal_info" rows="2" required
                          placeholder="RFC / Tax ID, Razón Social, Código Postal, Régimen Fiscal"
                          class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm focus:outline-none focus:border-[#6f4e37]">{{ old('fiscal_info') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Date & Time of Order *</label>
                    <input type="datetime-local" name="ordered_at"
                           value="{{ old('ordered_at', now()->format('Y-m-d\TH:i')) }}" required
                           class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm focus:outline-none focus:border-[#6f4e37]">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Branch *</label>
                    <select name="branch_id" required
                            class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm bg-white focus:outline-none focus:border-[#6f4e37]">
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(old('branch_id', auth()->user()->branch_id) == $branch->id)>
                                {{ $branch->name }} ({{ $branch->branch_type }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Delivery Address *</label>
                <input type="text" name="delivery_address" value="{{ old('delivery_address') }}" required
                       placeholder="Street, building, room/floor, references"
                       class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm focus:outline-none focus:border-[#6f4e37]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Total Amount ($)</label>
                    <input type="number" step="0.01" min="0" name="total_amount" value="{{ old('total_amount', '0.00') }}"
                           class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm focus:outline-none focus:border-[#6f4e37]">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Linked Customer Account (Optional)</label>
                    <select name="user_id"
                            class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm bg-white focus:outline-none focus:border-[#6f4e37]">
                        <option value="">— Walk-in / External Customer —</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('user_id') == $customer->id)>
                                {{ $customer->name }} ({{ $customer->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-[#7c6655] mb-1">Notes / Additional Information</label>
                <textarea name="notes" rows="3"
                          placeholder="Printing specs, paper type, delivery instructions..."
                          class="w-full rounded-lg border border-[#d7ccc8] px-3 py-2 text-sm focus:outline-none focus:border-[#6f4e37]">{{ old('notes') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#e0d6cc]">
                <a href="{{ route('orders.index') }}"
                   class="px-4 py-2 rounded-lg border border-[#d7ccc8] text-sm font-semibold text-[#7c6655] hover:bg-[#f5f1ea] transition">
                    Cancel
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-[#6f4e37] hover:bg-[#4a2c18] text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                    Save Order
                </button>
            </div>
        </form>
    </div>
@endsection