<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Batch::with('medicine');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('BatchNumber', 'like', "%{$search}%")
                  ->orWhereHas('medicine', function ($m) use ($search) {
                      $m->where('MedicineName', 'like', "%{$search}%");
                  });
            });
        }

        $batches = $query->orderBy('ExpiryDate')->get();

        $totalBatches = Batch::count();

        $totalStock = Batch::sum('QuantityAvailable');

        $expiredBatches = Batch::where(
            'ExpiryDate', '<', today()->toDateString()
        )->count();

        $expiringSoon = Batch::whereBetween('ExpiryDate', [
            today()->toDateString(),
            today()->addDays(30)->toDateString()
        ])->count();

        return view('inventory.index', compact(
            'batches',
            'search',
            'totalBatches',
            'totalStock',
            'expiredBatches',
            'expiringSoon'
        ));
    }
}