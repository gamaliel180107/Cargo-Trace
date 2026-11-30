<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1 Admin
        User::firstOrCreate(
            ['email' => 'admin@cargotrace.com'],
            [
                'name' => 'Alexander Vance (System Admin)',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        // 2 Operators
        User::firstOrCreate(
            ['email' => 'operator1@cargotrace.com'],
            [
                'name' => 'Budi Santoso (Maritime Operator SE-Asia)',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_OPERATOR,
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'operator2@cargotrace.com'],
            [
                'name' => 'Elena Schmidt (EU Hub & Air Dispatcher)',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_OPERATOR,
                'email_verified_at' => now(),
            ]
        );

        // 3 Customers
        User::firstOrCreate(
            ['email' => 'customer1@cargotrace.com'],
            [
                'name' => 'PT Nusantara Global Tech',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_CUSTOMER,
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer2@cargotrace.com'],
            [
                'name' => 'EuroAsia Industrial Supplies GmbH',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_CUSTOMER,
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer3@cargotrace.com'],
            [
                'name' => 'Nordic Retail Distribution BV',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_CUSTOMER,
                'email_verified_at' => now(),
            ]
        );
    }
}
