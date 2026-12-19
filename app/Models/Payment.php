<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'Payments';

    protected $primaryKey = 'PaymentID';

    public $timestamps = false;

    protected $fillable = [
        'SaleID',
        'PaymentMethodID',
        'UserID',
        'Amount',
        'PaymentDate',
        'ReferenceNo',
        'Status'
    ];

    protected $casts = [
        'PaymentDate' => 'datetime',
        'Amount' => 'decimal:2'
    ];

    public function paymentMethod()
    {
        return $this->belongsTo(
            PaymentMethod::class,
            'PaymentMethodID',
            'PaymentMethodID'
        );
    }

    public function sale()
    {
        return $this->belongsTo(
            Sale::class,
            'SaleID',
            'SaleID'
        );
    }

    // Employee responsible for receiving payment

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'UserID',
            'UserID'
        );
    }
}