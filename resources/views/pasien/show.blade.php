@extends('layouts.app')

@section('content')
<div class="p-6 space-y-6">

    {{-- HEADER --}}
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Detail Pasien
            </h1>
            <p class="text-sm text-gray-500">
                Informasi lengkap pasien
            </p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('pasien.edit', $pasien->id) }}"
            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Edit
            </a>

            <a href="{{ route('pasien.index') }}"
            class="px-4 py-2 border rounded-lg hover:bg-gray-100">
                Kembali
            </a>
        </div>
    </div>


    {{-- CARD --}}
    <div class="bg-white rounded-2xl shadow p-6 grid grid-cols-2 gap-6 text-sm">

        <div>
            <p class="text-gray-500">Rekam Medis</p>
            <p class="font-semibold text-gray-800">{{ $pasien->no_rm }}</p>
        </div>

        <div>
            <p class="text-gray-500">Nama Lengkap</p>
            <p class="font-semibold text-gray-800">{{ $pasien->nama }}</p>
        </div>

        <div>
            <p class="text-gray-500">NIK</p>
            <p class="font-semibold text-gray-800">{{ $pasien->nik }}</p>
        </div>

        <div>
            <p class="text-gray-500">Jenis Kelamin</p>
            <p class="font-semibold text-gray-800">
                {{ $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Tanggal Lahir</p>
            <p class="font-semibold text-gray-800">
                {{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->translatedFormat('d F Y') }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Nomor WhatsApp</p>
            <p class="font-semibold text-gray-800">
                {{ $pasien->no_hp ?? '-' }}
            </p>
        </div>

        <div class="col-span-2">
            <p class="text-gray-500">Alamat</p>
            <p class="font-semibold text-gray-800">
                {{ $pasien->alamat ?? '-' }}
            </p>
        </div>

    </div>

</div>
@endsection
