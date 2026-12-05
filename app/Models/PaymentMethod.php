<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $table = 'PaymentMethods';

    protected $primaryKey = 'PaymentMethodID';

    public $timestamps = false;

    protected $fillable = [
        'MethodName',
        'Description',
        'IsActive'
    ];

    protected $casts = [
        'IsActive' => 'boolean'
    ];

    public function payments()
    {
        return $this->hasMany(
            Payment::class,
            'PaymentMethodID',
            'PaymentMethodID'
        );
    }
}