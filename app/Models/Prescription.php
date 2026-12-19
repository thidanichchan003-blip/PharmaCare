<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $table = 'Prescriptions';

    protected $primaryKey = 'PrescriptionID';

    public $timestamps = false;

    protected $fillable = [
        'CustomerID',
        'DoctorID',
        'UserID',
        'PrescriptionDate',
        'Notes',
        'Status',
        'CreatedAt'
    ];

    public function customer()
    {
        return $this->belongsTo(
            Customer::class,
            'CustomerID',
            'CustomerID'
        );
    }

    public function doctor()
    {
        return $this->belongsTo(
            Doctor::class,
            'DoctorID',
            'DoctorID'
        );
    }

    // Employee responsible for registering prescription

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'UserID',
            'UserID'
        );
    }

    public function details()
    {
        return $this->hasMany(
            PrescriptionDetail::class,
            'PrescriptionID',
            'PrescriptionID'
        );
    }
}