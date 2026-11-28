<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Order;
use App\Models\School;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        foreach ([
            ['ESCA Santo Tomas', 'Kopion ESCA', 'Stationery'],
            ['CECyT 1', 'Kopion CECyT', 'Stationery'],
            ['ESE Santo Tomas', 'La Capital del Cafe', 'Cafeteria'],
        ] as [$school, $branch, $type]) {
            School::firstOrCreate(['name' => $school]);
            Branch::updateOrCreate(['name' => $branch], ['branch_type' => $type]);
        }

        if (app()->environment('local', 'testing') && ! Order::withTrashed()->exists()) {
            $this->call(UserSeeder::class);
            Order::factory(50)->create();
        }
    }
}
