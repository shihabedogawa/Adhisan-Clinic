<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

// MODELS
use App\Models\Pasien;
use App\Models\Kunjungan;
use App\Models\OrderDetail;
use App\Models\Pembayaran;
use App\Models\HasilPemeriksaan;
use App\Models\Reagen;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return match ($user->role) {
            'analis' => $this->dashboardAnalis(),
            'dokter' => $this->dashboardDokter(),
            default  => $this->dashboardAdmin(),
        };
    }

    /**
     * =========================
     * DASHBOARD ADMIN
     * =========================
     */
    private function dashboardAdmin()
    {
        return view('dashboard.admin', [
            'totalPasien' => Pasien::count(),

            'kunjunganHariIni' => Kunjungan::whereDate(
                'tanggal_kunjungan',
                Carbon::today()
            )->count(),

            'pemeriksaanHariIni' => OrderDetail::whereDate(
                'created_at',
                Carbon::today()
            )->count(),

            'pendapatanHariIni' => Pembayaran::whereDate(
                'tanggal_bayar',
                Carbon::today()
            )
                ->where('status', 'lunas')
                ->sum('total'),

            'hasilPendingAnalis' => OrderDetail::where('status', 'pending')->count(),

            'hasilPendingDokter' => HasilPemeriksaan::whereNull('dokter_validasi_id')->count(),

            'stokKritis' => Reagen::whereColumn(
                'stok_sisa',
                '<=',
                'stok_minimum'
            )->count(),
        ]);
    }

    /**
     * =========================
     * DASHBOARD ANALIS
     * =========================
     */
    private function dashboardAnalis()
    {
        return view('dashboard.analis', [
            'hasilPending' => OrderDetail::where('status', 'pending')->count(),

            'hasilDiproses' => OrderDetail::where('status', 'proses')->count(),

            'hasilHariIni' => HasilPemeriksaan::whereDate(
                'waktu_pemeriksaan',
                Carbon::today()
            )->where('analis_id', auth()->id())->count(),
        ]);
    }

    /**
     * =========================
     * DASHBOARD DOKTER
     * =========================
     */
    private function dashboardDokter()
    {
        return view('dashboard.dokter', [
            'menungguValidasi' => HasilPemeriksaan::whereNull('dokter_validasi_id')->count(),

            'divalidasiHariIni' => HasilPemeriksaan::whereDate(
                'updated_at',
                Carbon::today()
            )->whereNotNull('dokter_validasi_id')->count(),
        ]);
    }
}
