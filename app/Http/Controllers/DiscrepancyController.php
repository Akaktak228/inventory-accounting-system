<?php

namespace App\Http\Controllers;

use App\Models\Discrepancy;

class DiscrepancyController extends Controller
{
    public function index()
    {
        $discrepancies = Discrepancy::with([
            'inventoryLine.inventorySheet',
            'inventoryLine.inventoryItem',
            'reviewer',
        ])
            ->latest()
            ->paginate(15);

        return view('discrepancies.index', compact('discrepancies'));
    }

    public function resolve(Discrepancy $discrepancy)
    {
        if ($discrepancy->reviewed_at !== null) {
            return back()->with(
                'error',
                'Это расхождение уже было рассмотрено.'
            );
        }

        $discrepancy->update([
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with(
            'success',
            'Расхождение отмечено как рассмотренное.'
        );
    }
}
