@extends('layouts.app')

@section('content')
<div class="p-6 space-y-6">

    {{-- HEADER --}}
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold">Daftar Pasien</h1>
        <button onclick="openModal()"
            class="px-4 py-2 bg-blue-600 text-white rounded-md">
            + Add Patient
        </button>
    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded-2xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Rekam Medis</th>
                    <th class="px-6 py-3 text-left">Nama</th>
                    <th class="px-6 py-3 text-left">Jenis Kelamin</th>
                    <th class="px-6 py-3 text-left">Tgl. Lahir</th>
                    <th class="px-6 py-3 text-center">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y">

                @forelse($pasien as $p)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium text-gray-700">
                        {{ $p->no_rm }}
                    </td>

                    <td class="px-6 py-4 text-gray-700">
                        {{ $p->nama }}
                    </td>

                    <td class="px-6 py-4 text-gray-700">
                        {{ $p->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </td>

                    <td class="px-6 py-4 text-gray-700">
                        {{ \Carbon\Carbon::parse($p->tanggal_lahir)->translatedFormat('d F Y') }}
                    </td>

                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('pasien.show', $p->id) }}"
                        class="inline-flex items-center justify-center
                                text-indigo-600 hover:text-indigo-800
                                transition duration-200">
                            <i class="fi fi-rr-eye text-lg"></i>
                        </a>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-6 text-center text-gray-400">
                        Belum ada data pasien
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div>
        {{ $pasien->links() }}
    </div>

</div>

{{-- ================= MODAL ================= --}}
<div id="modal"
     class="fixed inset-0 hidden z-50
            flex items-center justify-center p-6
            opacity-0 transition-opacity duration-300">


    <div class="absolute inset-0 bg-white/40 backdrop-blur-sm"></div>

    <div class="relative bg-white rounded-3xl shadow-2xl p-8 w-full max-w-4xl">

        <h2 class="text-xl font-semibold mb-6">
            Registrasi Pasien
        </h2>

        <form method="POST" action="{{ route('pasien.store') }}">
            @csrf

            <div class="grid grid-cols-2 gap-6">
                <input type="text" name="nik"
                    placeholder="NIK"
                    class="input-style">

                <input type="text" name="nama"
                    placeholder="Nama Lengkap"
                    class="input-style">

                <select name="jenis_kelamin"
                    class="input-style">
                    <option value="">Jenis Kelamin</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>

                <input type="text" name="tempat_lahir"
                    placeholder="Tempat Lahir"
                    class="input-style">

                <input type="date" name="tanggal_lahir"
                    class="input-style">

                <input type="text" name="agama"
                    placeholder="Agama"
                    class="input-style">

                <input type="text" name="pendidikan_terakhir"
                    placeholder="Pendidikan Terakhir"
                    class="input-style">

                <input type="text" name="status_pernikahan"
                    placeholder="Status Pernikahan"
                    class="input-style">

                <input type="text" name="pekerjaan"
                    placeholder="Pekerjaan"
                    class="input-style">

                <input type="text" name="no_hp"
                    placeholder="Nomor WhatsApp"
                    class="input-style col-span-2">

                <textarea name="alamat"
                    placeholder="Alamat Lengkap"
                    class="input-style col-span-2"></textarea>
                
            </div>
            {{-- ================= WILAYAH ================= --}}
            <div class="grid grid-cols-2 gap-6 mt-4">

                {{-- PROVINSI --}}
                <select name="province_id" id="province" class="input-style">
                    <option value="">Pilih Provinsi</option>
                    @foreach($provinces as $province)
                        <option value="{{ $province->id }}">
                            {{ $province->name }}
                        </option>
                    @endforeach
                </select>

                {{-- KOTA --}}
                <select name="regency_id" id="city" class="input-style">
                    <option value="">Pilih Kota / Kabupaten</option>
                </select>

                {{-- KECAMATAN --}}
                <select name="district_id" id="district" class="input-style">
                    <option value="">Pilih Kecamatan</option>
                </select>

                {{-- DESA --}}
                <select name="village_id" id="village" class="input-style">
                    <option value="">Pilih Desa / Kelurahan</option>
                </select>

            </div>

            <div class="flex justify-end gap-4 mt-8">
                <button type="button"
                        onclick="closeModal()"
                        class="px-5 py-2 border rounded-xl">
                    Batal
                </button>

                <button type="submit"
                        class="px-6 py-2 rounded-xl
                               bg-blue-600
                               text-white">
                    Simpan
                </button>
            </div>

        </form>
    </div>
</div>


{{-- ================= SCRIPT ================= --}}
<script>
function openModal() {
    const modal = document.getElementById('modal');
    const card = document.getElementById('modal-card');

    modal.classList.remove('hidden');

    setTimeout(() => {
        modal.classList.remove('opacity-0');
        card.classList.remove('opacity-0', 'scale-95');
        card.classList.add('scale-100');
    }, 10);
}

function closeModal() {
    const modal = document.getElementById('modal');
    const card = document.getElementById('modal-card');

    modal.classList.add('opacity-0');
    card.classList.add('opacity-0', 'scale-95');
    card.classList.remove('scale-100');

    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

// AJAX dropdown
document.getElementById('province').addEventListener('change', function() {
    fetch('/wilayah/cities/' + this.value)
        .then(res => res.json())
        .then(data => {
            let city = document.getElementById('city');
            city.innerHTML = '<option value="">Pilih Kota</option>';
            data.forEach(item => {
                city.innerHTML += `<option value="${item.id}">${item.name}</option>`;
            });
        });
});

document.getElementById('city').addEventListener('change', function() {
    fetch('/wilayah/districts/' + this.value)
        .then(res => res.json())
        .then(data => {
            let district = document.getElementById('district');
            district.innerHTML = '<option value="">Pilih Kecamatan</option>';
            data.forEach(item => {
                district.innerHTML += `<option value="${item.id}">${item.name}</option>`;
            });
        });
});

document.getElementById('district').addEventListener('change', function() {
    fetch('/wilayah/villages/' + this.value)
        .then(res => res.json())
        .then(data => {
            let village = document.getElementById('village');
            village.innerHTML = '<option value="">Pilih Desa</option>';
            data.forEach(item => {
                village.innerHTML += `<option value="${item.id}">${item.name}</option>`;
            });
        });
});
</script>

@endsection
