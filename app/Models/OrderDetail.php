<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    /**
     * Nama tabel (karena tidak pakai plural Laravel)
     */
    protected $table = 'order_detail';

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'order_id',
        'pemeriksaan_id',
        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    /**
     * Order induk pemeriksaan
     */
    public function order()
    {
        return $this->belongsTo(OrderPemeriksaan::class, 'order_id');
    }

    /**
     * Master pemeriksaan
     */
    public function pemeriksaan()
    {
        return $this->belongsTo(Pemeriksaan::class);
    }

    /**
     * Hasil pemeriksaan
     */
    public function hasil()
    {
        return $this->hasOne(HasilPemeriksaan::class);
    }
}
