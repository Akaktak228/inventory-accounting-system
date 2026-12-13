<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InventoryItemController extends Controller
{
    public function index()
    {
        $items = InventoryItem::with('room.department')
            ->latest()
            ->paginate(10);

        return view('inventory-items.index', compact('items'));
    }

    public function create()
    {
        $rooms = Room::with('department')
            ->orderBy('name')
            ->get();

        return view('inventory-items.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'inventory_number' => ['required', 'string', 'max:255', 'unique:inventory_items,inventory_number'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'room_id' => ['required', 'exists:rooms,id'],
            'condition' => ['required', Rule::in([
                'good',
                'needs_repair',
                'unusable',
            ])],
        ]);

        InventoryItem::create($validated);

        return redirect()
            ->route('inventory-items.index')
            ->with('success', 'Имущество добавлено.');
    }

    public function edit(InventoryItem $inventoryItem)
    {
        $rooms = Room::with('department')->orderBy('name')->get();

        return view('inventory-items.edit', [
            'item' => $inventoryItem,
            'rooms' => $rooms,
        ]);
    }

    public function update(Request $request, InventoryItem $inventoryItem)
    {
        $validated = $request->validate([
            'inventory_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('inventory_items', 'inventory_number')
                    ->ignore($inventoryItem->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'room_id' => ['required', 'exists:rooms,id'],
            'condition' => ['required', Rule::in([
                'good',
                'needs_repair',
                'unusable',
            ])],
        ]);

        $inventoryItem->update($validated);

        return redirect()
            ->route('inventory-items.index')
            ->with('success', 'Данные имущества обновлены.');
    }

    public function destroy(InventoryItem $inventoryItem)
    {
        $inventoryItem->delete();

        return redirect()
            ->route('inventory-items.index')
            ->with('success', 'Имущество удалено.');
    }
}
