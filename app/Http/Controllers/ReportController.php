<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        $startDate = $request->input(
            'start_date',
            now()->startOfMonth()->toDateString()
        );

        $endDate = $request->input(
            'end_date',
            now()->toDateString()
        );

        $salesQuery = DB::table('Sales')
            ->whereDate('SaleDate', '>=', $startDate)
            ->whereDate('SaleDate', '<=', $endDate);

        $totalSales = (clone $salesQuery)
            ->sum('TotalAmount');

        $totalPurchases = DB::table('Purchases')
            ->whereBetween('PurchaseDate', [
                $startDate, $endDate
            ])
            ->sum('TotalAmount');

        $totalPayments = DB::table('Payments')
            ->whereDate('PaymentDate', '>=', $startDate)
            ->whereDate('PaymentDate', '<=', $endDate)
            ->whereIn('Status', ['Completed', 'Paid'])
            ->sum('Amount');

        $totalStock = DB::table('Batches')
            ->whereDate('ExpiryDate', '>=', today())
            ->sum('QuantityAvailable');

        $sales = $salesQuery
            ->leftJoin(
                'Customers',
                'Sales.CustomerID',
                '=',
                'Customers.CustomerID'
            )
            ->select(
                'Sales.*',
                'Customers.CustomerName'
            )
            ->orderByDesc('SaleDate')
            ->get();

        $lowStock = DB::table('Medicines as m')
            ->leftJoin('Batches as b', function ($join) {
                $join->on('m.MedicineID', '=', 'b.MedicineID')
                    ->where('b.ExpiryDate', '>=', today()->toDateString());
            })
            ->where('m.IsActive', 1)
            ->select(
                'm.MedicineID',
                'm.MedicineName',
                'm.ReorderLevel'
            )
            ->selectRaw(
                'COALESCE(SUM(b.QuantityAvailable), 0) AS CurrentStock'
            )
            ->groupBy(
                'm.MedicineID',
                'm.MedicineName',
                'm.ReorderLevel'
            )
            ->havingRaw(
                'COALESCE(SUM(b.QuantityAvailable), 0) <= m.ReorderLevel'
            )
            ->get();

        $expiredBatches = DB::table('Batches')
            ->join(
                'Medicines',
                'Batches.MedicineID',
                '=',
                'Medicines.MedicineID'
            )
            ->whereDate('ExpiryDate', '<', today())
            ->where('QuantityAvailable', '>', 0)
            ->select(
                'Batches.*',
                'Medicines.MedicineName'
            )
            ->get();

        return view('reports.index', compact(
            'startDate',
            'endDate',
            'totalSales',
            'totalPurchases',
            'totalPayments',
            'totalStock',
            'sales',
            'lowStock',
            'expiredBatches'
        ));
    }
}