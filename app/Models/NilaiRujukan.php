<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiRujukan extends Model
{
    protected $table = 'nilai_rujukan';
    public $timestamps = false;

    protected $fillable = [
        'pemeriksaan_id',
        'usia_min', 'usia_max',
        'jenis_kelamin',
        'nilai_min', 'nilai_max'
    ];

    public function pemeriksaan()
    {
        return $this->belongsTo(Pemeriksaan::class);
    }
}

