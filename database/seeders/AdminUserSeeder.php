<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'put your email',
            'password' => Hash::make('put your password'),
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'User',
            'email' => 'put your email',
            'password' => Hash::make('put your password'),
            'is_admin' => false,
        ]);
    }
}
