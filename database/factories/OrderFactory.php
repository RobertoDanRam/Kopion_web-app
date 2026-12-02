<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Order;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'invoice_number' => (string) Str::uuid(),
            'user_id' => User::whereRelation('role', 'name', Role::CUSTOMER)->inRandomOrder()->firstOrFail()->id,
            'employee_id' => User::whereHas('role', fn ($query) => $query->whereIn('name', Role::STAFF))
                ->inRandomOrder()->value('id'),
            'branch_id' => Branch::inRandomOrder()->firstOrFail()->id,
            'total_amount' => fake()->randomFloat(2, 10, 1000),
            'status' => fake()->randomElement(Order::STATUSES),
        ];
    }
}
