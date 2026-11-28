<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Kopion & La Capital del Café</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f5f1ea] min-h-screen text-[#2c241e]">
    @php
        $currentUser = auth()->user()->loadMissing('role');
        $roleName = $currentUser->role?->name;
    @endphp

    <nav class="bg-[#2c241e] text-[#faf8f5] shadow-md border-b border-[#4a2c18]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="font-extrabold text-lg tracking-tight text-white">
                    KOPION <span class="text-[#d6ccc2] font-normal text-sm">| Staff</span>
                </a>
                <div class="hidden md:flex items-center gap-5 text-sm">
                    <a href="{{ route('dashboard') }}" class="transition {{ request()->routeIs('dashboard') ? 'text-[#e6ccb2] font-semibold underline underline-offset-4' : 'text-[#d6ccc2] hover:text-white' }}">
                        Dashboard
                    </a>

                    @if ($currentUser->isAdmin())
                        <a href="{{ route('admin.users.index') }}" class="transition {{ request()->routeIs('admin.users.*') ? 'text-[#e6ccb2] font-semibold underline underline-offset-4' : 'text-[#d6ccc2] hover:text-white' }}">
                            User Management
                        </a>
                        <a href="{{ route('modules.approvals') }}" class="transition {{ request()->routeIs('modules.approvals') ? 'text-[#e6ccb2] font-semibold underline underline-offset-4' : 'text-[#d6ccc2] hover:text-white' }}">
                            Approvals
                        </a>
                    @endif

                    @if ($currentUser->hasAnyRole(\App\Models\Role::INVENTORY))
                        <a href="{{ route('modules.inventory') }}" class="transition {{ request()->routeIs('modules.inventory') ? 'text-[#e6ccb2] font-semibold underline underline-offset-4' : 'text-[#d6ccc2] hover:text-white' }}">
                            Smart Inventory
                        </a>
                    @endif

                    @if ($currentUser->hasAnyRole(\App\Models\Role::SALES))
                        <a href="{{ route('orders.index') }}" class="transition {{ request()->routeIs('orders.index', 'orders.create', 'orders.show', 'orders.edit') ? 'text-[#e6ccb2] font-semibold underline underline-offset-4' : 'text-[#d6ccc2] hover:text-white' }}">
                            Orders
                        </a>
                    @endif

                    @if ($currentUser->isAdmin())
                        <a href="{{ route('orders.deleted') }}" class="transition {{ request()->routeIs('orders.deleted') ? 'text-[#e6ccb2] font-semibold underline underline-offset-4' : 'text-[#d6ccc2] hover:text-white' }}">
                            Deleted Orders
                        </a>
                    @endif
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

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>
</body>
</html>