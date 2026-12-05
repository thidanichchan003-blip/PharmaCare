<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $table = 'Units';

    protected $primaryKey = 'UnitID';

    public $timestamps = false;

    protected $fillable = [
        'UnitName',
        'UnitSymbol',
        'Description',
        'IsActive'
    ];

    protected $casts = [
        'IsActive' => 'boolean'
    ];

    public function medicines()
    {
        return $this->hasMany(
            Medicine::class,
            'UnitID',
            'UnitID'
        );
    }
}