<?php

namespace Database\Seeders;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'phone_number' => '+970590000001',
                'email' => 'admin@dawaee.ps',
                'password' => Hash::make('Admin@12345'),
                'role' => UserRole::SUPER_ADMIN,
                'account_status' => AccountStatus::ACTIVE,
            ],
            [
                'phone_number' => '+970590000002',
                'email' => 'warehouse1@dawaee.ps',
                'password' => Hash::make('Warehouse@12345'),
                'role' => UserRole::WAREHOUSE_ADMIN,
                'account_status' => AccountStatus::ACTIVE,
            ],
            [
                'phone_number' => '+970590000003',
                'email' => 'pharmacy1@dawaee.ps',
                'password' => Hash::make('Pharmacy@12345'),
                'role' => UserRole::PHARMACY_USER,
                'account_status' => AccountStatus::ACTIVE,
            ],
            [
                'phone_number' => '+970590000004',
                'email' => 'rep1@dawaee.ps',
                'password' => Hash::make('Rep@12345'),
                'role' => UserRole::SALES_REP,
                'account_status' => AccountStatus::ACTIVE,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['phone_number' => $user['phone_number']],
                $user
            );
        }
    }
}