<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    protected $table = 'PurchaseDetails';

    protected $primaryKey = 'PurchaseDetailID';

    public $timestamps = false;

    protected $fillable = [
        'PurchaseID',
        'MedicineID',
        'Quantity',
        'UnitCost'
    ];

    public function purchase()
    {
        return $this->belongsTo(
            Purchase::class,
            'PurchaseID',
            'PurchaseID'
        );
    }

    public function medicine()
    {
        return $this->belongsTo(
            Medicine::class,
            'MedicineID',
            'MedicineID'
        );
    }
}