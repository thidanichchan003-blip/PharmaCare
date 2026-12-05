<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $table = 'Sales';

    protected $primaryKey = 'SaleID';

    public $timestamps = false;

    protected $fillable = [
        'CustomerID',
        'UserID',
        'SaleDate',
        'SubTotal',
        'DiscountAmount',
        'TotalAmount',
        'PaymentStatus',
        'CreatedAt'
    ];

    public function customer()
    {
        return $this->belongsTo(
            Customer::class,
            'CustomerID',
            'CustomerID'
        );
    }

    public function details()
    {
        return $this->hasMany(
            SaleDetail::class,
            'SaleID',
            'SaleID'
        );
    }
}