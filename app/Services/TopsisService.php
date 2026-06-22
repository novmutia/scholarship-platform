<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Mahasiswa;
use App\Models\HasilTopsis;

class TopsisService
{
    public function hitung(): array
    {
        $mahasiswas = Mahasiswa::all();
        $kriterias  = Kriteria::all();

        if ($mahasiswas->isEmpty() || $kriterias->isEmpty()) {
            return [];
        }

        // Step 1: Build decision matrix X[i][j]
        $matrix = [];
        foreach ($mahasiswas as $mhs) {
            foreach ($kriterias as $krit) {
                $nilai = Penilaian::where('mahasiswa_id', $mhs->id)
                    ->where('kriteria_id', $krit->id)
                    ->value('nilai') ?? 0;
                $matrix[$mhs->id][$krit->id] = (float) $nilai;
            }
        }

        // Step 2: Normalize matrix R[i][j] = x[i][j] / sqrt(sum(x[k][j]^2))
        $divisors = [];
        foreach ($kriterias as $krit) {
            $sumSq = 0;
            foreach ($mahasiswas as $mhs) {
                $sumSq += pow($matrix[$mhs->id][$krit->id], 2);
            }
            $divisors[$krit->id] = sqrt($sumSq);
        }

        $R = [];
        foreach ($mahasiswas as $mhs) {
            foreach ($kriterias as $krit) {
                $div = $divisors[$krit->id];
                $R[$mhs->id][$krit->id] = $div > 0
                    ? $matrix[$mhs->id][$krit->id] / $div
                    : 0;
            }
        }

        // Step 3: Weighted normalized matrix V[i][j] = w[j] * r[i][j]
        $V = [];
        foreach ($mahasiswas as $mhs) {
            foreach ($kriterias as $krit) {
                $w = $krit->bobot / 100;
                $V[$mhs->id][$krit->id] = $w * $R[$mhs->id][$krit->id];
            }
        }

        // Step 4: Ideal positive (A+) and negative (A-)
        $Aplus  = [];
        $Aminus = [];
        foreach ($kriterias as $krit) {
            $col = array_column(
                array_map(fn($mhs) => [$V[$mhs->id][$krit->id]], $mahasiswas->all()),
                0
            );
            if ($krit->jenis === 'benefit') {
                $Aplus[$krit->id]  = max($col);
                $Aminus[$krit->id] = min($col);
            } else {
                $Aplus[$krit->id]  = min($col);
                $Aminus[$krit->id] = max($col);
            }
        }

        // Step 5: Distance D+ and D-
        $Dplus  = [];
        $Dminus = [];
        foreach ($mahasiswas as $mhs) {
            $sumPlus = 0;
            $sumMinus = 0;
            foreach ($kriterias as $krit) {
                $sumPlus  += pow($V[$mhs->id][$krit->id] - $Aplus[$krit->id], 2);
                $sumMinus += pow($V[$mhs->id][$krit->id] - $Aminus[$krit->id], 2);
            }
            $Dplus[$mhs->id]  = sqrt($sumPlus);
            $Dminus[$mhs->id] = sqrt($sumMinus);
        }

        // Step 6: Preference value Vi
        $Vi = [];
        foreach ($mahasiswas as $mhs) {
            $denom = $Dplus[$mhs->id] + $Dminus[$mhs->id];
            $Vi[$mhs->id] = $denom > 0 ? $Dminus[$mhs->id] / $denom : 0;
        }

        // Step 7: Ranking
        arsort($Vi);
        $ranking = 1;
        $results = [];
        foreach ($Vi as $mhsId => $vi) {
            HasilTopsis::updateOrCreate(
                ['mahasiswa_id' => $mhsId],
                [
                    'nilai_preferensi'  => round($vi, 4),
                    'ranking'           => $ranking,
                    'direkomendasikan'  => $ranking <= 3,
                    'd_plus'            => round($Dplus[$mhsId], 4),
                    'd_minus'           => round($Dminus[$mhsId], 4),
                ]
            );
            $results[] = [
                'ranking'          => $ranking,
                'mahasiswa'        => Mahasiswa::find($mhsId),
                'vi'               => round($vi, 4),
                'd_plus'           => round($Dplus[$mhsId], 4),
                'd_minus'          => round($Dminus[$mhsId], 4),
                'direkomendasikan' => $ranking <= 3,
            ];
            $ranking++;
        }

        return [
            'results' => $results,
            'matrix'  => $matrix,
            'R'       => $R,
            'V'       => $V,
            'Aplus'   => $Aplus,
            'Aminus'  => $Aminus,
            'Dplus'   => $Dplus,
            'Dminus'  => $Dminus,
            'Vi'      => $Vi,
            'kriterias' => $kriterias,
            'mahasiswas' => $mahasiswas,
        ];
    }
}
