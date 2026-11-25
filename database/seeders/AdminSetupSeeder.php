<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSetupSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Actualizar/insertar los 4 roles sin romper llaves foráneas existentes
        $roles = [
            ['id' => 1, 'name' => 'Admin'],
            ['id' => 2, 'name' => 'Collaborator'],
            ['id' => 3, 'name' => 'Customer'],
            ['id' => 4, 'name' => 'Editor'],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['id' => $role['id']],
                [
                    'name' => $role['name'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        // Obtener primera sucursal disponible (o null si no hay)
        $defaultBranchId = DB::table('branches')->value('id');

        // Crear o actualizar el Administrador por defecto
        User::updateOrCreate(
            ['email' => 'admin@kopion.com'],
            [
                'name' => 'Kopion Administrator',
                'password' => Hash::make('admin1234'),
                'role_id' => 1,
                'branch_id' => $defaultBranchId,
                'is_active' => true,
            ]
        );
    }
}