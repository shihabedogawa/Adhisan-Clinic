<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $table = 'pasien';

    protected $fillable = [
        'no_rm', 'nik', 'nama', 'tanggal_lahir',
        'jenis_kelamin', 'alamat', 'no_hp'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class);
    }

    public function province()
    {
        return $this->belongsTo(\App\Models\Province::class);
    }

    public function regency()
    {
        return $this->belongsTo(\App\Models\Regency::class);
    }

    public function district()
    {
        return $this->belongsTo(\App\Models\District::class);
    }

    public function village()
    {
        return $this->belongsTo(\App\Models\Village::class);
    }

    public static function generateNoRM()
    {
        $last = self::latest()->first();

        $number = $last ? $last->id + 1 : 1;

        return 'RM-' . date('Ymd') . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}


