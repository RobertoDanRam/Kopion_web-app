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

        if ($roleKey === 'customer') {
            return redirect()->route('orders.track');
        }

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
            return back()->with('error', "Order {$order->invoice_number} is already Delivered and cannot transition further.");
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

            if ($request->expectsJson()) {
                abort(403, "Unauthorized: Only {$requiredLabel} can perform {$transitionKey}.");
            }

            return back()->with(
                'error',
                "Access denied: Your role (" . $this->getRoleDisplayLabel($roleKey) . ") cannot move an order from {$currentStatus} to {$targetStatus}. Authorized role: {$requiredLabel}."
            );
        }

        // 3. Apply status update and log audit note
        $timestamp = now()->format('Y-m-d H:i');
        $auditLine = "[{$timestamp}] Status changed to {$targetStatus} by {$user->name} (" . $this->getRoleDisplayLabel($roleKey) . ").";

        $order->status = $targetStatus;
        $order->notes = trim(($order->notes ? $order->notes . "\n" : '') . $auditLine);
        $order->save();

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
            return back()->with('error', 'Only Editor (Inventory/Catalog) or Admin can report supply shortages.');
        }

        if (!in_array($order->status, ['Ordered', 'In process'], true)) {
            return back()->with('error', 'Supply shortages can only be flagged while the order is Ordered or In process.');
        }

        $validated = $request->validate([
            'shortage_detail' => ['required', 'string', 'max:255'],
        ]);

        $timestamp = now()->format('Y-m-d H:i');
        $alertNote = "[{$timestamp}] [SUPPLY ALERT - {$user->name}]: {$validated['shortage_detail']}";

        $order->notes = trim(($order->notes ? $order->notes . "\n" : '') . $alertNote);
        $order->save();

        return back()->with('success', "Supply shortage alert logged on order {$order->invoice_number}.");
    }

    /**
     * Normalize KOPION role names / IDs into standard keys.
     */
    private function resolveRoleKey($user): string
    {
        if (!$user) {
            return 'guest';
        }

        if (method_exists($user, 'role')) {
            $user->loadMissing('role');
        }

        $rawName = strtolower(trim((string) ($user->role->name ?? '')));

        if (in_array($rawName, ['admin', 'administrator', 'administrador', 'admi'], true)) {
            return 'admin';
        }
        if (in_array($rawName, ['editor', 'warehouse', 'inventory', 'inventario'], true)) {
            return 'editor';
        }
        if (in_array($rawName, ['collaborator', 'colaborador', 'employee', 'empleado', 'sales', 'route'], true)) {
            return 'collaborator';
        }
        if (in_array($rawName, ['customer', 'cliente', 'usuario final', 'user'], true)) {
            return 'customer';
        }

        return match ((int) ($user->role_id ?? 0)) {
            1 => 'admin',
            2 => 'editor',
            3 => 'collaborator',
            4 => 'customer',
            default => 'collaborator',
        };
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