<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_log';

    protected $fillable = [
        'user_id', 'aktivitas', 'tabel'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function log(string $aktivitas, string $tabel = null): void
    {
        self::create([
            'user_id'  => auth()->id(),
            'aktivitas'=> $aktivitas,
            'tabel'    => $tabel,
        ]);
    }
}

