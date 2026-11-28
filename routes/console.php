<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('kopion:create-admin', function () {
    $role = \App\Models\Role::where('name', \App\Models\Role::ADMIN)->first();

    if ($role === null) {
        $this->error('Run php artisan db:seed --class=RoleSeeder first.');

        return 1;
    }

    $name = $this->ask('Name');
    $email = $this->ask('Email');
    $password = $this->secret('Password');
    $confirmation = $this->secret('Confirm password');
    $validator = \Illuminate\Support\Facades\Validator::make(
        ['name' => $name, 'email' => $email, 'password' => $password, 'password_confirmation' => $confirmation],
        [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ],
    );

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    \App\Models\User::create([
        'name' => $name,
        'email' => $email,
        'password' => $password,
        'role_id' => $role->id,
        'is_active' => true,
    ]);

    $this->info('Administrator created.');

    return 0;
})->purpose('Create an administrator with a securely prompted password');
