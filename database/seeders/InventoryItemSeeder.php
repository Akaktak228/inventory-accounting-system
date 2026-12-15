<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use App\Models\Room;
use Illuminate\Database\Seeder;

class InventoryItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'inventory_number' => 'INV-001',
                'name' => 'Персональный компьютер',
                'room' => 'Кабинет 101',
                'condition' => 'good',
                'description' => 'Рабочий компьютер сотрудника.',
            ],
            [
                'inventory_number' => 'INV-002',
                'name' => 'Лазерный принтер',
                'room' => 'Кабинет 101',
                'condition' => 'good',
                'description' => 'Принтер для печати документов.',
            ],
            [
                'inventory_number' => 'INV-003',
                'name' => 'Офисный стол',
                'room' => 'Кабинет 102',
                'condition' => 'needs_repair',
                'description' => 'Рабочий стол с небольшими повреждениями.',
            ],
            [
                'inventory_number' => 'INV-004',
                'name' => 'Офисное кресло',
                'room' => 'Кабинет 201',
                'condition' => 'good',
                'description' => 'Рабочее кресло сотрудника.',
            ],
            [
                'inventory_number' => 'INV-005',
                'name' => 'Производственный компьютер',
                'room' => 'Цех № 1',
                'condition' => 'good',
                'description' => 'Компьютер для производственных задач.',
            ],
        ];

        foreach ($items as $data) {
            $room = Room::where('name', $data['room'])->firstOrFail();

            InventoryItem::updateOrCreate(
                ['inventory_number' => $data['inventory_number']],
                [
                    'name' => $data['name'],
                    'room_id' => $room->id,
                    'condition' => $data['condition'],
                    'description' => $data['description'],
                ]
            );
        }
    }
}
