<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'Roles';

    protected $primaryKey = 'RoleID';

    const CREATED_AT = 'CreatedAt';
    const UPDATED_AT = null;

    protected $fillable = [
        'RoleName',
        'Description',
        'IsActive',
        'CreatedAt'
    ];

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'UserRoles',
            'RoleID',
            'UserID'
        );
    }
}