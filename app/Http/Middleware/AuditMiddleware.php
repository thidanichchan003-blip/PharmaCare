<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AuditMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Get the authenticated employee

        $userId = auth()->user()?->UserID;

        // Get the SQL Server connection

        $connection = DB::connection();

        // Pass employee ID to SQL Server

        $connection->statement(
            "exec sys.sp_set_session_context
                @key = N'UserID',
                @value = ?",
            [$userId]
        );

        try {

            return $next($request);

        } finally {

            // Clear employee ID after the request

            $connection->statement(
                "exec sys.sp_set_session_context
                    @key = N'UserID',
                    @value = null"
            );
        }
    }
}