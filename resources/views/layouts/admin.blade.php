<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Kopion & La Capital del Café</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
</head>
<body class="bg-[#f5f1ea] min-h-screen flex flex-col text-[#2c241e]">
    @php
        $currentUser = auth()->user()->loadMissing('role');
        $roleName = $currentUser->role?->name;
    @endphp

    {{-- Master Navbar (Heredado en todas las pantallas administrativas) --}}
    <nav class="bg-[#2c241e] text-[#faf8f5] shadow-md border-b border-[#4a2c18]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 min-h-16 py-2.5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-5 lg:gap-6">
                <a href="{{ route('dashboard') }}" class="font-extrabold text-lg tracking-tight text-white">
                    KOPION <span class="text-[#d6ccc2] font-normal text-sm">| Staff</span>
                </a>

                <div class="flex flex-wrap items-center gap-4 lg:gap-5 text-sm">
                    <a href="{{ route('dashboard') }}"
                       class="transition {{ request()->routeIs('dashboard') ? 'text-[#e6ccb2] font-semibold underline underline-offset-4' : 'text-[#d6ccc2] hover:text-white' }}">
                        Dashboard
                    </a>

                    @if ($currentUser->isAdmin())
                        <a href="{{ route('admin.users.index') }}"
                           class="transition {{ request()->routeIs('admin.users.*') ? 'text-[#e6ccb2] font-semibold underline underline-offset-4' : 'text-[#d6ccc2] hover:text-white' }}">
                            User Management
                        </a>
                        <a href="{{ route('modules.approvals') }}"
                           class="transition {{ request()->routeIs('modules.approvals') ? 'text-[#e6ccb2] font-semibold underline underline-offset-4' : 'text-[#d6ccc2] hover:text-white' }}">
                            Approvals
                        </a>
                    @endif

                    @if ($currentUser->hasAnyRole(\App\Models\Role::INVENTORY))
                        <a href="{{ route('modules.inventory') }}"
                           class="transition {{ request()->routeIs('modules.inventory') ? 'text-[#e6ccb2] font-semibold underline underline-offset-4' : 'text-[#d6ccc2] hover:text-white' }}">
                            Smart Inventory
                        </a>
                    @endif

                    @if ($currentUser->hasAnyRole(\App\Models\Role::SALES))
                        <a href="{{ route('orders.index') }}"
                           class="transition {{ request()->routeIs('orders.index', 'orders.create', 'orders.show', 'orders.edit') ? 'text-[#e6ccb2] font-semibold underline underline-offset-4' : 'text-[#d6ccc2] hover:text-white' }}">
                            Orders
                        </a>
                    @endif

                    @if ($currentUser->hasAnyRole(\App\Models\Role::STAFF))
                        <a href="{{ route('orders.lifecycle') }}"
                           class="transition {{ request()->routeIs('orders.lifecycle*') ? 'text-[#e6ccb2] font-semibold underline underline-offset-4' : 'text-[#d6ccc2] hover:text-white' }}">
                            Order Lifecycle
                        </a>
                    @endif

                    @if ($currentUser->isAdmin())
                        <a href="{{ route('orders.deleted') }}"
                           class="transition {{ request()->routeIs('orders.deleted') ? 'text-[#e6ccb2] font-semibold underline underline-offset-4' : 'text-[#d6ccc2] hover:text-white' }}">
                            Deleted Orders
                        </a>
                    @endif
                    <a href="{{ route('orders.track') }}" class="text-[#d6ccc2] hover:text-white">Public Tracking</a>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right leading-tight">
                    <div class="text-sm font-semibold text-white">{{ $currentUser->name }}</div>
                    <span class="inline-block text-xs px-2 py-0.5 rounded bg-[#6f4e37] text-[#faf8f5] font-medium">
                        {{ $roleName }}
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-[#4a2c18] hover:bg-[#6f4e37] border border-[#8c6d53] text-white text-xs font-semibold px-3.5 py-2 rounded-lg transition cursor-pointer">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- Contenido dinámico de cada vista (@section('content')) --}}
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @unless (request()->routeIs('orders.lifecycle'))
            @if (session('success'))
                <p role="status" class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</p>
            @endif
            @if (session('error'))
                <p role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">{{ session('error') }}</p>
            @endif
        @endunless
        @yield('content')
    </main>

    {{-- Sticky Footer (Pegado abajo con Flexbox en todas las pantallas) --}}
    <footer class="bg-[#2c241e] text-[#d6ccc2] border-t border-[#4a2c18] mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs">
            <div>
                <span class="font-semibold text-white">EL KOPION S.A. DE C.V. &amp; La Capital del Café</span>
                <span class="mx-1.5 text-[#8c6d53]">&bull;</span>
                <span>Operative Web &amp; CRM System (ESCA &amp; CECyT 1)</span>
            </div>
            <div class="text-[#d6ccc2]">
                Developed by <span class="font-semibold text-[#e6ccb2]">Roberto Daniel Ramos</span> &bull; LFPDPPP Compliant
            </div>
        </div>
    </footer>
</body>
</html>