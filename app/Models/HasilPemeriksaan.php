<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilPemeriksaan extends Model
{
    /**
     * Nama tabel (WAJIB, non-English)
     */
    protected $table = 'hasil_pemeriksaan';

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'order_detail_id',
        'nilai_hasil',
        'interpretasi',
        'analis_id',
        'dokter_validasi_id',
        'waktu_pemeriksaan',
        'status_hasil',
    ];

    /**
     * Cast attributes
     */
    protected $casts = [
        'waktu_pemeriksaan' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function orderDetail()
    {
        return $this->belongsTo(OrderDetail::class);
    }

    public function analis()
    {
        return $this->belongsTo(User::class, 'analis_id');
    }

    public function dokter()
    {
        return $this->belongsTo(User::class, 'dokter_validasi_id');
    }

    public static function booted()
    {
        static::creating(function ($hasil) {
            if (self::where('order_detail_id', $hasil->order_detail_id)->exists()) {
                throw new \Exception('Hasil sudah pernah diinput');
            }
        });

        static::updating(function ($hasil) {

            $user = auth()->user();
            $statusLama = $hasil->getOriginal('status_hasil');

            // Jika bukan admin dan sudah selesai → tolak
            if (
                $statusLama === 'selesai'
                && $user->role !== 'admin'
            ) {
                throw new \Exception('Hasil sudah terkunci');
            }

            // Jika admin mengedit hasil selesai → turunkan ke pending
            if (
                $statusLama === 'selesai'
                && $user->role === 'admin'
            ) {
                $hasil->status_hasil = 'pending';
            }
        });

    }

}
