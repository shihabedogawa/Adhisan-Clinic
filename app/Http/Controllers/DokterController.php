<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HasilPemeriksaan;
use App\Models\AuditLog;


class DokterController extends Controller
{
    public function validasi(HasilPemeriksaan $hasil)
    {
        $user = auth()->user();

        // Jika bukan admin, hanya boleh validasi jika status = proses
        if (
            $user->role !== 'admin'
            && $hasil->status_hasil !== 'proses'
        ) {
            abort(403, 'Hasil belum siap divalidasi');
        }

        $hasil->update([
            'dokter_validasi_id' => $user->id,
            'status_hasil'       => 'selesai'
        ]);

        AuditLog::create([
            'user_id'  => $user->id,
            'aktivitas'=> $user->role === 'admin'
                ? 'Admin melakukan validasi hasil'
                : 'Dokter melakukan validasi hasil',
            'tabel'    => 'hasil_pemeriksaan'
        ]);

        return back()->with('success', 'Hasil berhasil divalidasi');
    }
}

