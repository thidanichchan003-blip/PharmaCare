<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'Suppliers';

    protected $primaryKey = 'SupplierID';

    public $timestamps = false;

    protected $fillable = [
        'SupplierName',
        'ContactPerson',
        'Phone',
        'Email',
        'Address',
        'Status',
        'CreatedAt'
    ];

    protected $casts = [
        'CreatedAt' => 'datetime'
    ];
}