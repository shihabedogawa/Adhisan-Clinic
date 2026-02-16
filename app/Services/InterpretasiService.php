<?php

namespace App\Services;

use App\Models\OrderDetail;
use App\Models\HasilPemeriksaan;
use App\Models\AuditLog;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InterpretasiService
{
    /**
     * Proses input hasil + interpretasi otomatis
     */
    public function proses(int $orderDetailId, string $nilaiHasil, $user): HasilPemeriksaan
    {
        return DB::transaction(function () use ($orderDetailId, $nilaiHasil, $user) {

            $detail = OrderDetail::with([
                'order.kunjungan.pasien',
                'pemeriksaan.nilaiRujukan'
            ])->findOrFail($orderDetailId);

            $pasien = $detail->order->kunjungan->pasien;
            $pemeriksaan = $detail->pemeriksaan;

            // Hitung usia pasien (tahun)
            $usia = Carbon::parse($pasien->tanggal_lahir)->age;
            $jenisKelamin = $pasien->jenis_kelamin;

            // Tentukan interpretasi
            $interpretasi = $this->hitungInterpretasi(
                $pemeriksaan,
                $usia,
                $jenisKelamin,
                $nilaiHasil
            );

            // Simpan hasil pemeriksaan
            $hasil = HasilPemeriksaan::create([
                'order_detail_id'   => $detail->id,
                'nilai_hasil'       => $nilaiHasil,
                'interpretasi'      => $interpretasi,
                'analis_id'         => $user->id,
                'waktu_pemeriksaan' => now(),
                'status_hasil'      => 'pending',
            ]);

            AuditLog::create([
                'user_id'  => $user->id,
                'aktivitas'=> 'Input hasil pemeriksaan',
                'tabel'    => 'hasil_pemeriksaan'
            ]);

            // Update status order detail
            $detail->update([
                'status' => 'proses'
            ]);

            if ($detail->hasil) {
                throw new \Exception('Hasil sudah pernah dibuat');
            }

            return $hasil;
        });
    }

    /**
     * Hitung interpretasi berdasarkan nilai rujukan
     */
    protected function hitungInterpretasi($pemeriksaan, int $usia, string $jenisKelamin, string $nilaiHasil): string
    {
        // Jika jenis hasil bukan numerik → rule sederhana
        if ($pemeriksaan->jenis_hasil !== 'numerik') {
            return $this->interpretasiNonNumerik($nilaiHasil);
        }

        // Ambil nilai rujukan sesuai usia & jenis kelamin
        $rujukan = $pemeriksaan->nilaiRujukan
            ->where('usia_min', '<=', $usia)
            ->where('usia_max', '>=', $usia)
            ->whereIn('jenis_kelamin', [$jenisKelamin, 'ALL'])
            ->first();

        // Jika tidak ada rujukan → dianggap abnormal (safe default)
        if (! $rujukan) {
            return 'abnormal';
        }

        $nilai = floatval($nilaiHasil);

        if ($nilai < $rujukan->nilai_min || $nilai > $rujukan->nilai_max) {
            return 'abnormal';
        }

        return 'normal';
    }

    /**
     * Interpretasi untuk hasil non-numerik
     */
    protected function interpretasiNonNumerik(string $nilaiHasil): string
    {
        $nilai = strtolower(trim($nilaiHasil));

        return in_array($nilai, ['negatif', 'non reaktif', 'normal'])
            ? 'normal'
            : 'abnormal';
    }
}
