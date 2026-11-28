<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            foreach (Role::ALL as $name) {
                $roles = Role::whereIn('name', $name === Role::COLLABORATOR ? [$name, 'Employee'] : [$name])
                    ->orderBy('id')->get();

                $role = $roles->firstWhere('name', $name) ?? $roles->first();

                if ($role === null) {
                    Role::create(['name' => $name]);

                    continue;
                }

                $role->update(['name' => $name]);

                foreach ($roles->where('id', '!=', $role->id) as $duplicate) {
                    User::where('role_id', $duplicate->id)->update(['role_id' => $role->id]);
                    $duplicate->delete();
                }
            }
        });
    }
}
