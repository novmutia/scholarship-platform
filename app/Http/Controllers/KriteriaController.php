<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriterias   = Kriteria::all();
        $totalBobot  = $kriterias->sum('bobot');
        return view('kriteria.index', compact('kriterias', 'totalBobot'));
    }

    public function create()
    {
        return view('kriteria.form', ['kriteria' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode'       => 'required|unique:kriterias,kode',
            'nama'       => 'required|string|max:100',
            'bobot'      => 'required|numeric|min:0|max:100',
            'jenis'      => 'required|in:benefit,cost',
            'satuan'     => 'nullable|string|max:50',
            'keterangan' => 'nullable|string',
        ]);
        Kriteria::create($request->only('kode','nama','bobot','jenis','satuan','keterangan'));
        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Kriteria $kriteria)
    {
        return view('kriteria.form', compact('kriteria'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $request->validate([
            'kode'       => 'required|unique:kriterias,kode,'.$kriteria->id,
            'nama'       => 'required|string|max:100',
            'bobot'      => 'required|numeric|min:0|max:100',
            'jenis'      => 'required|in:benefit,cost',
            'satuan'     => 'nullable|string|max:50',
            'keterangan' => 'nullable|string',
        ]);
        $kriteria->update($request->only('kode','nama','bobot','jenis','satuan','keterangan'));
        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(Kriteria $kriteria)
    {
        $kriteria->penilaians()->delete();
        $kriteria->delete();
        return redirect()->route('kriteria.index')->with('success', 'Kriteria dihapus.');
    }
}
