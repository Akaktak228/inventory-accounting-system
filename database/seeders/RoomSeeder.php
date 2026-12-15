<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'department' => 'Бухгалтерия',
                'name' => 'Кабинет 101',
                'location' => 'Первый этаж',
            ],
            [
                'department' => 'Бухгалтерия',
                'name' => 'Кабинет 102',
                'location' => 'Первый этаж',
            ],
            [
                'department' => 'Отдел кадров',
                'name' => 'Кабинет 201',
                'location' => 'Второй этаж',
            ],
            [
                'department' => 'Производственный отдел',
                'name' => 'Цех № 1',
                'location' => 'Производственный корпус',
            ],
        ];

        foreach ($rooms as $data) {
            $department = Department::where(
                'name',
                $data['department']
            )->firstOrFail();

            Room::updateOrCreate(
                [
                    'department_id' => $department->id,
                    'name' => $data['name'],
                ],
                [
                    'location' => $data['location'],
                ]
            );
        }
    }
}
