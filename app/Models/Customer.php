<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'Customers';

    protected $primaryKey = 'CustomerID';

    public $timestamps = false;

    protected $fillable = [
        'CustomerName',
        'Phone',
        'Email',
        'Address'
    ];
}