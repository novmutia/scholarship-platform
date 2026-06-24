# 🎓 ScholAR — Sistem Pendukung Keputusan Rekomendasi Beasiswa

> DSS berbasis metode **TOPSIS** (Technique for Order of Preference by Similarity to Ideal Solution)  
> Dibangun dengan **Laravel 11** · **PHP 8.2** · **MySQL/SQLite**

---

## 📋 Tentang Aplikasi

**ScholAR** adalah aplikasi web Sistem Pendukung Keputusan (DSS) yang dirancang untuk membantu pihak akademik dalam menentukan mahasiswa paling layak menerima beasiswa secara objektif dan transparan. Sistem ini mengimplementasikan metode TOPSIS dengan 7 langkah perhitungan yang ditampilkan secara detail dan interaktif.

**Mata Kuliah:** Sistem Pendukung Keputusan  
**Universitas:** Universitas Islam Sultan Agung (UNISSULA)  
**Program Studi:** Teknik Informatika  
**Semester/Tahun:** Genap / 2023–2024

---

## ✨ Fitur Utama

### Manajemen Data

- **Data Mahasiswa** — CRUD lengkap dengan dropdown Fakultas → Prodi bertingkat, deteksi angkatan otomatis dari NIM, live preview kartu mahasiswa
- **Kriteria & Bobot** — Pengelolaan kriteria penilaian (benefit/cost) dengan validasi total bobot = 100%
- **Input Penilaian** — Form nilai per mahasiswa per kriteria, dilengkapi filter status (Semua / Sudah Terisi / Belum Terisi)

### Kalkulasi TOPSIS

Sistem mengimplementasikan **7 langkah TOPSIS** secara penuh:

| Step | Proses                                     |
| ---- | ------------------------------------------ |
| ①    | Membangun Matriks Keputusan (X)            |
| ②    | Normalisasi Matriks (R) — metode Euclidean |
| ③    | Matriks Terbobot (V) = bobot × normalisasi |
| ④    | Solusi Ideal Positif (A⁺) dan Negatif (A⁻) |
| ⑤    | Menghitung Jarak D⁺ dan D⁻                 |
| ⑥    | Nilai Preferensi Vᵢ = D⁻ / (D⁺ + D⁻)       |
| ⑦    | Ranking Final & Rekomendasi                |

### Tampilan & UX

- Dashboard dengan statistik ringkasan dan ranking real-time
- Halaman hasil TOPSIS interaktif dengan navigasi per langkah
- Visualisasi nilai preferensi (Vi) dengan progress bar berwarna
- Avatar inisial otomatis untuk setiap mahasiswa
- Search dan filter real-time tanpa reload halaman
- Desain responsif dengan palet Deep Navy + Gold

---

## 🗂️ Struktur Kriteria Default

| Kode | Kriteria                        | Bobot | Jenis     |
| ---- | ------------------------------- | ----- | --------- |
| C1   | IPK (Indeks Prestasi Kumulatif) | 35%   | Benefit ↑ |
| C2   | Penghasilan Orang Tua per Bulan | 30%   | Cost ↓    |
| C3   | Jumlah Tanggungan Keluarga      | 15%   | Benefit ↑ |
| C4   | Prestasi / Kejuaraan Lomba      | 10%   | Benefit ↑ |
| C5   | Keaktifan Organisasi            | 10%   | Benefit ↑ |

> Total bobot = 100%. Kriteria dan bobot dapat diubah melalui menu **Kriteria & Bobot**.

---

## 🛠️ Teknologi

| Komponen          | Teknologi                               |
| ----------------- | --------------------------------------- |
| Backend Framework | Laravel 11 (PHP 8.2)                    |
| Database          | MySQL / SQLite                          |
| Frontend          | Blade Templates + Custom CSS            |
| Arsitektur        | MVC + Service Layer (`TopsisService`)   |
| Font              | Inter + Playfair Display (Google Fonts) |

---

## 📁 Struktur Direktori

```
scholar/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php     # Dashboard & trigger kalkulasi
│   │   ├── MahasiswaController.php     # CRUD mahasiswa
│   │   ├── KriteriaController.php      # CRUD kriteria & bobot
│   │   ├── PenilaianController.php     # Input nilai per mahasiswa
│   │   └── HasilController.php         # Tampilan hasil TOPSIS
│   ├── Models/
│   │   ├── Mahasiswa.php
│   │   ├── Kriteria.php
│   │   ├── Penilaian.php
│   │   └── HasilTopsis.php
│   └── Services/
│       └── TopsisService.php           # Logika inti TOPSIS (7 langkah)
├── database/
│   ├── migrations/                     # 4 tabel: mahasiswas, kriterias, penilaians, hasil_topsis
│   └── seeders/
│       └── DatabaseSeeder.php          # 8 mahasiswa + 5 kriteria sample
├── public/
│   └── css/
│       └── scholar.css                 # Custom design system
├── resources/views/
│   ├── layouts/app.blade.php           # Layout utama + sidebar
│   ├── dashboard.blade.php
│   ├── mahasiswa/                      # index.blade.php, form.blade.php
│   ├── kriteria/                       # index.blade.php, form.blade.php
│   ├── penilaian/                      # index.blade.php, edit.blade.php
│   └── hasil/                          # index.blade.php (step-by-step TOPSIS)
└── routes/
    └── web.php
```

---

## ⚙️ Instalasi & Menjalankan Aplikasi

### Persyaratan Sistem

- PHP >= 8.2
- Composer
- MySQL atau SQLite
- Browser modern (Chrome, Firefox, Edge)

### Langkah Instalasi

**1. Clone atau extract project**

```bash
# Jika menggunakan Git
git clone <repository-url> scholar
cd scholar

# Atau extract ZIP, lalu masuk ke direktori project
cd scholar
```

**2. Install dependensi PHP**

```bash
composer install
```

**3. Konfigurasi environment**

```bash
cp .env.example .env
php artisan key:generate
```

**4. Konfigurasi database di `.env`**

Pilih salah satu:

```env
# Opsi A — MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=scholar_dss
DB_USERNAME=root
DB_PASSWORD=

# Opsi B — SQLite (lebih mudah untuk development)
DB_CONNECTION=sqlite
# Hapus atau komentari baris DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

Jika menggunakan SQLite:

```bash
touch database/database.sqlite
```

**5. Jalankan migrasi dan seeder**

```bash
php artisan migrate --seed
```

> Perintah ini akan membuat semua tabel dan mengisi data sample 8 mahasiswa + 5 kriteria sesuai dokumentasi.

**6. Jalankan server development**

```bash
php artisan serve
```

**7. Buka browser**

```
http://localhost:8000
```

---

## 🚀 Cara Penggunaan

### Alur Kerja Normal

```
1. Dashboard          → Lihat ringkasan & tombol "Hitung TOPSIS"
2. Kriteria & Bobot   → Pastikan total bobot = 100%
3. Data Mahasiswa     → Tambah/kelola calon penerima beasiswa
4. Input Penilaian    → Isi nilai setiap mahasiswa per kriteria
                        (gunakan filter "Belum Terisi" untuk cek kelengkapan)
5. Hasil & Ranking    → Lihat hasil TOPSIS step-by-step & rekomendasi final
```

### Menu Navigasi

| Menu                 | Fungsi                                                          |
| -------------------- | --------------------------------------------------------------- |
| **Dashboard**        | Statistik ringkasan + ranking cepat + tombol hitung TOPSIS      |
| **Data Mahasiswa**   | CRUD mahasiswa dengan search, filter prodi, filter status nilai |
| **Kriteria & Bobot** | Kelola kriteria penilaian, jenis (benefit/cost), dan bobot      |
| **Input Penilaian**  | Isi nilai per mahasiswa, filter sudah/belum terisi              |
| **Hasil & Ranking**  | Tampilan 7 langkah TOPSIS interaktif + rekomendasi final        |

---

## 🗄️ Skema Database

```
mahasiswas
├── id, nim, nama, jenis_kelamin
├── fakultas, prodi, semester
├── email, no_hp
└── timestamps

kriterias
├── id, kode, nama
├── bobot (decimal), jenis (benefit|cost)
├── satuan, keterangan
└── timestamps

penilaians
├── id
├── mahasiswa_id (FK → mahasiswas)
├── kriteria_id  (FK → kriterias)
├── nilai (decimal)
└── timestamps

hasil_topsis
├── id
├── mahasiswa_id (FK → mahasiswas, unique)
├── nilai_preferensi, ranking
├── direkomendasikan (boolean)
├── d_plus, d_minus
└── timestamps
```

---

## 🔢 Rumus TOPSIS

```
Normalisasi:      r_ij = x_ij / √(Σ x_kj²)
Matriks Terbobot: v_ij = w_j × r_ij
Solusi Ideal+:    A⁺_j = max(v_ij) jika benefit, min(v_ij) jika cost
Solusi Ideal-:    A⁻_j = min(v_ij) jika benefit, max(v_ij) jika cost
Jarak ke A⁺:      D⁺_i = √Σ(v_ij - A⁺_j)²
Jarak ke A⁻:      D⁻_i = √Σ(v_ij - A⁻_j)²
Nilai Preferensi: V_i  = D⁻_i / (D⁺_i + D⁻_i)   → range [0, 1]
```

> Mahasiswa dengan **V_i tertinggi** adalah yang paling direkomendasikan.

---

## 👥 Data Sample (Seeder)

| NIM     | Nama            | Prodi            | C1 IPK | C2 Penghasilan | C3 Tanggungan | C4 Prestasi | C5 Organisasi |
| ------- | --------------- | ---------------- | ------ | -------------- | ------------- | ----------- | ------------- |
| 2100001 | Ahmad Fauzi     | T. Informatika   | 3.80   | 2.5 jt         | 4             | 3           | 4             |
| 2100002 | Budi Santoso    | Sistem Informasi | 3.20   | 1.8 jt         | 5             | 1           | 3             |
| 2100003 | Citra Lestari   | T. Informatika   | 3.65   | 3.0 jt         | 2             | 5           | 5             |
| 2100004 | Dewi Rahayu     | Manajemen        | 2.90   | 1.2 jt         | 6             | 0           | 2             |
| 2100005 | Eko Prabowo     | Akuntansi        | 3.50   | 2.0 jt         | 3             | 2           | 4             |
| 2100006 | Fitri Handayani | Sistem Informasi | 3.75   | 4.0 jt         | 1             | 4           | 5             |
| 2100007 | Galih Pratama   | T. Sipil         | 3.10   | 1.5 jt         | 5             | 1           | 3             |
| 2100008 | Hana Permata    | T. Informatika   | 3.45   | 2.2 jt         | 4             | 2           | 3             |

**Hasil ranking seeder (berdasarkan dokumen):**

1. 🥇 Ahmad Fauzi — Vi = 0.7257
2. 🥈 Citra Lestari — Vi = 0.5544
3. 🥉 Fitri Handayani — Vi = 0.4242

---

## 📝 Catatan Pengembangan

- **TopsisService** dapat di-inject ke controller lain jika diperlukan — sudah menggunakan Laravel dependency injection
- Nilai `direkomendasikan` otomatis di-set untuk **3 ranking teratas** — dapat diubah di `TopsisService.php` baris `$ranking <= 3`
- Hasil TOPSIS di-recalculate setiap kali halaman Hasil & Ranking dibuka, sehingga selalu up-to-date dengan data terbaru

---

## 🔭 Saran Pengembangan Lanjutan

1. Autentikasi pengguna (login admin vs viewer)
2. Validasi otomatis: blokir kalkulasi jika total bobot ≠ 100% atau ada mahasiswa belum dinilai
3. Export hasil ranking ke PDF / Excel
4. Perbandingan metode DSS (TOPSIS vs SAW vs WP)
5. Integrasi dengan sistem informasi akademik kampus (ambil IPK otomatis)
6. Notifikasi email otomatis ke mahasiswa yang direkomendasikan

---

_ScholAR v1.0 · Tugas UAS Sistem Pendukung Keputusan · UNISSULA 2024_
