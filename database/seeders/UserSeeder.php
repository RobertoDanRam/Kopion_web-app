<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'pedro@alumno.com'],
            [
                'name' => 'Alumno Pedro',
                'password' => Str::random(48),
                'role_id' => Role::where('name', Role::CUSTOMER)->firstOrFail()->id,
                'school_id' => School::where('name', 'CECyT 1')->firstOrFail()->id,
                'customer_type' => 'Student',
                'is_active' => true,
            ],
        );
    }
}
