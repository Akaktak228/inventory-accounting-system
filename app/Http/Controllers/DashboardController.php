<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\InventoryItem;
use App\Models\InventorySheet;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $departmentCount = Department::count();
        $roomsCount = Room::count();
        $itemsCount = InventoryItem::count();
        $userCount = User::count();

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

        return view('dashboard',compact(
            'departmentCount',
            'roomsCount',
            'itemsCount',
            'userCount',
            'activeSheetsCount',
            'closedSheetsCount',
            'recentSheets'
        ));
    }
}
