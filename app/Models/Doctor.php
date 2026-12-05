<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $table = 'Doctors';

    protected $primaryKey = 'DoctorID';

    public $timestamps = false;

    protected $fillable = [
        'DoctorName',
        'Specialization',
        'Phone',
        'Email',
        'Status'
    ];

    public function prescriptions()
    {
        return $this->hasMany(
            Prescription::class,
            'DoctorID',
            'DoctorID'
        );
    }
}