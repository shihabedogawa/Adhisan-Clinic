@extends('layouts.main')

@section('content')
<div class="max-w-2xl mx-auto p-6 space-y-6">

    {{-- HEADER --}}
    <div>
        <h1 class="text-xl font-semibold text-gray-900">
            Input Hasil Pemeriksaan
        </h1>
        <p class="text-sm text-gray-500">
            Masukkan hasil sesuai pemeriksaan
        </p>
    </div>

    {{-- INFO PASIEN & PEMERIKSAAN --}}
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-sm">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-gray-500">Nama Pasien</p>
                <p class="font-medium text-gray-900">
                    {{ $detail->order->kunjungan->pasien->nama }}
                </p>
            </div>
            <div>
                <p class="text-gray-500">Pemeriksaan</p>
                <p class="font-medium text-gray-900">
                    {{ $detail->pemeriksaan->nama_pemeriksaan }}
                </p>
            </div>
            <div>
                <p class="text-gray-500">Jenis Kelamin</p>
                <p class="font-medium">
                    {{ $detail->order->kunjungan->pasien->jenis_kelamin }}
                </p>
            </div>
            <div>
                <p class="text-gray-500">Tanggal Lahir</p>
                <p class="font-medium">
                    {{ $detail->order->kunjungan->pasien->tanggal_lahir }}
                </p>
            </div>
        </div>
    </div>

    {{-- NILAI RUJUKAN --}}
    @if($detail->pemeriksaan->jenis_hasil === 'numerik' && $detail->pemeriksaan->nilaiRujukan->count())
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm">
            <p class="font-semibold text-blue-800 mb-1">Nilai Rujukan</p>

            @foreach($detail->pemeriksaan->nilaiRujukan as $rujukan)
                <p class="text-blue-700">
                    Usia {{ $rujukan->usia_min }}–{{ $rujukan->usia_max }} th,
                    {{ $rujukan->jenis_kelamin }} :
                    <strong>
                        {{ $rujukan->nilai_min }} – {{ $rujukan->nilai_max }}
                        {{ $detail->pemeriksaan->satuan }}
                    </strong>
                </p>
            @endforeach
        </div>
    @endif


    {{-- ================== JIKA BELUM ADA HASIL ================== --}}
    @if(!$detail->hasil)

        <form method="POST" action="{{ url('analis/hasil') }}" class="space-y-4">
            @csrf

            <input type="hidden" name="order_detail_id" value="{{ $detail->id }}">

            {{-- INPUT NILAI HASIL --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nilai Hasil
                </label>

                @if($detail->pemeriksaan->jenis_hasil === 'numerik')
                    <input
                        type="number"
                        step="any"
                        name="nilai_hasil"
                        required
                        class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Masukkan nilai numerik">
                @elseif($detail->pemeriksaan->jenis_hasil === 'pilihan')
                    <select
                        name="nilai_hasil"
                        required
                        class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">-- Pilih Hasil --</option>
                        <option value="negatif">Negatif</option>
                        <option value="positif">Positif</option>
                        <option value="non reaktif">Non Reaktif</option>
                        <option value="reaktif">Reaktif</option>
                    </select>
                @else
                    <textarea
                        name="nilai_hasil"
                        rows="3"
                        required
                        class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Masukkan keterangan hasil"></textarea>
                @endif
            </div>

            {{-- ACTION --}}
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ url('analis/order') }}"
                   class="px-4 py-2 rounded-md border text-gray-700 hover:bg-gray-100">
                    Batal
                </a>
                <button
                    type="submit"
                    class="px-5 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700">
                    Simpan Hasil
                </button>
            </div>
        </form>

    {{-- ================== JIKA HASIL SUDAH ADA ================== --}}
    @else

        <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-sm space-y-2">
            <p class="font-semibold text-green-800">Hasil Sudah Diinput</p>
            <p>Nilai: <strong>{{ $detail->hasil->nilai_hasil }}</strong></p>
            <p>Interpretasi: <strong>{{ ucfirst($detail->hasil->interpretasi) }}</strong></p>
            <p>Status:
                <strong class="capitalize">
                    {{ $detail->hasil->status_hasil }}
                </strong>
            </p>
        </div>

        {{-- SUBMIT KE DOKTER --}}
        @if($detail->hasil->status_hasil === 'pending')
            <form method="POST"
                  action="{{ url('analis/hasil/'.$detail->hasil->id.'/submit') }}"
                  class="mt-4">
                @csrf
                <button type="submit"
                    class="px-5 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700">
                    Kirim ke Dokter
                </button>
            </form>
        @endif

    @endif

</div>
@endsection
