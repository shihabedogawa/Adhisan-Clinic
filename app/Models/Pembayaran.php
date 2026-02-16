<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    /**
     * Nama tabel (non-English)
     */
    protected $table = 'pembayaran';

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'kunjungan_id',
        'metode',
        'total',
        'diskon',
        'status',
        'tanggal_bayar',
    ];

    /**
     * Cast attributes
     */
    protected $casts = [
        'tanggal_bayar' => 'date',
        'total' => 'decimal:2',
        'diskon' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    /**
     * Pembayaran milik satu kunjungan
     */
    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }
}
