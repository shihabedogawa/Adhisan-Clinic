@extends('layouts.app')
@section('content')

<div class="p-6 space-y-3 bg-gray-50 min-h-screen">

    {{-- PAGE HEADER --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900 tracking-tight">
                Dashboard Klinik Laboratorium
            </h1>
            <p class="text-sm text-gray-500">
                Ringkasan operasional hari ini
            </p>
        </div>
        <div class="text-sm text-gray-500">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- KPI STAT CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

        {{-- Card --}}
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-sm text-gray-500">Total Pasien</p>
            <p class="mt-2 text-3xl font-semibold text-gray-900">
                {{ $totalPasien }}
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-sm text-gray-500">Kunjungan Hari Ini</p>
            <p class="mt-2 text-3xl font-semibold text-emerald-600">
                {{ $kunjunganHariIni }}
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-sm text-gray-500">Pemeriksaan Hari Ini</p>
            <p class="mt-2 text-3xl font-semibold text-indigo-600">
                {{ $pemeriksaanHariIni }}
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-sm text-gray-500">Pendapatan Hari Ini</p>
            <p class="mt-2 text-2xl font-semibold text-gray-900">
                Rp {{ number_format($pendapatanHariIni,0,',','.') }}
            </p>
        </div>

    </div>

    {{-- ATTENTION / ALERT SECTION --}}
    <div class="bg-white border border-gray-200 rounded-lg divide-y">

        <div class="p-4">
            <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">
                Perlu Perhatian
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x">

            {{-- Pending Analis --}}
            <div class="p-5">
                <p class="text-sm text-gray-500">Hasil Pending Analis</p>
                <p class="mt-2 text-2xl font-semibold text-yellow-600">
                    {{ $hasilPendingAnalis }}
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    Belum diproses analis
                </p>
            </div>

            {{-- Pending Dokter --}}
            <div class="p-5">
                <p class="text-sm text-gray-500">Menunggu Validasi Dokter</p>
                <p class="mt-2 text-2xl font-semibold text-orange-600">
                    {{ $hasilPendingDokter }}
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    Menunggu approval
                </p>
            </div>

            {{-- Stok Kritis --}}
            <div class="p-5">
                <p class="text-sm text-gray-500">Stok Reagen Kritis</p>
                <p class="mt-2 text-2xl font-semibold text-red-600">
                    {{ $stokKritis }}
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    Perlu pengadaan
                </p>
            </div>

        </div>

    </div>

    
</div>
@endsection
