<?php

namespace App\Http\Controllers;

use App\Models\InventoryLine;
use App\Models\InventorySheet;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InventoryLineController extends Controller
{
    public function inspect(Request $request, InventoryLine $inventoryLine)
    {
        $sheet = $inventoryLine->inventorySheet;

        if ($sheet->status !== 'in_progress') {
            return back()->with(
                'error',
                'Эта ведомость не находится в процессе проверки.'
            );
        }

        $validated = $request->validate([
            'presence_status' => [
                'required',
                Rule::in(['present', 'missing']),
            ],
            'actual_room_id' => [
                'nullable',
                'required_if:presence_status,present',
                'exists:rooms,id',
            ],
            'condition' => [
                'nullable',
                Rule::in(['good', 'needs_repair', 'unusable']),
            ],
        ]);

        if (!empty($validated['actual_room_id'])) {
            $room = Room::findOrFail($validated['actual_room_id']);

            if ($room->department_id !== $sheet->department_id) {
                return back()->withErrors([
                    'actual_room_id' => 'Фактическое помещение должно относиться к подразделению ведомости.',
                ]);
            }
        }

        DB::transaction(function () use ($inventoryLine, $validated) {
            $inventoryLine->update([
                'presence_status' => $validated['presence_status'],
                'actual_room_id' => $validated['actual_room_id'] ?? null,
                'condition' => $validated['condition'] ?? null,
                'inspection_status' => 'inspected',
                'inspected_by' => auth()->id(),
                'inspected_at' => now(),
                'version' => $inventoryLine->version + 1,
            ]);


            $inventoryLine->discrepancies()
                ->whereNull('reviewed_at')
                ->delete();

            if ($validated['presence_status'] === 'missing') {
                $inventoryLine->discrepancies()->create([
                    'type' => 'missing',
                    'description' => 'Объект имущества не обнаружен при проверке.',
                ]);

                return;
            }

            $inventoryLine->loadMissing('actualRoom');

            if (
                $inventoryLine->actualRoom &&
                $inventoryLine->actualRoom->name !==
                $inventoryLine->accounting_room_snapshot
            ) {
                $inventoryLine->discrepancies()->create([
                    'type' => 'wrong_room',
                    'description' => 'Фактическое помещение отличается от учётного.',
                ]);
            }

            if (in_array($validated['condition'] ?? null, [
                'needs_repair',
                'unusable',
            ], true)) {
                $inventoryLine->discrepancies()->create([
                    'type' => 'condition',
                    'description' => 'Обнаружено имущество, требующее внимания по состоянию.',
                ]);
            }
        });

        return back()->with('success', 'Результат проверки сохранён.');
    }

    public function addSurplus(Request $request, InventorySheet $inventorySheet)
    {
        if ($inventorySheet->status !== 'in_progress') {
            return back()->with('error', 'Ведомость закрыта или не активна.');
        }

        $validated = $request->validate([
            'inventory_number' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'actual_room_id' => ['required', 'exists:rooms,id'],
            'condition' => [
                'required',
                Rule::in(['good', 'needs_repair', 'unusable']),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $room = Room::findOrFail($validated['actual_room_id']);

        if ($room->department_id !== $inventorySheet->department_id) {
            return back()->withErrors([
                'actual_room_id' => 'Помещение должно относиться к подразделению ведомости.',
            ]);
        }

        DB::transaction(function () use (
            $validated,
            $inventorySheet,
            $room
        ) {
            $line = $inventorySheet->lines()->create([
                'inventory_item_id' => null,
                'inventory_number_snapshot' => $validated['inventory_number'],
                'item_name_snapshot' => $validated['name'],
                'accounting_room_snapshot' => null,
                'actual_room_id' => $room->id,
                'presence_status' => 'surplus',
                'inspection_status' => 'inspected',
                'condition' => $validated['condition'],
                'inspected_by' => auth()->id(),
                'inspected_at' => now(),
            ]);

            $line->discrepancies()->create([
                'type' => 'surplus',
                'description' => $validated['description']
                    ?: 'Обнаружен объект имущества, отсутствующий в учётном списке.',
            ]);

            if (in_array($validated['condition'], [
                'needs_repair',
                'unusable',
            ], true)) {
                $line->discrepancies()->create([
                    'type' => 'condition',
                    'description' => 'У обнаруженного излишка есть замечания по состоянию.',
                ]);
            }
        });

        return back()->with('success', 'Обнаруженный излишек добавлен в ведомость.');
    }
}
