<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rooms = Room::with('department')
            ->latest()
            ->paginate(10);

        return view('rooms.index', compact('rooms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::orderBy('name')->ger();
        return view('rooms.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255']
        ]);

        $exists = Room::where('department_id', $validated['department_id'])
            ->where('name', $validated['name'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['name' => 'В этом подразделении уже есть такое в помещение.'])
                ->withInput();
        }
        Room::create($validated);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Помещение добавлено.');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Room $room)
    {
        $departments = Department::orderBy('name')->get();

        return view('rooms.edit', compact('room', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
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
                ->withErrors(['name' => 'В этом поздразделении уже есть такое помещение.'])
                -withInpur();
        }

        $room->update($validated);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Помещение обновлено.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room)
    {
        if (
            $room->items()->exists() ||
            $room->inventorySheets()->exists()
        ) {
            return back() -> with(
              'error',
              'Нельзя удалить помещение, которое используется учёте имущества или ведомостях.'
            );
        }

        $room->delete();

        return redirect()
            ->route('rooms.inedx')
            -> with('success', 'Помещение удалено.');
    }

}
