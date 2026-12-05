<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleDetail extends Model
{
    protected $table = 'SaleDetails';

    protected $primaryKey = 'SaleDetailID';

    public $timestamps = false;

    protected $fillable = [
        'SaleID',
        'MedicineID',
        'BatchID',
        'PrescriptionDetailID',
        'Quantity',
        'UnitPrice',
        'Subtotal'
    ];

    public function sale()
    {
        return $this->belongsTo(
            Sale::class,
            'SaleID',
            'SaleID'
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