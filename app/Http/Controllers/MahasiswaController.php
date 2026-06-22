<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::withCount('penilaians')->latest()->get();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        return view('mahasiswa.form', ['mahasiswa' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim'      => 'required|unique:mahasiswas,nim',
            'nama'     => 'required|string|max:100',
            'prodi'    => 'required|string|max:100',
            'semester' => 'required|integer|min:1|max:14',
            'email'    => 'nullable|email',
        ]);
        Mahasiswa::create($request->only('nim','nama','prodi','semester','email'));
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.form', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'nim'      => 'required|unique:mahasiswas,nim,'.$mahasiswa->id,
            'nama'     => 'required|string|max:100',
            'prodi'    => 'required|string|max:100',
            'semester' => 'required|integer|min:1|max:14',
            'email'    => 'nullable|email',
        ]);
        $mahasiswa->update($request->only('nim','nama','prodi','semester','email'));
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->penilaians()->delete();
        $mahasiswa->hasilTopsis()?->delete();
        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa dihapus.');
    }
}
