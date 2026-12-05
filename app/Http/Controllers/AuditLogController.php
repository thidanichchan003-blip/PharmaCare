<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $logs = AuditLog::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('TableName', 'like', "%{$search}%")
                      ->orWhere('ActionType', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($user) use ($search) {
                          $user->where('Username', 'like', "%{$search}%");
                      });
                });
            })
            ->orderByDesc('AuditLogID')
            ->paginate(20)
            ->withQueryString();

        return view('auditlogs.index', compact('logs', 'search'));
    }
}