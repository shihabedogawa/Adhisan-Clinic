<?php

namespace App\Http\Controllers;

use App\Models\HasilPemeriksaan;
use Illuminate\Http\Request;
use PDF;

class LaporanController extends Controller
{
    public function hasil(HasilPemeriksaan $hasil)
    {
        // 🔒 RULE BESI
        if ($hasil->status_hasil !== 'selesai') {
            abort(403, 'Hasil belum divalidasi');
        }

        AuditLog::log(
            'Cetak hasil pemeriksaan',
            'hasil_pemeriksaan'
        );

        $pdf = PDF::loadView('laporan.hasil', [
            'hasil' => $hasil
        ])->setPaper('A4');

        return $pdf->stream('hasil-lab-'.$hasil->id.'.pdf');
    }
}
