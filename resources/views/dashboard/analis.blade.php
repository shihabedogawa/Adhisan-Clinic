@extends('layouts.app')

@section('content')
<div class="p-6 space-y-6">

    {{-- HEADER --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">
                Dashboard Analis
            </h1>
            <p class="text-sm text-gray-500">
                Ringkasan pekerjaan laboratorium hari ini
            </p>
        </div>

        <div class="text-sm text-gray-400">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- KPI CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Pending --}}
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-sm text-gray-500">Hasil Pending</p>
            <p class="mt-2 text-3xl font-semibold text-red-600">
                {{ $hasilPending }}
            </p>
            <p class="text-xs text-gray-400 mt-1">
                Belum diinput analis
            </p>
        </div>

        {{-- Diproses --}}
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-sm text-gray-500">Sedang Diproses</p>
            <p class="mt-2 text-3xl font-semibold text-yellow-600">
                {{ $hasilDiproses }}
            </p>
            <p class="text-xs text-gray-400 mt-1">
                Menunggu validasi dokter
            </p>
        </div>

        {{-- Hari Ini --}}
        <div class="bg-white border border-gray-200 rounded-lg p-5">
            <p class="text-sm text-gray-500">Hasil Hari Ini</p>
            <p class="mt-2 text-3xl font-semibold text-emerald-600">
                {{ $hasilHariIni }}
            </p>
            <p class="text-xs text-gray-400 mt-1">
                Yang kamu kerjakan hari ini
            </p>
        </div>

    </div>

    {{-- ACTION PANEL --}}
    <div class="bg-white border border-gray-200 rounded-lg p-6">
        <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">
            Aksi Cepat
        </h2>

        <div class="flex flex-col md:flex-row gap-4">

            <a href="{{ url('analis/order') }}"
               class="inline-flex items-center justify-center px-5 py-3
                      bg-indigo-600 hover:bg-indigo-700
                      text-white rounded-lg font-medium">
                🔬 Input Hasil Pemeriksaan
            </a>

            <div class="text-sm text-gray-500 flex items-center">
                Masuk ke daftar pemeriksaan yang belum diinput
            </div>
        </div>
    </div>

</div>
@endsection
