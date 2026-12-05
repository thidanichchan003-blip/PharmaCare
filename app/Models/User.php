<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'Users';

    protected $primaryKey = 'UserID';

    const CREATED_AT = 'CreatedAt';
    const UPDATED_AT = 'UpdatedAt';

    protected $fillable = [
        'Username',
        'PasswordHash',
        'FullName',
        'Email',
        'Phone',
        'Status'
    ];

    protected $hidden = [
        'PasswordHash'
    ];

    protected $casts = [
        'Status' => 'boolean'
    ];

    public function getAuthPasswordName()
    {
        return 'PasswordHash';
    }

    public function getAuthPassword()
    {
        return $this->PasswordHash;
    }

    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'UserRoles',
            'UserID',
            'RoleID'
        );
    }

    public function hasRole($role)
    {
        return $this->roles()
            ->where('RoleName', $role)
            ->where('IsActive', 1)
            ->exists();
    }
}