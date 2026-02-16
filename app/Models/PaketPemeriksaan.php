<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketPemeriksaan extends Model
{
    protected $fillable = [
        'nama_paket', 'harga_paket'
    ];

    public function pemeriksaan()
    {
        return $this->belongsToMany(
            Pemeriksaan::class,
            'paket_detail'
        );
    }
}

