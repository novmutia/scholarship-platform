<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        $kriterias  = Kriteria::all();
        return view('penilaian.index', compact('mahasiswas', 'kriterias'));
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $kriterias = Kriteria::all();
        $penilaians = Penilaian::where('mahasiswa_id', $mahasiswa->id)
            ->pluck('nilai', 'kriteria_id');

        return view('penilaian.edit', compact('mahasiswa', 'kriterias', 'penilaians'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $kriterias = Kriteria::all();

        foreach ($kriterias as $krit) {
            Penilaian::updateOrCreate(
                ['mahasiswa_id' => $mahasiswa->id, 'kriteria_id' => $krit->id],
                ['nilai' => $request->input("nilai.{$krit->id}", 0)]
            );
        }

        return redirect()->route('penilaian.index')
            ->with('success', "Nilai {$mahasiswa->nama} berhasil disimpan.");
    }
}
