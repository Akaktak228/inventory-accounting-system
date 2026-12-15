<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@mail.com'],
            [
                'name' => 'Администратор',
                'password' => 'password',
                'role' => 'admin',
                'is_blocked' => false,
            ]
        );

        User::updateOrCreate(
            ['email' => 'chairman@mail.com'],
            [
                'name' => 'Председатель комиссии',
                'password' => 'password123',
                'role' => 'chairman',
                'is_blocked' => false,
            ]
        );

        User::updateOrCreate(
            ['email' => 'employee@mail.com'],
            [
                'name' => 'Сотрудник организации',
                'password' => 'password',
                'role' => 'employee',
                'is_blocked' => false,
            ]
        );
    }
}
