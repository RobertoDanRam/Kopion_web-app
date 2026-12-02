<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderLifecycleController extends Controller
{
    /**
     * Strict sequential order lifecycle transitions.
     */
    private const NEXT_STATUS = [
        'Ordered'    => 'In process',
        'In process' => 'In route',
        'In route'   => 'Delivered',
    ];

    /**
     * Role permissions per transition for KOPION.
     */
    private const TRANSITION_ROLES = [
        'Ordered->In process'  => ['editor', 'admin'],
        'In process->In route' => ['editor', 'admin'],
        'In route->Delivered'  => ['collaborator', 'admin'],
    ];

    /**
     * Display the Role-Based Order Lifecycle Board.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $roleKey = $this->resolveRoleKey($user);

        $query = Order::query()->latest();

        if (method_exists(Order::class, 'branch')) {
            $query->with('branch');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->input('search'));
            $query->where(function ($q) use ($term) {
                $q->where('invoice_number', 'like', "%{$term}%")
                  ->orWhere('customer_number', 'like', "%{$term}%")
                  ->orWhere('customer_name', 'like', "%{$term}%");
            });
        }

        $orders = $query->get();

        $counts = [
            'Ordered'    => Order::where('status', 'Ordered')->count(),
            'In process' => Order::where('status', 'In process')->count(),
            'In route'   => Order::where('status', 'In route')->count(),
            'Delivered'  => Order::where('status', 'Delivered')->count(),
        ];

        return view('orders.lifecycle', [
            'orders'          => $orders,
            'counts'          => $counts,
            'roleKey'         => $roleKey,
            'roleLabel'       => $this->getRoleDisplayLabel($roleKey),
            'nextStatusMap'   => self::NEXT_STATUS,
            'transitionRoles' => self::TRANSITION_ROLES,
            'selectedStatus'  => $request->input('status', ''),
            'searchTerm'      => $request->input('search', ''),
        ]);
    }

    /**
     * Advance an order to the next strict status according to the user's role.
     */
    public function advance(Request $request, Order $order)
    {
        $user = Auth::user();
        $roleKey = $this->resolveRoleKey($user);

        $request->validate([
            'target_status' => ['required', 'string', 'in:In process,In route,Delivered'],
        ]);

        $currentStatus = $order->status;
        $targetStatus = $request->input('target_status');

        // 1. Strict sequential transition validation (prevents skipping stages like Ordered -> Delivered)
        $expectedNext = self::NEXT_STATUS[$currentStatus] ?? null;

        if ($expectedNext === null) {
            return back()->with('error', "Order {$order->invoice_number} cannot advance from {$currentStatus}.");
        }

        if ($targetStatus !== $expectedNext) {
            return back()->with(
                'error',
                "Invalid status transition ({$currentStatus} → {$targetStatus}). Strict lifecycle requires: {$currentStatus} → {$expectedNext}."
            );
        }

        // 2. Role-based server-side authorization
        $transitionKey = "{$currentStatus}->{$targetStatus}";
        $allowedRoles = self::TRANSITION_ROLES[$transitionKey] ?? [];

        if (!in_array($roleKey, $allowedRoles, true)) {
            $requiredLabel = $this->getRequiredRoleLabel($transitionKey);

            abort(403, "Only {$requiredLabel} can move an order from {$currentStatus} to {$targetStatus}.");
        }

        // 3. Apply status update and log audit note
        $timestamp = now()->format('Y-m-d H:i');
        $auditLine = "[{$timestamp}] Status changed to {$targetStatus} by {$user->name} (" . $this->getRoleDisplayLabel($roleKey) . ").";

        $updated = Order::whereKey($order->id)
            ->where('status', $currentStatus)
            ->where('notes', $order->notes)
            ->update([
                'status' => $targetStatus,
                'notes' => trim(($order->notes ? $order->notes . "\n" : '') . $auditLine),
            ]);

        if (! $updated) {
            return back()->with('error', 'This order changed. Refresh the board and try again.');
        }

        return back()->with(
            'success',
            "Order {$order->invoice_number} successfully updated: {$currentStatus} → {$targetStatus}."
        );
    }

    /**
     * Optional Enhancement: Flag missing material/supplies (Editor / Admin only).
     */
    public function flagShortage(Request $request, Order $order)
    {
        $user = Auth::user();
        $roleKey = $this->resolveRoleKey($user);

        if (!in_array($roleKey, ['editor', 'admin'], true)) {
            abort(403, 'Only Editor or Admin can report supply shortages.');
        }

        if (!in_array($order->status, ['Ordered', 'In process'], true)) {
            return back()->with('error', 'Supply shortages can only be flagged while the order is Ordered or In process.');
        }

        $validated = $request->validate([
            'shortage_detail' => ['required', 'string', 'max:255'],
        ]);

        $timestamp = now()->format('Y-m-d H:i');
        $alertNote = "[{$timestamp}] [SUPPLY ALERT - {$user->name}]: {$validated['shortage_detail']}";

        $updated = Order::whereKey($order->id)
            ->where('status', $order->status)
            ->where('notes', $order->notes)
            ->update(['notes' => trim(($order->notes ? $order->notes . "\n" : '') . $alertNote)]);

        if (! $updated) {
            return back()->with('error', 'This order changed. Refresh the board and try again.');
        }

        return back()->with('success', "Supply shortage alert logged on order {$order->invoice_number}.");
    }

    /**
     * Normalize KOPION role names / IDs into standard keys.
     */
    private function resolveRoleKey(\App\Models\User $user): string
    {
        return strtolower($user->role->name);
    }

    private function getRoleDisplayLabel(string $roleKey): string
    {
        return match ($roleKey) {
            'admin'        => 'Administrator (Owner)',
            'editor'       => 'Editor (Inventory & Production)',
            'collaborator' => 'Collaborator (Counter Sales & Delivery)',
            'customer'     => 'Customer (End User)',
            default        => 'Staff',
        };
    }

    private function getRequiredRoleLabel(string $transitionKey): string
    {
        return match ($transitionKey) {
            'Ordered->In process'  => 'Editor (Inventory & Production) or Admin',
            'In process->In route' => 'Editor (Inventory & Production) or Admin',
            'In route->Delivered'  => 'Collaborator (Counter Delivery) or Admin',
            default                => 'Administrator',
        };
    }
}