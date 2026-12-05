<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $table = 'StockMovements';

    protected $primaryKey = 'StockMovementID';

    public $timestamps = false;

    protected $fillable = [
        'BatchID',
        'MovementType',
        'Quantity',
        'ReferenceType',
        'ReferenceID',
        'MovementDate',
        'UserID',
        'Remarks'
    ];

    protected $casts = [
        'MovementDate' => 'datetime',
        'Quantity' => 'integer'
    ];

    public function batch()
    {
        return $this->belongsTo(
            Batch::class,
            'BatchID',
            'BatchID'
        );
    }

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'UserID',
            'UserID'
        );
    }
}