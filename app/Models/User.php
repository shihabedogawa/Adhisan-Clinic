<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'nama', 'email', 'password', 'role'
    ];

    public function hasilSebagaiAnalis()
    {
        return $this->hasMany(HasilPemeriksaan::class, 'analis_id');
    }

    public function hasilSebagaiDokter()
    {
        return $this->hasMany(HasilPemeriksaan::class, 'dokter_validasi_id');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isAnalis()
    {
        return $this->role === 'analis';
    }

    public function isDokter()
    {
        return $this->role === 'dokter';
    }

}

