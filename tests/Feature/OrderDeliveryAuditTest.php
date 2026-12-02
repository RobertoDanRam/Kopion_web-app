<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Order;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderDeliveryAuditTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        return User::create([
            'name' => $role,
            'email' => strtolower($role).'@example.com',
            'password' => bcrypt('test-password'),
            'role_id' => Role::firstOrCreate(['name' => $role])->id,
            'is_active' => true,
        ]);
    }

    private function orderFields(): array
    {
        return [
            'customer_name' => 'Campus Customer',
            'customer_number' => 'C-400',
            'fiscal_info' => 'Invoice details',
            'ordered_at' => now()->toDateTimeString(),
            'delivery_address' => 'Campus counter',
            'branch_id' => Branch::create(['name' => 'Campus', 'branch_type' => 'Stationery'])->id,
        ];
    }

    public function test_public_tracking_uses_either_reference_or_both(): void
    {
        $order = Order::create($this->orderFields() + ['invoice_number' => 'KOP-100', 'status' => Order::STATUS_ORDERED, 'total_amount' => 0]);

        foreach (['home', 'orders.track'] as $route) {
            $this->get(route($route))->assertOk()->assertSee('Kopion Order Tracking');
            $this->get(route($route, ['invoice_number' => '', 'customer_number' => '']))
                ->assertOk()->assertSee('Enter an invoice number, a customer number, or both.');
            $this->get(route($route, ['customer_number' => 'UNKNOWN']))->assertOk()->assertSee('matches that customer number');
            $this->get(route($route, ['invoice_number' => 'UNKNOWN']))->assertOk()->assertSee('matches that invoice number');
            $this->get(route($route, ['invoice_number' => 'KOP-100', 'customer_number' => 'UNKNOWN']))
                ->assertOk()->assertSee('matches that customer and invoice combination');
            $this->get(route($route, ['customer_number' => 'C-400']))->assertOk()->assertSee('Order KOP-100');
            $this->get(route($route, ['invoice_number' => ['invalid']]))->assertOk()->assertSee('must be a string');
        }

        $this->getJson('/api/order-tracking?invoice_number=KOP-100&customer_number=C-400')
            ->assertOk()->assertExactJson(['invoice_number' => 'KOP-100', 'status' => 'Ordered']);
        $order->delete();
        $this->getJson('/api/order-tracking?invoice_number=KOP-100')->assertNotFound();
    }

    public function test_lifecycle_follows_the_role_matrix_and_updates_the_public_status(): void
    {
        $collaborator = $this->userWithRole(Role::COLLABORATOR);
        $editor = $this->userWithRole(Role::EDITOR);
        $admin = $this->userWithRole(Role::ADMIN);
        $fields = $this->orderFields();

        $this->actingAs($editor)->post(route('orders.store'), $fields)->assertForbidden();
        $this->actingAs($collaborator)->post(route('orders.store'), $fields + ['status' => 'Delivered'])->assertSessionHas('success');
        $order = Order::sole();
        $this->assertSame('Ordered', $order->status);
        $advance = route('orders.lifecycle.advance', $order);
        $shortage = route('orders.lifecycle.shortage', $order);

        $this->get(route('orders.lifecycle'))->assertOk()->assertDontSee('User Management');
        $this->patch($advance, ['target_status' => 'In process'])->assertForbidden()->assertSee('403');
        $this->patch($shortage, ['shortage_detail' => 'Toner'])->assertForbidden();
        $this->actingAs($admin)->patch($advance, ['target_status' => 'Delivered'])->assertSessionHas('error');
        $this->actingAs($editor)->patch($shortage, ['shortage_detail' => 'Toner'])->assertSessionHas('success');
        $this->patch($advance, ['target_status' => 'In process'])->assertSessionHas('success');
        $this->patch($advance, ['target_status' => 'In route'])->assertSessionHas('success');
        $this->patch($advance, ['target_status' => 'Delivered'])->assertForbidden();
        $this->actingAs($collaborator)->patch($advance, ['target_status' => 'Delivered'])->assertSessionHas('success');
        $this->assertSame('Delivered', $order->fresh()->status);
        $this->assertStringContainsString('Toner', $order->fresh()->notes);
        $this->get(route('orders.track', ['invoice_number' => $order->invoice_number]))->assertOk()->assertSee('Status: Delivered');
    }

    public function test_admin_can_search_edit_archive_and_restore_orders(): void
    {
        $admin = $this->userWithRole(Role::ADMIN);
        $fields = $this->orderFields();

        $this->actingAs($admin)->from(route('orders.create'))->post(route('orders.store'))->assertSessionHasErrors('customer_number');
        $this->followingRedirects()->post(route('orders.store'), $fields)->assertOk()->assertSee('created successfully');
        $order = Order::sole();
        $this->get(route('orders.index', ['invoice_number' => $order->invoice_number]))->assertOk()->assertSee($order->invoice_number);
        $this->get(route('orders.edit', $order))->assertOk();
        $this->put(route('orders.update', $order), $fields + ['status' => 'Delivered'])->assertSessionHasErrors('status');
        $this->put(route('orders.update', $order), array_replace($fields, ['delivery_address' => 'New counter']))->assertSessionHas('success');
        $this->assertSame('New counter', $order->fresh()->delivery_address);
        $this->delete(route('orders.destroy', $order))->assertSessionHas('success');
        $this->assertSoftDeleted($order);
        $this->get(route('orders.deleted'))->assertOk()->assertSee($order->invoice_number);
        $this->followingRedirects()->patch(route('orders.restore', $order))->assertOk()->assertSee('restored and back in active orders');
        $this->assertNotSoftDeleted($order);
    }

    public function test_protected_web_and_api_actions_and_account_feedback(): void
    {
        $this->from(route('login'))->post(route('login.submit'), [
            'email' => 'unknown@example.com', 'password' => 'wrong',
        ])->assertSessionHasErrors('email');
        $order = Order::create($this->orderFields() + ['invoice_number' => 'KOP-200', 'status' => 'Ordered', 'total_amount' => 0]);

        foreach ([Role::COLLABORATOR, Role::EDITOR, Role::CUSTOMER] as $role) {
            $this->actingAs($this->userWithRole($role));
            $this->get(route('admin.users.index'))->assertForbidden()->assertSee('Access denied');
            $this->post(route('admin.users.store'))->assertForbidden();
            $this->postJson('/api/users')->assertForbidden();
            $this->get(route('orders.edit', $order))->assertForbidden();
            $this->patchJson('/api/orders/'.$order->id, ['status' => 'Delivered'])->assertForbidden();
            $this->delete(route('orders.destroy', $order))->assertForbidden();
            $this->patch(route('orders.restore', $order))->assertForbidden();
        }

        $this->get(route('dashboard'))->assertForbidden()->assertSee('Home');
        $this->get(route('orders.lifecycle'))->assertForbidden();
        $this->get(route('home'))->assertOk();

        $this->actingAs($this->userWithRole(Role::ADMIN));
        $this->get(route('dashboard'))->assertOk()->assertSee('User Management')->assertSee('Deleted Orders')->assertSee('Public Tracking');
        $this->get(route('admin.users.index'))->assertOk();
        $this->patchJson('/api/orders/'.$order->id, ['status' => 'Delivered'])->assertUnprocessable()->assertJsonValidationErrors('status');
        $this->patchJson('/api/orders/'.$order->id, ['total_amount' => 20])->assertOk();
        $this->post(route('admin.users.store'))->assertSessionHasErrors(['name', 'role_id']);
        $data = [
            'name' => 'New Staff',
            'email' => 'new@example.com',
            'password' => 'test-password',
            'role_id' => Role::whereName(Role::EDITOR)->sole()->id,
        ];
        $this->post(route('admin.users.store'), $data)->assertSessionHas('success');
        $newUser = User::whereEmail($data['email'])->sole();
        $this->put(route('admin.users.update', $newUser), array_replace($data, [
            'role_id' => Role::whereName(Role::COLLABORATOR)->sole()->id,
        ]))->assertSessionHas('success');
        $this->assertSame(Role::COLLABORATOR, $newUser->fresh()->role->name);
    }
}
