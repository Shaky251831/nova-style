<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function esAdministrador()
    {
        return $this->role === 'administrador';
    }

    public function esSupervisor()
    {
        return $this->role === 'supervisor';
    }

    public function esVendedor()
    {
        return $this->role === 'vendedor';
    }

    public function esAlmacenista()
    {
        return $this->role === 'almacenista';
    }
}
