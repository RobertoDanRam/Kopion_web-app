<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login - Kopion & La Capital del Café</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f5f1ea] min-h-screen flex items-center justify-center p-4 text-[#2c241e]">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-extrabold text-[#4a2c18] tracking-tight">
                KOPION & La Capital del Café
            </h1>
            <p class="text-sm text-[#8c6d53] mt-1">Stationery & Coffee Shop Management</p>
        </div>

        <div class="bg-white shadow-lg rounded-xl p-8 border border-[#e0d6cc] border-t-4 border-t-[#6f4e37]">
            <div class="mb-6">
                <span class="inline-block bg-[#f5f1ea] text-[#6f4e37] border border-[#d7ccc8] text-xs font-semibold px-3 py-1 rounded-full mb-2">
                    Staff Portal Only
                </span>
                <h2 class="text-xl font-bold text-[#2c241e]">Administrative Sign In</h2>
                <p class="text-sm text-[#7c6655] mt-1">Enter your employee credentials to access the dashboard.</p>
            </div>

            @if (session('status'))
                <div class="mb-4 p-3 rounded-lg bg-[#e8f0e6] border border-[#c5d9c0] text-[#2d5a27] text-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-3 rounded-lg bg-[#f9e6e6] border border-[#e5c2c2] text-[#8b2626] text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold text-[#3e2723] mb-1">Employee Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="admin@kopion.com"
                        class="w-full rounded-lg border border-[#d7ccc8] bg-[#faf8f5] px-3.5 py-2.5 text-[#2c241e] focus:bg-white focus:outline-none focus:border-[#6f4e37]"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-[#3e2723] mb-1">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        placeholder="••••••••"
                        class="w-full rounded-lg border border-[#d7ccc8] bg-[#faf8f5] px-3.5 py-2.5 text-[#2c241e] focus:bg-white focus:outline-none focus:border-[#6f4e37]"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-[#6f4e37] hover:bg-[#5a3e2b] text-white font-semibold py-2.5 rounded-lg transition cursor-pointer"
                >
                    Sign In
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-[#e0d6cc] text-center">
                <p class="text-xs text-[#7c6655] mb-1">Are you a customer checking an order?</p>
                <a href="{{ route('home') }}" class="text-sm font-semibold text-[#6f4e37] hover:text-[#4a2c18] hover:underline">
                    ← Go to Track Your Order
                </a>
            </div>
        </div>
    </div>
</body>
</html>