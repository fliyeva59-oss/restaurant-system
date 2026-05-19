<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin İstifadəçisi
        User::updateOrCreate(
            ['email' => 'admin@gusto.com'],
            [
                'name' => 'Admin Qəbullan',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
            ]
        );

        // 2. Mətbəx (Aşpaz) İstifadəçisi
        User::updateOrCreate(
            ['email' => 'kitchen@gusto.com'],
            [
                'name' => 'Baş Aşpaz Məmməd',
                'password' => Hash::make('12345678'),
                'role' => 'kitchen',
            ]
        );

        // 3. Sıravi Müştəri
        User::updateOrCreate(
            ['email' => 'customer@gusto.com'],
            [
                'name' => 'Qoşqar Məmmədov',
                'password' => Hash::make('12345678'),
                'role' => 'customer',
            ]
        );
    }
}
