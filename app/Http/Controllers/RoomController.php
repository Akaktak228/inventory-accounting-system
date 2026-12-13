<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('department')
            ->latest()
            ->paginate(10);

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();

        return view('rooms.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $exists = Room::where('department_id', $validated['department_id'])
            ->where('name', $validated['name'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['name' => 'В этом подразделении уже есть такое помещение.'])
                ->withInput();
        }

        Room::create($validated);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Помещение добавлено.');
    }

    public function edit(Room $room)
    {
        $departments = Department::orderBy('name')->get();

        return view('rooms.edit', compact('room', 'departments'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $exists = Room::where('department_id', $validated['department_id'])
            ->where('name', $validated['name'])
            ->where('id', '!=', $room->id)
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['name' => 'В этом подразделении уже есть такое помещение.'])
                ->withInput();
        }

        $room->update($validated);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Помещение обновлено.');
    }

    public function destroy(Room $room)
    {
        if (
            $room->items()->exists() ||
            $room->inventorySheets()->exists()
        ) {
            return back()->with(
                'error',
                'Нельзя удалить помещение, которое используется в учёте имущества или ведомостях.'
            );
        }

        $room->delete();

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Помещение удалено.');
    }
}
