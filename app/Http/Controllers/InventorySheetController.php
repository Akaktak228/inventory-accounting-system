<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\InventoryItem;
use App\Models\InventorySheet;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InventorySheetController extends Controller
{
    public function index()
    {
        $sheets = InventorySheet::with([
            'department',
            'room',
            'creator',
        ])
            ->withCount('lines')
            ->latest()
            ->paginate(10);

        return view('inventory-sheets.index', compact('sheets'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();

        $rooms = Room::with('department')
            ->orderBy('name')
            ->get();

        return view('inventory-sheets.create', compact(
            'departments',
            'rooms'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'number' => ['required', 'string', 'max:255', 'unique:inventory_sheets,number'],
            'department_id' => ['required', 'exists:departments,id'],
            'room_id' => ['nullable', 'exists:rooms,id'],
        ]);

        if (!empty($validated['room_id'])) {
            $roomBelongsToDepartment = Room::where('id', $validated['room_id'])
                ->where('department_id', $validated['department_id'])
                ->exists();

            if (!$roomBelongsToDepartment) {
                return back()
                    ->withErrors([
                        'room_id' => 'Выбранное помещение не относится к указанному подразделению.',
                    ])
                    ->withInput();
            }
        }

        $itemsQuery = InventoryItem::with('room')
            ->whereHas('room', function ($query) use ($validated) {
                $query->where(
                    'department_id',
                    $validated['department_id']
                );

                if (!empty($validated['room_id'])) {
                    $query->where('id', $validated['room_id']);
                }
            });

        if (!$itemsQuery->exists()) {
            return back()
                ->withErrors([
                    'department_id' => 'В выбранном подразделении нет имущества для инвентаризации.',
                ])
                ->withInput();
        }

        $sheet = DB::transaction(function () use ($validated, $itemsQuery) {
            $sheet = InventorySheet::create([
                'number' => $validated['number'],
                'department_id' => $validated['department_id'],
                'room_id' => $validated['room_id'] ?? null,
                'created_by' => auth()->id(),
                'status' => 'in_progress',
                'opened_at' => now(),
            ]);

            $items = $itemsQuery->get();

            foreach ($items as $item) {
                $sheet->lines()->create([
                    'inventory_item_id' => $item->id,
                    'inventory_number_snapshot' => $item->inventory_number,
                    'item_name_snapshot' => $item->name,
                    'accounting_room_snapshot' => $item->room->name,
                    'inspection_status' => 'pending',
                ]);
            }

            return $sheet;
        });

        return redirect()
            ->route('inventory-sheets.show', $sheet)
            ->with('success', 'Инвентаризационная ведомость создана.');
    }

    public function show(InventorySheet $inventorySheet)
    {
        $inventorySheet->load([
            'department',
            'room',
            'creator',
            'lines.inventoryItem',
            'lines.actualRoom',
            'lines.inspector',
            'lines.discrepancies',
        ]);

        $rooms = Room::where(
            'department_id',
            $inventorySheet->department_id
        )->orderBy('name')->get();

        return view('inventory-sheets.show', [
            'sheet' => $inventorySheet,
            'rooms' => $rooms,
        ]);
    }

    public function close(InventorySheet $inventorySheet)
    {
        if ($inventorySheet->status === 'closed') {
            return back()->with('error', 'Эта ведомость уже закрыта.');
        }

        $hasPendingLines = $inventorySheet->lines()
            ->where('inspection_status', 'pending')
            ->exists();

        if ($hasPendingLines) {
            return back()->with(
                'error',
                'Нельзя закрыть ведомость: остались непроверенные объекты имущества.'
            );
        }

        $inventorySheet->update([
            'status' => 'closed',
            'closed_at' => now(),
        ]);

        return redirect()
            ->route('inventory-sheets.show', $inventorySheet)
            ->with('success', 'Инвентаризация успешно завершена.');
    }
}
