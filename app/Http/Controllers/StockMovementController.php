<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:50',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        $query = StockMovement::with([
            'batch.medicine',
            'user'
        ]);

        // Search
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('MovementType', 'like', "%{$search}%")
                  ->orWhere('ReferenceType', 'like', "%{$search}%")
                  ->orWhere('Remarks', 'like', "%{$search}%")

                  ->orWhereHas('batch', function ($b) use ($search) {
                      $b->where('BatchNumber', 'like', "%{$search}%");
                  })

                  ->orWhereHas('batch.medicine', function ($m) use ($search) {
                      $m->where('MedicineName', 'like', "%{$search}%");
                  })

                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('FullName', 'like', "%{$search}%");
                  });
            });
        }

        // Filter movement type
        if ($request->filled('type')) {
            $query->where('MovementType', $request->type);
        }

        // Filter start date
        if ($request->filled('start_date')) {
            $query->whereDate(
                'MovementDate',
                '>=',
                $request->start_date
            );
        }

        // Filter end date
        if ($request->filled('end_date')) {
            $query->whereDate(
                'MovementDate',
                '<=',
                $request->end_date
            );
        }

        // Pagination
        $movements = $query
            ->orderByDesc('StockMovementID')
            ->paginate(15)
            ->withQueryString();

        // Summary statistics
        $totalMovements = StockMovement::count();

        $totalStockIn = StockMovement::where(
            'MovementType', 'IN'
        )->sum('Quantity');

        $totalStockOut = StockMovement::where(
            'MovementType', 'OUT'
        )->sum('Quantity');

        $netStock = $totalStockIn - $totalStockOut;

        // Movement types
        $movementTypes = StockMovement::select('MovementType')
            ->distinct()
            ->pluck('MovementType');

        // Pass all variables to Blade
        return view('stockmovements.index', compact(
            'movements',
            'totalMovements',
            'totalStockIn',
            'totalStockOut',
            'netStock',
            'movementTypes'
        ));
    }
}