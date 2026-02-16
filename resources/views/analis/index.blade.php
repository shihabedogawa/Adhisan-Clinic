@extends('layouts.main')

@section('content')
    <div class="p-6">
        <h1 class="text-xl font-bold mb-4">Pemeriksaan Pending</h1>

        <table class="w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2">Pasien</th>
                    <th>Pemeriksaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orderDetail as $item)
                    <tr class="border-t">
                        <td class="p-2">
                            {{ $item->order->kunjungan->pasien->nama }}
                        </td>
                        <td>
                            {{ $item->pemeriksaan->nama_pemeriksaan }}
                        </td>
                        <td>
                            <a href="{{ url('analis/order/' . $item->id) }}" class="bg-blue-600 text-white px-3 py-1 rounded">
                                Input Hasil
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
