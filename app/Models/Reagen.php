<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reagen extends Model
{
    /**
     * Nama tabel (non-English)
     */
    protected $table = 'reagen';

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'nama_reagen',
        'stok_awal',
        'stok_sisa',
        'stok_minimum',
        'satuan',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function pemeriksaan()
    {
        return $this->belongsToMany(
            Pemeriksaan::class,
            'reagen_pemeriksaan'
        )->withPivot('jumlah_pakai');
    }

    public function logStok()
    {
        return $this->hasMany(LogStok::class);
    }
}
