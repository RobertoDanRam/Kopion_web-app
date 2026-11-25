@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[#2c241e]">User & Role Management</h1>
            <p class="text-sm text-[#7c6655]">Only Administrators can register employees, edit details, assign roles, or change account status.</p>
        </div>
        <button onclick="openCreateModal()" class="bg-[#6f4e37] hover:bg-[#5a3e2b] text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition cursor-pointer">
            + Register New Employee
        </button>
    </div>

    @if (session('success'))
        <div class="mb-4 p-3 rounded-lg bg-[#e8f0e6] border border-[#c5d9c0] text-[#2d5a27] text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 p-3 rounded-lg bg-[#f9e6e6] border border-[#e5c2c2] text-[#8b2626] text-sm">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-[#f9e6e6] border border-[#e5c2c2] text-[#8b2626] text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-[#e0d6cc] overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#faf8f5] border-b border-[#e0d6cc] text-xs uppercase text-[#7c6655]">
                    <th class="py-3 px-4">ID</th>
                    <th class="py-3 px-4">Name</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">Role</th>
                    <th class="py-3 px-4">Branch</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#efe9e1] text-sm">
                @foreach ($users as $user)
                    <tr class="hover:bg-[#faf8f5]">
                        <td class="py-3 px-4 font-mono text-xs text-[#7c6655]">#{{ $user->id }}</td>
                        <td class="py-3 px-4 font-semibold text-[#2c241e]">{{ $user->name }}</td>
                        <td class="py-3 px-4 text-[#5c493b]">{{ $user->email }}</td>
                        <td class="py-3 px-4">
                            @php
                                $badgeColor = match($user->role?->name) {
                                    'Admin' => 'bg-[#2c241e] text-[#faf8f5]',
                                    'Editor' => 'bg-[#6f4e37] text-white',
                                    'Collaborator' => 'bg-[#e6ddd3] text-[#2c241e]',
                                    default => 'bg-[#f5f1ea] text-[#7c6655] border border-[#d7ccc8]',
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeColor }}">
                                {{ $user->role?->name ?? 'Unknown' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-[#5c493b]">{{ $user->branch?->name ?? '—' }}</td>
                        <td class="py-3 px-4">
                            @if ($user->is_active)
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#e8f0e6] text-[#2d5a27] border border-[#c5d9c0]">Active</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#f9e6e6] text-[#8b2626] border border-[#e5c2c2]">Inactive</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                            @if (! $user->isCustomer())
                                <button
                                    onclick='openEditModal(@json($user))'
                                    class="text-xs font-semibold px-3 py-1.5 rounded bg-[#ebe3d8] hover:bg-[#dfd3c3] text-[#2c241e] cursor-pointer"
                                >
                                    Edit
                                </button>
                            @endif

                            @if ($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle', $user) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="text-xs font-semibold px-3 py-1.5 rounded cursor-pointer {{ $user->is_active ? 'bg-[#f9e6e6] hover:bg-[#f2d2d2] text-[#8b2626]' : 'bg-[#e8f0e6] hover:bg-[#d8e6d5] text-[#2d5a27]' }}"
                                    >
                                        {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-[#8c6d53] italic">Current Admin</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Modal Crear Empleado --}}
    <div id="createModal" class="hidden fixed inset-0 bg-black/60 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl border border-[#e0d6cc] border-t-4 border-t-[#6f4e37]">
            <h2 class="text-lg font-bold text-[#2c241e] mb-4">Register New Employee</h2>
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-[#3e2723] mb-1">Full Name</label>
                    <input type="text" name="name" required class="w-full rounded-lg border border-[#d7ccc8] bg-[#faf8f5] px-3 py-2 text-sm focus:bg-white focus:outline-none focus:border-[#6f4e37]">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#3e2723] mb-1">Email</label>
                    <input type="email" name="email" required class="w-full rounded-lg border border-[#d7ccc8] bg-[#faf8f5] px-3 py-2 text-sm focus:bg-white focus:outline-none focus:border-[#6f4e37]">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#3e2723] mb-1">Password (min. 6 chars)</label>
                    <input type="password" name="password" required minlength="6" class="w-full rounded-lg border border-[#d7ccc8] bg-[#faf8f5] px-3 py-2 text-sm focus:bg-white focus:outline-none focus:border-[#6f4e37]">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#3e2723] mb-1">Assigned Role</label>
                    <select name="role_id" required class="w-full rounded-lg border border-[#d7ccc8] bg-[#faf8f5] px-3 py-2 text-sm focus:bg-white focus:outline-none focus:border-[#6f4e37]">
                        @foreach ($employeeRoles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#3e2723] mb-1">Branch (Optional)</label>
                    <select name="branch_id" class="w-full rounded-lg border border-[#d7ccc8] bg-[#faf8f5] px-3 py-2 text-sm focus:bg-white focus:outline-none focus:border-[#6f4e37]">
                        <option value="">— No specific branch —</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name ?? ('Branch #' . $branch->id) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModals()" class="px-4 py-2 text-sm rounded-lg border border-[#d7ccc8] text-[#5c493b] hover:bg-[#f5f1ea] cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-sm rounded-lg bg-[#6f4e37] hover:bg-[#5a3e2b] text-white font-semibold cursor-pointer">Save Employee</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Editar Empleado --}}
    <div id="editModal" class="hidden fixed inset-0 bg-black/60 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl border border-[#e0d6cc] border-t-4 border-t-[#6f4e37]">
            <h2 class="text-lg font-bold text-[#2c241e] mb-4">Edit Employee</h2>
            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-semibold text-[#3e2723] mb-1">Full Name</label>
                    <input id="edit_name" type="text" name="name" required class="w-full rounded-lg border border-[#d7ccc8] bg-[#faf8f5] px-3 py-2 text-sm focus:bg-white focus:outline-none focus:border-[#6f4e37]">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#3e2723] mb-1">Email</label>
                    <input id="edit_email" type="email" name="email" required class="w-full rounded-lg border border-[#d7ccc8] bg-[#faf8f5] px-3 py-2 text-sm focus:bg-white focus:outline-none focus:border-[#6f4e37]">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#3e2723] mb-1">New Password (leave blank to keep current)</label>
                    <input type="password" name="password" minlength="6" class="w-full rounded-lg border border-[#d7ccc8] bg-[#faf8f5] px-3 py-2 text-sm focus:bg-white focus:outline-none focus:border-[#6f4e37]">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#3e2723] mb-1">Assigned Role</label>
                    <select id="edit_role_id" name="role_id" required class="w-full rounded-lg border border-[#d7ccc8] bg-[#faf8f5] px-3 py-2 text-sm focus:bg-white focus:outline-none focus:border-[#6f4e37]">
                        @foreach ($employeeRoles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#3e2723] mb-1">Branch</label>
                    <select id="edit_branch_id" name="branch_id" class="w-full rounded-lg border border-[#d7ccc8] bg-[#faf8f5] px-3 py-2 text-sm focus:bg-white focus:outline-none focus:border-[#6f4e37]">
                        <option value="">— No specific branch —</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name ?? ('Branch #' . $branch->id) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModals()" class="px-4 py-2 text-sm rounded-lg border border-[#d7ccc8] text-[#5c493b] hover:bg-[#f5f1ea] cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-sm rounded-lg bg-[#6f4e37] hover:bg-[#5a3e2b] text-white font-semibold cursor-pointer">Update Employee</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCreateModal() {
            document.getElementById('createModal').classList.remove('hidden');
        }
        function openEditModal(user) {
            document.getElementById('editForm').action = `/admin/users/${user.id}`;
            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_role_id').value = user.role_id;
            document.getElementById('edit_branch_id').value = user.branch_id ?? '';
            document.getElementById('editModal').classList.remove('hidden');
        }
        function closeModals() {
            document.getElementById('createModal').classList.add('hidden');
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
@endsection