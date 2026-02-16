<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create(Kunjungan $kunjungan)
    {
        return view('order.create', [
            'kunjungan' => $kunjungan,
            'pemeriksaan' => Pemeriksaan::all(),
            'paket' => PaketPemeriksaan::all()
        ]);
    }

    public function store(Request $request)
    {
        $order = OrderPemeriksaan::create([
            'kunjungan_id' => $request->kunjungan_id,
            'tipe_order' => $request->tipe_order,
            'paket_id' => $request->paket_id
        ]);

        foreach ($request->pemeriksaan_id as $id) {
            OrderDetail::create([
                'order_id' => $order->id,
                'pemeriksaan_id' => $id,
                'status' => 'pending'
            ]);
        }

        return redirect("pembayaran/{$request->kunjungan_id}");
    }
}

