<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrescriptionDetail extends Model
{
    protected $table = 'PrescriptionDetails';

    protected $primaryKey = 'PrescriptionDetailID';

    public $timestamps = false;

    protected $fillable = [
        'PrescriptionID',
        'MedicineID',
        'Quantity',
        'Dosage',
        'Instructions'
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