<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Order;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderManagementController extends Controller
{
    public function index(Request $request)
    {
        $orders = $this->applyFilters(
            Order::with(['branch', 'employee', 'customer'])->latest('ordered_at')->latest('id'),
            $request
        )->paginate(15)->withQueryString();

        $deletedCount = Order::onlyTrashed()->count();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => Order::STATUSES,
            'deletedCount' => $deletedCount,
        ]);
    }

    public function create()
    {
        return view('admin.orders.create', [
            'nextInvoiceNumber' => Order::generateNextInvoiceNumber(),
            'branches' => Branch::orderBy('id')->get(),
            'customers' => User::whereRelation('role', 'name', Role::CUSTOMER)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_number' => ['required', 'string', 'max:50'],
            'fiscal_info' => ['required', 'string', 'max:1000'],
            'ordered_at' => ['required', 'date'],
            'delivery_address' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'total_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $order = Order::create([
            'invoice_number' => Order::generateNextInvoiceNumber(),
            'customer_name' => $validated['customer_name'],
            'customer_number' => $validated['customer_number'],
            'fiscal_info' => $validated['fiscal_info'],
            'ordered_at' => $validated['ordered_at'],
            'delivery_address' => $validated['delivery_address'],
            'notes' => $validated['notes'] ?? null,
            'branch_id' => $validated['branch_id'],
            'user_id' => $validated['user_id'] ?? null,
            'employee_id' => $request->user()->id,
            'total_amount' => $validated['total_amount'] ?? 0,
            'status' => Order::STATUS_ORDERED, // Siempre nace en "Ordered"
        ]);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Order {$order->invoice_number} created successfully with status Ordered.");
    }

    public function show(Request $request, Order $order)
    {
        if ($order->trashed() && ! $request->user()->isAdmin()) {
            abort(403, 'Only Administrators can inspect deleted orders.');
        }

        $order->load(['branch', 'employee', 'customer']);

        return view('admin.orders.show', compact('order'));
    }

    public function edit(Request $request, Order $order)
    {
        if ($order->trashed() && ! $request->user()->isAdmin()) {
            abort(403, 'Only Administrators can edit deleted orders.');
        }

        return view('admin.orders.edit', [
            'order' => $order,
            'statuses' => Order::STATUSES,
            'branches' => Branch::orderBy('id')->get(),
            'customers' => User::whereRelation('role', 'name', Role::CUSTOMER)->orderBy('name')->get(),
            'canEditAllFields' => $request->user()->isAdmin(),
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $user = $request->user();

        if ($order->trashed() && ! $user->isAdmin()) {
            abort(403, 'Only Administrators can edit deleted orders.');
        }

        if ($user->isAdmin()) {
            // Admin puede modificar todos los campos de la orden
            $validated = $request->validate([
                'customer_name' => ['required', 'string', 'max:255'],
                'customer_number' => ['required', 'string', 'max:50'],
                'fiscal_info' => ['required', 'string', 'max:1000'],
                'ordered_at' => ['required', 'date'],
                'delivery_address' => ['required', 'string', 'max:255'],
                'notes' => ['nullable', 'string', 'max:2000'],
                'branch_id' => ['required', 'integer', 'exists:branches,id'],
                'user_id' => ['nullable', 'integer', 'exists:users,id'],
                'total_amount' => ['nullable', 'numeric', 'min:0'],
                'status' => ['required', Rule::in(Order::STATUSES)],
            ]);

            $order->update([
                'customer_name' => $validated['customer_name'],
                'customer_number' => $validated['customer_number'],
                'fiscal_info' => $validated['fiscal_info'],
                'ordered_at' => $validated['ordered_at'],
                'delivery_address' => $validated['delivery_address'],
                'notes' => $validated['notes'] ?? null,
                'branch_id' => $validated['branch_id'],
                'user_id' => $validated['user_id'] ?? null,
                'total_amount' => $validated['total_amount'] ?? 0,
                'status' => $validated['status'],
            ]);
        } else {
            // Collaborator solo puede modificar campos operativos
            $validated = $request->validate([
                'delivery_address' => ['required', 'string', 'max:255'],
                'notes' => ['nullable', 'string', 'max:2000'],
                'total_amount' => ['nullable', 'numeric', 'min:0'],
                'status' => ['required', Rule::in(Order::STATUSES)],
            ]);

            $order->update([
                'delivery_address' => $validated['delivery_address'],
                'notes' => $validated['notes'] ?? null,
                'total_amount' => $validated['total_amount'] ?? $order->total_amount,
                'status' => $validated['status'],
            ]);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Order {$order->invoice_number} updated successfully.");
    }

    public function destroy(Order $order)
    {
        $invoice = $order->invoice_number;
        $order->delete(); // Borrado lógico (SoftDelete)

        return redirect()
            ->route('orders.index')
            ->with('success', "Order {$invoice} moved to Deleted Orders (logical deletion).");
    }

    public function deleted(Request $request)
    {
        $orders = $this->applyFilters(
            Order::onlyTrashed()->with(['branch', 'employee', 'customer'])->latest('deleted_at'),
            $request
        )->paginate(15)->withQueryString();

        return view('admin.orders.deleted', [
            'orders' => $orders,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function restore(Order $order)
    {
        if (! $order->trashed()) {
            return redirect()
                ->route('orders.index')
                ->with('error', "Order {$order->invoice_number} is already active.");
        }

        $order->restore();

        return redirect()
            ->route('orders.index')
            ->with('success', "Order {$order->invoice_number} restored and back in active orders.");
    }

    private function applyFilters($query, Request $request)
    {
        return $query
            ->when($request->filled('invoice_number'), function ($q) use ($request) {
                $q->where('invoice_number', 'like', '%' . trim($request->string('invoice_number')) . '%');
            })
            ->when($request->filled('customer_number'), function ($q) use ($request) {
                $term = trim($request->string('customer_number'));
                $q->where(function ($sub) use ($term) {
                    $sub->where('customer_number', 'like', "%{$term}%")
                        ->orWhere('customer_name', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('date'), function ($q) use ($request) {
                $q->whereDate('ordered_at', $request->string('date'));
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->string('status'));
            });
    }
}