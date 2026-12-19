<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        abort_unless($user && $user->Status, 403);

        // Employee roles

        $isAdmin = $user->hasRole('Admin');

        $isPharmacist = $user->hasRole('Pharmacist');

        $isCashier = $user->hasRole('Cashier');

        $isInventoryManager = $user->hasRole('Inventory Manager');

        abort_unless(
            $isAdmin || $isPharmacist ||
            $isCashier || $isInventoryManager,
            403
        );

        // Dashboard permissions

        $canViewFinance = $isAdmin || $isCashier;

        $canViewSales = $isAdmin || $isCashier || $isPharmacist;

        $canViewInventory = $isAdmin || $isInventoryManager || $isPharmacist;

        $canViewSuppliers = $isAdmin || $isInventoryManager;

        $canViewAudit = $isAdmin;

        // Date configuration

        $today = today('Asia/Phnom_Penh')->toDateString();

        $expiryLimit = today('Asia/Phnom_Penh')
            ->addDays(30)
            ->toDateString();

        $year = now('Asia/Phnom_Penh')->year;

        $month = now('Asia/Phnom_Penh')->month;

        // Default values

        $totalMedicines = 0;
        $totalCustomers = 0;
        $totalSuppliers = 0;

        $totalSales = 0;
        $totalPurchases = 0;
        $totalPayments = 0;
        $outstandingBalance = 0;
        $collectionRate = 0;

        $todaySales = 0;
        $todayTransactions = 0;
        $currentMonthSales = 0;

        $paidSales = 0;
        $unpaidSales = 0;
        $partialSales = 0;

        $availableStock = 0;
        $outOfStock = 0;
        $expiredStock = 0;
        $pendingPurchases = 0;

        $lowStock = collect();
        $expiringSoon = collect();
        $expiredBatches = collect();
        $bestSellingMedicines = collect();
        $recentSales = collect();
        $recentActivities = collect();

        $salesChart = array_fill(0, 12, 0);
        $purchaseChart = array_fill(0, 12, 0);

        // General statistics

        $totalMedicines = DB::table('Medicines')
            ->count();

        // Available inventory stock

        $availableStock = DB::table('Batches as b')
            ->join(
                'Medicines as m',
                'b.MedicineID',
                '=',
                'm.MedicineID'
            )
            ->where('m.IsActive', 1)
            ->whereDate('b.ExpiryDate', '>', $today)
            ->where('b.QuantityAvailable', '>', 0)
            ->sum('b.QuantityAvailable');

        // Sales statistics

        if ($canViewSales) {

            $totalCustomers = DB::table('Customers')
                ->count();

            $todaySales = DB::table('Sales')
                ->whereDate('SaleDate', $today)
                ->sum('TotalAmount');

            $todayTransactions = DB::table('Sales')
                ->whereDate('SaleDate', $today)
                ->count();

        }

        // Financial statistics

        if ($canViewFinance) {

            $totalSales = DB::table('Sales')
                ->sum('TotalAmount');

            $totalPayments = DB::table('Payments')
                ->where('Status', 'Completed')
                ->sum('Amount');

            $outstandingBalance = max(
                0,
                $totalSales - $totalPayments
            );

            $collectionRate = $totalSales > 0
                ? round(($totalPayments / $totalSales) * 100, 2)
                : 0;

            $currentMonthSales = DB::table('Sales')
                ->whereYear('SaleDate', $year)
                ->whereMonth('SaleDate', $month)
                ->sum('TotalAmount');

            $paidSales = DB::table('Sales')
                ->where('PaymentStatus', 'Paid')
                ->count();

            $unpaidSales = DB::table('Sales')
                ->where('PaymentStatus', 'Unpaid')
                ->count();

            $partialSales = DB::table('Sales')
                ->where('PaymentStatus', 'Partial')
                ->count();

            // Best selling medicines

            $bestSellingMedicines = DB::table('SaleDetails as sd')
                ->join(
                    'Medicines as m',
                    'sd.MedicineID',
                    '=',
                    'm.MedicineID'
                )
                ->select(
                    'm.MedicineID',
                    'm.MedicineName'
                )
                ->selectRaw(
                    'sum(sd.Quantity) as TotalQuantity'
                )
                ->selectRaw(
                    'sum(sd.Subtotal) as TotalRevenue'
                )
                ->groupBy(
                    'm.MedicineID',
                    'm.MedicineName'
                )
                ->orderByDesc('TotalQuantity')
                ->limit(5)
                ->get();

            // Recent sales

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

            // Monthly sales chart

            $monthlySales = DB::table('Sales')
                ->whereYear('SaleDate', $year)
                ->selectRaw(
                    'month(SaleDate) as Month,
                     sum(TotalAmount) as Total'
                )
                ->groupByRaw('month(SaleDate)')
                ->pluck('Total', 'Month');

            for ($i = 1; $i <= 12; $i++) {

                $salesChart[$i - 1] = (float) (
                    $monthlySales[$i] ?? 0
                );

            }

        }

        // Supplier and purchase statistics

        if ($canViewSuppliers) {

            $totalSuppliers = DB::table('Suppliers')
                ->count();

            $pendingPurchases = DB::table('Purchases')
                ->where('PurchaseStatus', 'Pending')
                ->count();

        }

        // Purchase financial statistics - Admin only

        if ($isAdmin) {

            $totalPurchases = DB::table('Purchases')
                ->sum('TotalAmount');

            $monthlyPurchases = DB::table('Purchases')
                ->whereYear('PurchaseDate', $year)
                ->selectRaw(
                    'month(PurchaseDate) as Month,
                     sum(TotalAmount) as Total'
                )
                ->groupByRaw('month(PurchaseDate)')
                ->pluck('Total', 'Month');

            for ($i = 1; $i <= 12; $i++) {

                $purchaseChart[$i - 1] = (float) (
                    $monthlyPurchases[$i] ?? 0
                );

            }

        }

        // Inventory statistics

        if ($canViewInventory) {

            // Low stock medicines

            $lowStock = DB::table('Medicines as m')
                ->leftJoin('Batches as b', function ($join) use ($today) {

                    $join->on(
                        'm.MedicineID',
                        '=',
                        'b.MedicineID'
                    )
                    ->whereDate('b.ExpiryDate', '>', $today);

                })
                ->where('m.IsActive', 1)
                ->select(
                    'm.MedicineID',
                    'm.MedicineName',
                    'm.ReorderLevel'
                )
                ->selectRaw(
                    'coalesce(sum(b.QuantityAvailable), 0) as Stock'
                )
                ->groupBy(
                    'm.MedicineID',
                    'm.MedicineName',
                    'm.ReorderLevel'
                )
                ->havingRaw(
                    'coalesce(sum(b.QuantityAvailable), 0)
                    <= coalesce(m.ReorderLevel, 0)'
                )
                ->orderBy('Stock')
                ->get();

            // Out of stock medicines

            $outOfStock = $lowStock
                ->filter(function ($medicine) {
                    return $medicine->Stock <= 0;
                })
                ->count();

            // Expiring soon

            $expiringSoon = DB::table('Batches as b')
                ->join(
                    'Medicines as m',
                    'b.MedicineID',
                    '=',
                    'm.MedicineID'
                )
                ->whereDate('b.ExpiryDate', '>', $today)
                ->whereDate('b.ExpiryDate', '<=', $expiryLimit)
                ->where('b.QuantityAvailable', '>', 0)
                ->select(
                    'm.MedicineName',
                    'b.BatchNumber',
                    'b.ExpiryDate',
                    'b.QuantityAvailable'
                )
                ->orderBy('b.ExpiryDate')
                ->get();

            // Expired medicine batches

            $expiredBatches = DB::table('Batches as b')
                ->join(
                    'Medicines as m',
                    'b.MedicineID',
                    '=',
                    'm.MedicineID'
                )
                ->whereDate('b.ExpiryDate', '<=', $today)
                ->where('b.QuantityAvailable', '>', 0)
                ->select(
                    'm.MedicineName',
                    'b.BatchNumber',
                    'b.ExpiryDate',
                    'b.QuantityAvailable'
                )
                ->orderBy('b.ExpiryDate')
                ->get();

            $expiredStock = $expiredBatches
                ->sum('QuantityAvailable');

        }

        // Recent system activities - Admin only

        if ($canViewAudit) {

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

        }

        // Return dashboard data

        return view('dashboard', compact(

            // Employee roles

            'isAdmin',
            'isPharmacist',
            'isCashier',
            'isInventoryManager',

            // Dashboard permissions

            'canViewFinance',
            'canViewSales',
            'canViewInventory',
            'canViewSuppliers',
            'canViewAudit',

            // Dashboard statistics

            'totalMedicines',
            'totalCustomers',
            'totalSuppliers',
            'totalSales',
            'totalPurchases',
            'totalPayments',
            'outstandingBalance',
            'collectionRate',
            'todaySales',
            'todayTransactions',
            'currentMonthSales',
            'paidSales',
            'unpaidSales',
            'partialSales',
            'availableStock',
            'lowStock',
            'outOfStock',
            'expiringSoon',
            'expiredBatches',
            'expiredStock',
            'pendingPurchases',
            'bestSellingMedicines',
            'recentSales',
            'salesChart',
            'purchaseChart',
            'recentActivities'

        ));
    }
}