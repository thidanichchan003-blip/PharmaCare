<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $action = $request->action;
        $table = $request->table;
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;

        // Activity Statistics

        $totalActivities = AuditLog::count();

        $todayActivities = AuditLog::whereDate(
            'ActionDate', today()
        )->count();

        $activeEmployees = AuditLog::whereDate(
            'ActionDate', today()
        )
        ->whereNotNull('UserID')
        ->distinct()
        ->count('UserID');

        // Available Modules

        $tables = AuditLog::select('TableName')
            ->distinct()
            ->orderBy('TableName')
            ->pluck('TableName');

        // Search and Filter Activities

        $logs = AuditLog::with('user')

            ->when($search, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('TableName', 'like', "%{$search}%")

                    ->orWhere('ActionType', 'like', "%{$search}%")

                    ->orWhereHas('user', function ($u) use ($search) {

                        $u->where('Username', 'like', "%{$search}%");

                    });

                    if (is_numeric($search)) {

                        $q->orWhere('RecordID', $search);

                    }
                });
            })

            ->when($action, function ($query) use ($action) {

                $query->where('ActionType', $action);

            })

            ->when($table, function ($query) use ($table) {

                $query->where('TableName', $table);

            })

            ->when($dateFrom, function ($query) use ($dateFrom) {

                $query->whereDate('ActionDate', '>=', $dateFrom);

            })

            ->when($dateTo, function ($query) use ($dateTo) {

                $query->whereDate('ActionDate', '<=', $dateTo);

            })

            ->orderByDesc('AuditLogID')
            ->paginate(15)
            ->withQueryString();

        return view('auditlogs.index', compact(
            'logs',
            'tables',
            'totalActivities',
            'todayActivities',
            'activeEmployees'
        ));
    }
}