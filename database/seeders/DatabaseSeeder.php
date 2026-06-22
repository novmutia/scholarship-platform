<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;
use App\Models\Kriteria;
use App\Models\Penilaian;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 5 kriteria dari dokumen
        $kriterias = [
            ['kode' => 'C1', 'nama' => 'IPK (Indeks Prestasi Kumulatif)',  'bobot' => 35, 'jenis' => 'benefit', 'satuan' => 'Skala 0-4',     'keterangan' => 'Semakin tinggi IPK, semakin baik'],
            ['kode' => 'C2', 'nama' => 'Penghasilan Orang Tua per Bulan',  'bobot' => 30, 'jenis' => 'cost',    'satuan' => 'Juta Rupiah',    'keterangan' => 'Semakin rendah penghasilan, semakin diprioritaskan'],
            ['kode' => 'C3', 'nama' => 'Jumlah Tanggungan Keluarga',       'bobot' => 15, 'jenis' => 'benefit', 'satuan' => 'Orang',          'keterangan' => 'Semakin banyak tanggungan, semakin diprioritaskan'],
            ['kode' => 'C4', 'nama' => 'Prestasi / Kejuaraan Lomba',       'bobot' => 10, 'jenis' => 'benefit', 'satuan' => 'Jumlah Piala',   'keterangan' => 'Jumlah kejuaraan yang diraih'],
            ['kode' => 'C5', 'nama' => 'Keaktifan Organisasi',             'bobot' => 10, 'jenis' => 'benefit', 'satuan' => 'Skala 1-5',      'keterangan' => 'Tingkat keaktifan dalam organisasi kampus'],
        ];

        foreach ($kriterias as $k) {
            Kriteria::create($k);
        }

        // 8 mahasiswa dari dokumen
        $mahasiswas = [
            ['nim' => '2100001', 'nama' => 'Ahmad Fauzi',    'prodi' => 'Teknik Informatika', 'semester' => 5, 'email' => 'ahmad.fauzi@student.ac.id'],
            ['nim' => '2100002', 'nama' => 'Budi Santoso',   'prodi' => 'Sistem Informasi',   'semester' => 3, 'email' => 'budi.santoso@student.ac.id'],
            ['nim' => '2100003', 'nama' => 'Citra Lestari',  'prodi' => 'Teknik Informatika', 'semester' => 7, 'email' => 'citra.lestari@student.ac.id'],
            ['nim' => '2100004', 'nama' => 'Dewi Rahayu',    'prodi' => 'Manajemen',          'semester' => 5, 'email' => 'dewi.rahayu@student.ac.id'],
            ['nim' => '2100005', 'nama' => 'Eko Prabowo',    'prodi' => 'Akuntansi',          'semester' => 3, 'email' => 'eko.prabowo@student.ac.id'],
            ['nim' => '2100006', 'nama' => 'Fitri Handayani','prodi' => 'Sistem Informasi',   'semester' => 7, 'email' => 'fitri.handayani@student.ac.id'],
            ['nim' => '2100007', 'nama' => 'Galih Pratama',  'prodi' => 'Teknik Sipil',       'semester' => 5, 'email' => 'galih.pratama@student.ac.id'],
            ['nim' => '2100008', 'nama' => 'Hana Permata',   'prodi' => 'Teknik Informatika', 'semester' => 3, 'email' => 'hana.permata@student.ac.id'],
        ];

        // nilai C1=IPK, C2=Penghasilan(juta), C3=Tanggungan, C4=Prestasi, C5=Organisasi
        $nilaiData = [
            '2100001' => [3.80, 2.5, 4, 3, 4],
            '2100002' => [3.20, 1.8, 5, 1, 3],
            '2100003' => [3.65, 3.0, 2, 5, 5],
            '2100004' => [2.90, 1.2, 6, 0, 2],
            '2100005' => [3.50, 2.0, 3, 2, 4],
            '2100006' => [3.75, 4.0, 1, 4, 5],
            '2100007' => [3.10, 1.5, 5, 1, 3],
            '2100008' => [3.45, 2.2, 4, 2, 3],
        ];

        $kriteriaIds = Kriteria::orderBy('id')->pluck('id')->toArray();

        foreach ($mahasiswas as $m) {
            $mhs = Mahasiswa::create($m);
            $nilai = $nilaiData[$m['nim']];
            foreach ($kriteriaIds as $idx => $kritId) {
                Penilaian::create([
                    'mahasiswa_id' => $mhs->id,
                    'kriteria_id'  => $kritId,
                    'nilai'        => $nilai[$idx],
                ]);
            }
        }
    }
}
