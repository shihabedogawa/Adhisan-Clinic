@extends('layouts.app')
@section('content')

<div class="p-6 space-y-6 bg-gray-50 min-h-screen">
    <h1 class="text-2xl font-bold">Dashboard Admin</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <x-dashboard.stat title="Total Pasien" :value="$totalPasien" />
        <x-dashboard.stat title="Kunjungan Hari Ini" :value="$kunjunganHariIni" />
        <x-dashboard.stat title="Pemeriksaan Hari Ini" :value="$pemeriksaanHariIni" />
        <x-dashboard.stat title="Pendapatan Hari Ini" value="Rp {{ number_format($pendapatanHariIni,0,',','.') }}" />
    </div>
</div>

@endsection



