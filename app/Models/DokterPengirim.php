<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokterPengirim extends Model
{
    protected $table = 'dokter_pengirim';

    protected $fillable = [
        'nama_dokter', 'no_str', 'fee'
    ];

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class);
    }
}

