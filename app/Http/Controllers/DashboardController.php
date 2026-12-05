<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMedicines = DB::table('Medicines')->count();

        $totalCustomers = DB::table('Customers')->count();

        $totalSuppliers = DB::table('Suppliers')->count();

        $totalSales = DB::table('Sales')->sum('TotalAmount');

        $totalPurchases = DB::table('Purchases')->sum('TotalAmount');

        $totalPayments = DB::table('Payments')->sum('Amount');

        $availableStock = DB::table('Batches')
            ->whereDate('ExpiryDate', '>=', today())
            ->sum('QuantityAvailable');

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
                'COALESCE(SUM(b.QuantityAvailable), 0) as Stock'
            )
            ->groupBy(
                'm.MedicineID',
                'm.MedicineName',
                'm.ReorderLevel'
            )
            ->havingRaw(
                'COALESCE(SUM(b.QuantityAvailable), 0) <= COALESCE(m.ReorderLevel, 0)'
            )
            ->get();

        $expiringSoon = DB::table('Batches as b')
            ->join(
                'Medicines as m',
                'b.MedicineID',
                '=',
                'm.MedicineID'
            )
            ->whereBetween('b.ExpiryDate', [
                today()->toDateString(),
                today()->addDays(30)->toDateString()
            ])
            ->where('b.QuantityAvailable', '>', 0)
            ->select(
                'm.MedicineName',
                'b.BatchNumber',
                'b.ExpiryDate',
                'b.QuantityAvailable'
            )
            ->orderBy('b.ExpiryDate')
            ->get();

        $recentSales = DB::table('Sales as s')
            ->leftJoin(
                'Customers as c',
                's.CustomerID',
                '=',
                'c.CustomerID'
            )
            ->select(
                's.SaleID',
                'c.CustomerName',
                's.SaleDate',
                's.TotalAmount',
                's.PaymentStatus'
            )
            ->orderByDesc('s.SaleID')
            ->limit(5)
            ->get();

        $monthlySales = DB::table('Sales')
            ->whereYear('SaleDate', now()->year)
            ->selectRaw(
                'MONTH(SaleDate) as Month, SUM(TotalAmount) as Total'
            )
            ->groupByRaw('MONTH(SaleDate)')
            ->pluck('Total', 'Month');

        $salesChart = [];

        for ($month = 1; $month <= 12; $month++) {
            $salesChart[] = (float) ($monthlySales[$month] ?? 0);
        }

        $recentActivities = DB::table('AuditLogs as a')
            ->leftJoin(
                'Users as u',
                'a.UserID',
                '=',
                'u.UserID'
            )
            ->select(
                'u.Username',
                'a.TableName',
                'a.ActionType',
                'a.ActionDate'
            )
            ->orderByDesc('a.AuditLogID')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalMedicines',
            'totalCustomers',
            'totalSuppliers',
            'totalSales',
            'totalPurchases',
            'totalPayments',
            'availableStock',
            'lowStock',
            'expiringSoon',
            'recentSales',
            'salesChart',
            'recentActivities'
        ));
    }
}