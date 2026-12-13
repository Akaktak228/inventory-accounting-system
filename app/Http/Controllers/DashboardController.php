<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\InventoryItem;
use App\Models\InventorySheet;
use App\Models\Room;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $departmentsCount = Department::count();
        $roomsCount = Room::count();
        $itemsCount = InventoryItem::count();
        $usersCount = User::count();

        $activeSheetsCount = InventorySheet::where(
            'status',
            'in_progress'
        )->count();

        $closedSheetsCount = InventorySheet::where(
            'status',
            'closed'
        )->count();

        $recentSheets = InventorySheet::with([
            'department',
            'room',
            'creator',
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'departmentsCount',
            'roomsCount',
            'itemsCount',
            'usersCount',
            'activeSheetsCount',
            'closedSheetsCount',
            'recentSheets'
        ));
    }
}
