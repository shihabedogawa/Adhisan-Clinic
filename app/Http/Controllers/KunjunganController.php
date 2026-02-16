<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function create(Pasien $pasien)
    {
        return view('kunjungan.create', compact('pasien'));
    }

    public function store(Request $request)
    {
        $kunjungan = Kunjungan::create([
            'pasien_id' => $request->pasien_id,
            'tanggal_kunjungan' => now(),
            'sumber_order' => $request->sumber_order,
            'dokter_pengirim_id' => $request->dokter_pengirim_id,
            'status_kunjungan' => 'terdaftar'
        ]);

        return redirect("order/{$kunjungan->id}/create");
    }
}

