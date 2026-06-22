<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Kriteria;
use App\Models\HasilTopsis;
use App\Services\TopsisService;

class DashboardController extends Controller
{
    public function __construct(protected TopsisService $topsis) {}

    public function index()
    {
        $totalMahasiswa  = Mahasiswa::count();
        $totalKriteria   = Kriteria::count();
        $totalRekomendasi = HasilTopsis::where('direkomendasikan', true)->count();
        $sudahDihitung   = HasilTopsis::count() > 0;

        $ranking = HasilTopsis::with('mahasiswa')
            ->orderBy('ranking')
            ->get();

        return view('dashboard', compact(
            'totalMahasiswa', 'totalKriteria',
            'totalRekomendasi', 'sudahDihitung', 'ranking'
        ));
    }

    public function hitung()
    {
        $this->topsis->hitung();
        return redirect()->route('dashboard')->with('success', 'Kalkulasi TOPSIS berhasil dijalankan.');
    }
}
