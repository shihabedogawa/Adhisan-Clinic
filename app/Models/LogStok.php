<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogStok extends Model
{
    protected $table = 'log_stok';

    protected $fillable = [
        'reagen_id',
        'pemeriksaan_id',
        'jumlah',
        'tipe'
    ];

    public function reagen()
    {
        return $this->belongsTo(Reagen::class);
    }

    public function pemeriksaan()
    {
        return $this->belongsTo(Pemeriksaan::class);
    }
}

