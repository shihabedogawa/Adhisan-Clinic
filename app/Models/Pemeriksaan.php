<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemeriksaan extends Model
{
    /**
     * Nama tabel (non-English, WAJIB)
     */
    protected $table = 'pemeriksaan';

    protected $fillable = [
        'kode_pemeriksaan',
        'nama_pemeriksaan',
        'kategori',
        'jenis_hasil',
        'satuan',
        'harga',
    ];

    public function nilaiRujukan()
    {
        return $this->hasMany(NilaiRujukan::class);
    }

    public function orderDetail()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function paket()
    {
        return $this->belongsToMany(
            PaketPemeriksaan::class,
            'paket_detail'
        );
    }

    public function reagen()
    {
        return $this->belongsToMany(
            Reagen::class,
            'reagen_pemeriksaan'
        )->withPivot('jumlah_pakai');
    }
}
