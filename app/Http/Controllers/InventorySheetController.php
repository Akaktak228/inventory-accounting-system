<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\InventoryItem;
use App\Models\InventorySheet;
use Illuminate\Http\Request;

class InventorySheetController extends Controller
{
    public function index()
    {
        $sheets = InventorySheet:: with([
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
        $departments = Department::orderBy('name')-get();

        $rooms = Room::with('department')
            ->orderBy('name')
            ->get();

        return view ('inventory-sheets.create', compact(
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
                        'room_id' => 'Выбранное помещение не относится к указнному подразделению.',
                    ])
                ->withIput();
            }
        }
        $itemsQuery = InventoryItem::with('room')
            ->whereHas('room', function ($query) use ($validated) {
                $query-where(
                    'department_id',
                    $validated['department_id']
                );
            });
    }

}
