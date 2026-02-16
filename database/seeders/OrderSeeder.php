<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kunjungan;
use App\Models\OrderPemeriksaan;
use App\Models\OrderDetail;
use App\Models\Pemeriksaan;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $kunjungan = Kunjungan::first();

        if (! $kunjungan) {
            return;
        }

        $order = OrderPemeriksaan::firstOrCreate(
            [
                'kunjungan_id' => $kunjungan->id,
            ],
            [
                'tipe_order' => 'satuan',
            ]
        );

        $pemeriksaan = Pemeriksaan::take(2)->get();

        foreach ($pemeriksaan as $item) {
            OrderDetail::firstOrCreate(
                [
                    'order_id' => $order->id,
                    'pemeriksaan_id' => $item->id,
                ],
                [
                    'status' => 'pending',
                ]
            );
        }
    }
}