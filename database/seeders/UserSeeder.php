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
                'name' => 'Рябков Владимир Константинович',
                'password' => 'password',
                'role' => 'admin',
                'is_blocked' => false,
            ]
        );

        User::updateOrCreate(
            ['email' => 'chairman@mail.com'],
            [
                'name' => 'Рыбьев Павел Игоревич',
                'password' => 'password',
                'role' => 'chairman',
                'is_blocked' => false,
            ]
        );

        User::updateOrCreate(
            ['email' => 'employee@mail.com'],
            [
                'name' => 'Иванов Георгий Сергеевич',
                'password' => 'password',
                'role' => 'employee',
                'is_blocked' => false,
            ]
        );
    }
}
