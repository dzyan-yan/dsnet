<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admin';

    protected $primaryKey = 'id_admin';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Nama kolom yang digunakan untuk login.
     */
    public function getAuthIdentifierName()
    {
        return 'id_admin';
    }

    /**
     * Password authentication.
     */
    public function getAuthPassword()
    {
        return $this->password;
    }
}
