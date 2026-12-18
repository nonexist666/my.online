<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@aerondangan.test'],
            [
                'name' => 'Admin Aerondangan',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'quota' => 0,
                'is_active' => true,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'customer@aerondangan.test'],
            [
                'name' => 'Customer Demo',
                'phone' => '081200000000',
                'password' => Hash::make('password'),
                'role' => UserRole::Customer,
                'quota' => 2,
                'is_active' => true,
            ],
        );
    }
}
