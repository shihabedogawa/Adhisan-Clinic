<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderPemeriksaan extends Model
{
    /**
     * Nama tabel (non-English)
     */
    protected $table = 'order_pemeriksaan';

    protected $fillable = [
        'kunjungan_id',
        'tipe_order',
        'paket_id',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public function paket()
    {
        return $this->belongsTo(PaketPemeriksaan::class);
    }

    public function detail()
    {
        return $this->hasMany(OrderDetail::class, 'order_id');
    }
}
