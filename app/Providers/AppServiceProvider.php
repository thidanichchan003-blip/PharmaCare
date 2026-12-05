<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

use App\Observers\AuditObserver;
use App\Models\AuditLog;
use App\Models\Medicine;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Purchase;
use App\Models\Sale;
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
        Medicine::observe(AuditObserver::class);
        Supplier::observe(AuditObserver::class);
        Customer::observe(AuditObserver::class);
        Purchase::observe(AuditObserver::class);
        Sale::observe(AuditObserver::class);
        Prescription::observe(AuditObserver::class);
        Payment::observe(AuditObserver::class);
        User::observe(AuditObserver::class);
        Role::observe(AuditObserver::class);

        Event::listen(Login::class, function (Login $event) {
            AuditLog::create([
                'UserID' => $event->user->UserID,
                'TableName' => 'Users',
                'RecordID' => $event->user->UserID,
                'ActionType' => 'LOGIN',
                'OldValue' => null,
                'NewValue' => null,
                'ActionDate' => now()
            ]);
        });

        Event::listen(Logout::class, function (Logout $event) {
            if ($event->user) {
                AuditLog::create([
                    'UserID' => $event->user->UserID,
                    'TableName' => 'Users',
                    'RecordID' => $event->user->UserID,
                    'ActionType' => 'LOGOUT',
                    'OldValue' => null,
                    'NewValue' => null,
                    'ActionDate' => now()
                ]);
            }
        });
    }
}