<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $table = 'Medicines';

    protected $primaryKey = 'MedicineID';

    const CREATED_AT = 'CreatedAt';
    const UPDATED_AT = 'UpdatedAt';

    protected $fillable = [
        'CategoryID',
        'UnitID',
        'MedicineName',
        'GenericName',
        'BrandName',
        'MedicineCode',
        'Barcode',
        'Description',
        'PurchasePrice',
        'SellingPrice',
        'ReorderLevel',
        'IsActive'
    ];

    protected $casts = [
        'IsActive' => 'boolean',
        'PurchasePrice' => 'decimal:2',
        'SellingPrice' => 'decimal:2'
    ];
}