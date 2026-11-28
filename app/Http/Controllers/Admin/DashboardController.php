<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Role;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user()->load(['role', 'branch']);

        $stats = [
            'active_employees' => User::whereHas('role', fn ($query) => $query->whereIn('name', Role::STAFF))
                ->where('is_active', true)->count(),
            'total_orders' => Order::count(),
        ];

        return view('admin.dashboard', compact('user', 'stats'));
    }

    public function smartPrint()
    {
        $orders = Order::latest()->take(10)->get();
        $customers = User::pluck('name', 'id');

        return view('admin.module', [
            'title' => 'Smart-Print Queue & Orders',
            'subtitle' => 'Manage customer printing requests, tickets, and order statuses.',
            'allowedRoles' => implode(', ', Role::SALES),
            'orders' => $orders,
            'customers' => $customers,
        ]);
    }

    public function inventory()
    {
        return view('admin.module', [
            'title' => 'Smart Inventory & Catalog',
            'subtitle' => 'Manage retail products (stationery & cafeteria), internal store supplies, prices, and promotions.',
            'allowedRoles' => implode(', ', Role::INVENTORY),
            'orders' => collect(),
            'customers' => collect(),
        ]);
    }

    public function approvals()
    {
        return view('admin.module', [
            'title' => 'One-Click Managerial Approvals',
            'subtitle' => 'Review and authorize branch restock requests, cash vouchers, and global financial reports.',
            'allowedRoles' => Role::ADMIN.' only',
            'orders' => collect(),
            'customers' => collect(),
        ]);
    }
}
