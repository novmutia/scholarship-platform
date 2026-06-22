<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\HasilTopsis;
use App\Services\TopsisService;

class HasilController extends Controller
{
    public function __construct(protected TopsisService $topsis) {}

    public function index()
    {
        $data      = $this->topsis->hitung();
        $kriterias = Kriteria::all();
        $hasil     = HasilTopsis::with('mahasiswa')->orderBy('ranking')->get();

        return view('hasil.index', compact('data', 'kriterias', 'hasil'));
    }
}
