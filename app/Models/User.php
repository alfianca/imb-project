<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // SUPER_ADMIN | ADMIN | USER
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // 🔗 RELATIONSHIP
    public function pengajuanImb()
    {
        return $this->hasMany(PengajuanImb::class);
    }
}
