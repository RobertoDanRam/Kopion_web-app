@extends('layouts.admin')

@section('title', $title)

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-[#6f4e37]">Allowed Roles: {{ $allowedRoles }}</span>
            <h1 class="text-2xl font-bold text-[#2c241e] mt-1">{{ $title }}</h1>
            <p class="text-sm text-[#7c6655] mt-1">{{ $subtitle }}</p>
        </div>
        <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-[#6f4e37] hover:text-[#2c241e]">
            ← Back to Dashboard
        </a>
    </div>

    @if ($orders->isNotEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-[#e0d6cc] overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#faf8f5] border-b border-[#e0d6cc] text-xs uppercase text-[#7c6655]">
                        <th class="py-3 px-4">Order ID</th>
                        <th class="py-3 px-4">Invoice</th>
                        <th class="py-3 px-4">Customer</th>
                        <th class="py-3 px-4">Total</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#efe9e1]">
                    @foreach ($orders as $order)
                        <tr class="hover:bg-[#faf8f5]">
                            <td class="py-3 px-4 font-mono text-[#7c6655]">#{{ $order->id }}</td>
                            <td class="py-3 px-4 font-semibold text-[#2c241e]">{{ $order->invoice_number ?? ('ORD-' . $order->id) }}</td>
                            <td class="py-3 px-4 text-[#5c493b]">{{ $customers[$order->user_id] ?? ('Customer #' . $order->user_id) }}</td>
                            <td class="py-3 px-4 font-medium text-[#2c241e]">${{ number_format($order->total_amount ?? 0, 2) }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#e6ddd3] text-[#2c241e]">
                                    {{ $order->status ?? 'Pending' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-[#e0d6cc] border-t-4 border-t-[#6f4e37] p-8 text-center">
            <p class="text-[#5c493b] text-sm">
                Access verified for role <strong class="text-[#2c241e]">{{ auth()->user()->role?->name }}</strong>. This operational module is protected by server-side role middleware.
            </p>
        </div>
    @endif
@endsection