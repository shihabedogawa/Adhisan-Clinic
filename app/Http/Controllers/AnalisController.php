<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderDetail;
use App\Models\HasilPemeriksaan;
use App\Models\AuditLog;
use App\Services\InterpretasiService;

class AnalisController extends Controller
{
    public function index()
    {
        $orderDetail = OrderDetail::with([
            'order.kunjungan.pasien',
            'pemeriksaan'
        ])->where('status', 'pending')->get();

        return view('analis.index', compact('orderDetail'));
    }

    public function inputHasil(OrderDetail $detail)
    {
        $detail->load([
            'order.kunjungan.pasien',
            'pemeriksaan.nilaiRujukan',
            'hasil'
        ]);

        return view('analis.input-hasil', compact('detail'));
    }


    public function storeHasil(Request $request, InterpretasiService $service)
    {
        $request->validate([
            'order_detail_id' => 'required|exists:order_detail,id',
            'nilai_hasil' => 'required',
        ]);

        $service->proses(
            $request->order_detail_id,
            $request->nilai_hasil,
            auth()->user()
        );

        return redirect('analis/order')
            ->with('success', 'Hasil berhasil disimpan & diinterpretasi otomatis');
    }

    public function submit($id)
    {
        $hasil = HasilPemeriksaan::findOrFail($id);

        if ($hasil->status_hasil !== 'pending') {
            abort(403, 'Hasil sudah dikirim atau divalidasi');
        }
        $statusLama = $hasil->status_hasil;
        $hasil->update([
            'status_hasil' => 'proses'
        ]);

        if ($statusLama === 'selesai' && auth()->user()->role === 'admin') {
            AuditLog::create([
                'user_id'  => auth()->id(),
                'aktivitas'=> 'Admin merevisi hasil setelah validasi',
                'tabel'    => 'hasil_pemeriksaan'
            ]);
        }


        return back()->with('success', 'Hasil dikirim ke dokter');
    }

}

