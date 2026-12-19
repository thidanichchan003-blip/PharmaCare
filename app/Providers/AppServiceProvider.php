<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

use App\Observers\AuditObserver;
use App\Models\AuditLog;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Purchase;
use App\Models\Prescription;
use App\Models\Payment;
use App\Models\User;
use App\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Automatic audit observers

        Supplier::observe(AuditObserver::class);
        Customer::observe(AuditObserver::class);
        Purchase::observe(AuditObserver::class);
        Prescription::observe(AuditObserver::class);
        Payment::observe(AuditObserver::class);
        User::observe(AuditObserver::class);
        Role::observe(AuditObserver::class);

        // Record employee login

        Event::listen(Login::class, function (Login $event) {

            AuditLog::create([
                'UserID' => $event->user->UserID,
                'TableName' => 'Users',
                'RecordID' => $event->user->UserID,
                'ActionType' => 'LOGIN',
                'OldValue' => null,
                'NewValue' => null,
                'ActionDate' => now('Asia/Phnom_Penh')
            ]);

        });

        // Record employee logout

        Event::listen(Logout::class, function (Logout $event) {

            if ($event->user) {

                AuditLog::create([
                    'UserID' => $event->user->UserID,
                    'TableName' => 'Users',
                    'RecordID' => $event->user->UserID,
                    'ActionType' => 'LOGOUT',
                    'OldValue' => null,
                    'NewValue' => null,
                    'ActionDate' => now('Asia/Phnom_Penh')
                ]);

            }

        });
    }
}