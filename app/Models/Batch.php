<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $table = 'Batches';

    protected $primaryKey = 'BatchID';

    public $timestamps = false;

    protected $fillable = [
        'MedicineID',
        'PurchaseDetailID',
        'BatchNumber',
        'ManufactureDate',
        'ExpiryDate',
        'QuantityReceived',
        'QuantityAvailable',
        'SellingPrice',
        'CreatedAt'
    ];

    protected $casts = [
        'ManufactureDate' => 'date',
        'ExpiryDate' => 'date',
        'CreatedAt' => 'datetime',
        'SellingPrice' => 'decimal:2'
    ];

    public function medicine()
    {
        return $this->belongsTo(
            Medicine::class,
            'MedicineID',
            'MedicineID'
        );
    }
}