<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;
use App\Models\Province;

class PasienController extends Controller
{
    public function index()
    {
        return view('pasien.index', [
            'pasien' => Pasien::latest()->paginate(10),
            'provinces' => Province::orderBy('name')->get()
        ]);
    }

    public function store(Request $request)
    {
        Pasien::create([
            'no_rm' => Pasien::generateNoRM(),
            'nik' => $request->nik,
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin
        ]);

        return redirect()->route('pasien.index');
    }

    public function show($id)
    {
        $pasien = Pasien::findOrFail($id);
        return view('pasien.show', compact('pasien'));
    }


    public function edit($id)
    {
        $pasien = Pasien::findOrFail($id);
        $provinces = Province::all();

        return view('pasien.edit', compact('pasien', 'provinces'));
    }


    public function update(Request $request, $id)
    {
        $pasien = Pasien::findOrFail($id);

        $pasien->update([
            'nama'           => $request->nama,
            'nik'            => $request->nik,
            'tanggal_lahir'  => $request->tanggal_lahir,
            'jenis_kelamin'  => $request->jenis_kelamin,
            'alamat'         => $request->alamat,
            'no_hp'          => $request->no_hp,

            // wilayah
            'province_id' => $request->province_id,
            'regency_id'  => $request->regency_id,
            'district_id' => $request->district_id,
            'village_id'  => $request->village_id,
        ]);


        return redirect()->route('pasien.show', $pasien->id)
            ->with('success', 'Data pasien berhasil diperbarui');
    }
}

