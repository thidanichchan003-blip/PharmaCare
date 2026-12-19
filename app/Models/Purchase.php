<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $table = 'Purchases';

    protected $primaryKey = 'PurchaseID';

    public $timestamps = false;

    protected $fillable = [
        'SupplierID',
        'UserID',
        'PurchaseDate',
        'TotalAmount',
        'PurchaseStatus',
        'CreatedAt',
        'PaymentStatus'
    ];

    public function supplier()
    {
        return $this->belongsTo(
            Supplier::class,
            'SupplierID',
            'SupplierID'
        );
    }

    public function details()
    {
        return $this->hasMany(
            PurchaseDetail::class,
            'PurchaseID',
            'PurchaseID'
        );
    }
}