<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'AuditLogs';

    protected $primaryKey = 'AuditLogID';

    public $timestamps = false;

    protected $fillable = [
        'UserID',
        'TableName',
        'RecordID',
        'ActionType',
        'OldValue',
        'NewValue',
        'ActionDate'
    ];

    protected $casts = [
        'ActionDate' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'UserID',
            'UserID'
        );
    }
}