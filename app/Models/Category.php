<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'Categories';

    protected $primaryKey = 'CategoryID';

    public $timestamps = false;

    protected $fillable = [
        'CategoryName',
        'Description',
        'CreatedAt',
        'IsActive'
    ];

    protected $casts = [
        'CreatedAt' => 'datetime',
        'IsActive' => 'boolean'
    ];

    public function medicines()
    {
        return $this->hasMany(
            Medicine::class,
            'CategoryID',
            'CategoryID'
        );
    }
}