<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    //
    protected $table = 'admin';
    protected $fillable = ['name', 'email', 'password', 'role'];

    /**
     * Check if admin has a specific role
     */
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    /**
     * Check if admin is a super admin
     */
    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    /**
     * Get all available roles
     */
    public static function getRoles()
    {
        return ['admin', 'super_admin', 'moderator'];
    }
}
