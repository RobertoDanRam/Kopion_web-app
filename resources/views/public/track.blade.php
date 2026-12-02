<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Tracking | Kopion &amp; La Capital del Caf?</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#f4f1ea] text-[#2c241e]">
    <main class="mx-auto max-w-3xl px-4 py-10">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-3xl font-bold">Kopion Order Tracking</h1>
            @if (auth()->user()?->is_active && auth()->user()->hasAnyRole(\App\Models\Role::STAFF))
                <a href="{{ route('dashboard') }}" class="font-semibold text-[#6f4e37] underline">Dashboard</a>
            @elseif (auth()->guest())
                <a href="{{ route('login') }}" class="font-semibold text-[#6f4e37] underline">Staff sign in</a>
            @endif
        </div>
        <p class="mt-2 text-[#7c6655]">Enter your invoice number, customer number, or both.</p>

        <form action="{{ route(request()->routeIs('home') ? 'home' : 'orders.track') }}" method="get" class="mt-6 grid gap-4 rounded-xl border border-[#e0d6cc] bg-white p-6 sm:grid-cols-2">
            <label class="grid gap-1 text-sm font-medium">
                Invoice number
                <input name="invoice_number" value="{{ $invoiceNumber }}" class="rounded-lg border border-[#d7ccc8] px-3 py-2">
            </label>
            <label class="grid gap-1 text-sm font-medium">
                Customer number
                <input name="customer_number" value="{{ $customerNumber }}" class="rounded-lg border border-[#d7ccc8] px-3 py-2">
            </label>
            <button type="submit" class="justify-self-start rounded-lg bg-[#6f4e37] px-4 py-2 font-semibold text-white sm:col-span-2">
                Track order
            </button>
        </form>

        @if ($order)
            <section class="mt-6 rounded-xl border border-[#e0d6cc] bg-white p-6" aria-labelledby="order-status">
                <h2 id="order-status" class="text-xl font-bold">Order {{ $order->invoice_number }}</h2>
                <p class="mt-1">Status: {{ $order->status }}</p>
                @if ($order->branch)
                    <p class="mt-1">Branch: {{ $order->branch->name }}</p>
                @endif

                <ol class="mt-5 space-y-2">
                    @foreach ($stages as $stage)
                        @php
                            [$dotColor, $activeColors] = match ($stage['key']) {
                                'Ordered' => ['bg-[#b91c1c]', 'border-[#b91c1c] bg-[#fee2e2]'],
                                'In process' => ['bg-[#c2410c]', 'border-[#c2410c] bg-[#ffedd5]'],
                                'In route' => ['bg-[#ca8a04]', 'border-[#ca8a04] bg-[#fef9c3]'],
                                'Delivered' => ['bg-[#15803d]', 'border-[#15803d] bg-[#dcfce7]'],
                            };
                        @endphp
                        <li @if ($loop->index === $currentStageIndex) aria-current="step" @endif
                            class="rounded-lg border p-3 {{ $loop->index === $currentStageIndex ? $activeColors : 'border-[#e0d6cc]' }}">
                            <p class="flex items-center gap-2 font-semibold">
                                <span aria-hidden="true" class="h-3 w-3 shrink-0 rounded-full {{ $dotColor }}"></span>
                                {{ $stage['title'] }}
                                @if ($loop->index < $currentStageIndex)
                                    <span class="text-sm font-normal">(Completed)</span>
                                @elseif ($loop->index === $currentStageIndex)
                                    <span class="text-sm font-normal">(Current)</span>
                                @endif
                            </p>
                            <p class="text-sm text-[#7c6655]">{{ $stage['description'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>
        @elseif ($searched)
            <p role="status" class="mt-6 rounded-lg border border-[#e0d6cc] bg-white p-4">{{ $notFoundMessage }}</p>
        @endif
    </main>
</body>
</html>
