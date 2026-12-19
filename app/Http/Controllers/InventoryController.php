<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $today = today()->toDateString();
        $expiryLimit = today()->addDays(30)->toDateString();
        $lowStockLimit = 10;

        $query = Batch::with('medicine');

        // Search medicine or batch number

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('BatchNumber', 'like', "%{$search}%")
                  ->orWhereHas('medicine', function ($m) use ($search) {
                      $m->where('MedicineName', 'like', "%{$search}%");
                  });
            });
        }

        // Filter inventory status

        switch ($status) {

            case 'low_stock':

                $query->where('QuantityAvailable', '>', 0)
                      ->where('QuantityAvailable', '<=', $lowStockLimit)
                      ->whereDate('ExpiryDate', '>', $today);

                break;

            case 'out_of_stock':

                $query->where('QuantityAvailable', '<=', 0);

                break;

            case 'expired':

                $query->whereDate('ExpiryDate', '<=', $today)
                      ->where('QuantityAvailable', '>', 0);

                break;

            case 'expiring_soon':

                $query->whereDate('ExpiryDate', '>', $today)
                      ->whereDate('ExpiryDate', '<=', $expiryLimit)
                      ->where('QuantityAvailable', '>', 0);

                break;

            case 'available':

                $query->where('QuantityAvailable', '>', $lowStockLimit)
                      ->whereDate('ExpiryDate', '>', $expiryLimit);

                break;
        }

        $batches = $query->orderBy('ExpiryDate')->get();

        // Total batches

        $totalBatches = Batch::count();

        // Total physical stock

        $totalStock = Batch::sum('QuantityAvailable');

        // Unexpired stock

        $availableStock = Batch::whereDate('ExpiryDate', '>', $today)
            ->sum('QuantityAvailable');

        // Low stock batches

        $lowStock = Batch::where('QuantityAvailable', '>', 0)
            ->where('QuantityAvailable', '<=', $lowStockLimit)
            ->whereDate('ExpiryDate', '>', $today)
            ->count();

        // Out of stock batches

        $outOfStock = Batch::where('QuantityAvailable', '<=', 0)
            ->count();

        // Expired batches with remaining stock

        $expiredBatches = Batch::whereDate('ExpiryDate', '<=', $today)
            ->where('QuantityAvailable', '>', 0)
            ->count();

        // Expiring within 30 days

        $expiringSoon = Batch::whereDate('ExpiryDate', '>', $today)
            ->whereDate('ExpiryDate', '<=', $expiryLimit)
            ->where('QuantityAvailable', '>', 0)
            ->count();

        // Healthy batches

        $availableBatches = Batch::where('QuantityAvailable', '>', $lowStockLimit)
            ->whereDate('ExpiryDate', '>', $expiryLimit)
            ->count();

        return view('inventory.index', compact(
            'batches',
            'search',
            'status',
            'totalBatches',
            'totalStock',
            'availableStock',
            'lowStock',
            'outOfStock',
            'expiredBatches',
            'expiringSoon',
            'availableBatches',
            'lowStockLimit',
            'today',
            'expiryLimit'
        ));
    }
}