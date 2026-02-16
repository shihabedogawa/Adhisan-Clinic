@extends('layouts.app')

@section('content')
<div class="p-6 space-y-6">

    <h1 class="text-2xl font-bold text-gray-800">
        Edit Pasien
    </h1>

    <form action="{{ route('pasien.update', $pasien->id) }}"
          method="POST"
          class="bg-white p-6 rounded-2xl shadow grid grid-cols-2 gap-6">

        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm text-gray-600 mb-1">Nama Lengkap</label>
            <input type="text" name="nama"
                   value="{{ $pasien->nama }}"
                   class="w-full border rounded-lg p-2">
        </div>

        <div>
            <label class="block text-sm text-gray-600 mb-1">NIK</label>
            <input type="text" name="nik"
                   value="{{ $pasien->nik }}"
                   class="w-full border rounded-lg p-2">
        </div>

        <div>
            <label class="block text-sm text-gray-600 mb-1">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir"
                   value="{{ $pasien->tanggal_lahir }}"
                   class="w-full border rounded-lg p-2">
        </div>

        <div>
            <label class="block text-sm text-gray-600 mb-1">Jenis Kelamin</label>
            <select name="jenis_kelamin"
                    class="w-full border rounded-lg p-2">
                <option value="L" {{ $pasien->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ $pasien->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <div>
            <label class="block text-sm text-gray-600 mb-1">Nomor WhatsApp</label>
            <input type="text" name="no_hp"
                   value="{{ $pasien->no_hp }}"
                   class="w-full border rounded-lg p-2">
        </div>

        <div class="col-span-2">
            <label class="block text-sm text-gray-600 mb-1">Alamat</label>
            <textarea name="alamat"
                      class="w-full border rounded-lg p-2"
                      rows="3">{{ $pasien->alamat }}</textarea>
        </div>

        <div class="col-span-2 grid grid-cols-2 gap-4">

        {{-- PROVINSI --}}
        <div>
            <label class="block text-sm text-gray-600 mb-1">Provinsi</label>
            <select id="province" class="w-full border rounded-lg p-2">
                <option value="">-- Pilih Provinsi --</option>
                @foreach($provinces as $province)
                    <option value="{{ $province->id }}">
                        {{ $province->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- KOTA --}}
        <div>
            <label class="block text-sm text-gray-600 mb-1">Kota / Kabupaten</label>
            <select id="regency" class="w-full border rounded-lg p-2">
                <option value="">-- Pilih Kota --</option>
            </select>
        </div>

        {{-- KECAMATAN --}}
        <div>
            <label class="block text-sm text-gray-600 mb-1">Kecamatan</label>
            <select id="district" class="w-full border rounded-lg p-2">
                <option value="">-- Pilih Kecamatan --</option>
            </select>
        </div>

        {{-- DESA --}}
        <div>
            <label class="block text-sm text-gray-600 mb-1">Desa / Kelurahan</label>
            <select id="village" class="w-full border rounded-lg p-2">
                <option value="">-- Pilih Desa --</option>
            </select>
        </div>

    </div>


</div>



        <div class="col-span-2 flex justify-end gap-3">
            <a href="{{ route('pasien.show', $pasien->id) }}"
               class="px-4 py-2 border rounded-lg hover:bg-gray-100">
                Batal
            </a>

            <button type="submit"
                    class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Simpan
            </button>
        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const province = document.getElementById('province');
    const regency  = document.getElementById('regency');
    const district = document.getElementById('district');
    const village  = document.getElementById('village');

    province.addEventListener('change', function() {
        fetch('/wilayah/cities/' + this.value)
            .then(res => res.json())
            .then(data => {
                regency.innerHTML = '<option value="">-- Pilih Kota --</option>';
                district.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                village.innerHTML = '<option value="">-- Pilih Desa --</option>';

                data.forEach(item => {
                    regency.innerHTML += `<option value="${item.id}">${item.name}</option>`;
                });
            });
    });

    regency.addEventListener('change', function() {
        fetch('/wilayah/districts/' + this.value)
            .then(res => res.json())
            .then(data => {
                district.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                village.innerHTML = '<option value="">-- Pilih Desa --</option>';

                data.forEach(item => {
                    district.innerHTML += `<option value="${item.id}">${item.name}</option>`;
                });
            });
    });

    district.addEventListener('change', function() {
        fetch('/wilayah/villages/' + this.value)
            .then(res => res.json())
            .then(data => {
                village.innerHTML = '<option value="">-- Pilih Desa --</option>';

                data.forEach(item => {
                    village.innerHTML += `<option value="${item.id}">${item.name}</option>`;
                });
            });
    });

});
</script>


@endsection
