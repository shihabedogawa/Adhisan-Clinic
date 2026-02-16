<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $fillable = [
        'pasien_id', 'tanggal_kunjungan',
        'sumber_order', 'dokter_pengirim_id',
        'status_kunjungan'
    ];

    protected $table = 'kunjungan';

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }

    public function dokterPengirim()
    {
        return $this->belongsTo(DokterPengirim::class);
    }

    public function orderPemeriksaan()
    {
        return $this->hasMany(OrderPemeriksaan::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}

