@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'ScholAR / Dashboard')

@section('content')

{{-- HERO --}}
<div class="hero-banner">
    <div class="hero-title">Selamat datang di <span>ScholAR</span></div>
    <div class="hero-sub">Sistem Pendukung Keputusan Rekomendasi Beasiswa · Metode TOPSIS</div>
    <form method="POST" action="{{ route('hitung') }}" style="display:inline">
        @csrf
        <button type="submit" class="btn btn-gold">
            ⚡ Hitung TOPSIS Sekarang
        </button>
    </form>
</div>

{{-- STATS --}}
<div class="stats-grid">
    <div class="stat-card gold">
        <div class="stat-icon gold">👥</div>
        <div class="stat-value">{{ $totalMahasiswa }}</div>
        <div class="stat-label">Total Mahasiswa</div>
    </div>
    <div class="stat-card navy">
        <div class="stat-icon navy">📊</div>
        <div class="stat-value">{{ $totalKriteria }}</div>
        <div class="stat-label">Kriteria Aktif</div>
    </div>
    <div class="stat-card emerald">
        <div class="stat-icon emerald">🏆</div>
        <div class="stat-value">{{ $totalRekomendasi }}</div>
        <div class="stat-label">Direkomendasikan</div>
    </div>
    <div class="stat-card coral">
        <div class="stat-icon coral">📐</div>
        <div class="stat-value">7</div>
        <div class="stat-label">Langkah TOPSIS</div>
    </div>
</div>

{{-- RANKING TABLE --}}
<div class="card">
    <div class="card-header">
        <div class="card-title">
            🏅 Ranking Penerima Beasiswa
        </div>
        @if($sudahDihitung)
            <a href="{{ route('hasil.index') }}" class="btn btn-ghost btn-sm">Lihat Detail →</a>
        @endif
    </div>

    @if($ranking->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">📋</div>
            <div class="empty-state-title">Belum ada hasil kalkulasi</div>
            <div class="empty-state-text">Klik tombol "Hitung TOPSIS" di atas untuk memulai analisis.</div>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Nama Mahasiswa</th>
                        <th>NIM</th>
                        <th>Program Studi</th>
                        <th>Nilai Preferensi (Vi)</th>
                        <th>D⁺</th>
                        <th>D⁻</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ranking as $h)
                    @php
                        $rankClass = match($h->ranking) { 1 => 'rank-1', 2 => 'rank-2', 3 => 'rank-3', default => '' };
                        $badgeClass = match($h->ranking) { 1 => 'r1', 2 => 'r2', 3 => 'r3', default => 'rn' };
                        $vi = (float) ($h->nilai_preferensi ?? 0);
                        $viPct = number_format($vi * 100, 2);
                        $viClass = $vi >= 0.6 ? 'high' : ($vi >= 0.4 ? 'medium' : 'low');
                    @endphp
                    <tr class="{{ $rankClass }}">
                        <td>
                            <span class="rank-badge {{ $badgeClass }}">{{ $h->ranking }}</span>
                        </td>
                        <td class="fw-700">{{ $h->mahasiswa->nama }}</td>
                        <td class="text-muted font-mono">{{ $h->mahasiswa->nim }}</td>
                        <td class="text-sm">{{ $h->mahasiswa->prodi }}</td>
                        <td>
                            <div class="vi-bar">
                                <div class="vi-track">
                                    <div
                                    class="vi-fill {{ $viClass }}"
                                    @style(['width:' . max(0, min(100, $vi * 100)) . '%'])>
                                </div>
                                </div>
                                <span class="vi-val">{{ number_format($vi, 4) }}</span>
                            </div>
                        </td>
                        <td class="font-mono text-sm">{{ number_format($h->d_plus, 4) }}</td>
                        <td class="font-mono text-sm">{{ number_format($h->d_minus, 4) }}</td>
                        <td>
                            @if($h->direkomendasikan)
                                <span class="badge badge-yes">Direkomendasikan</span>
                            @else
                                <span class="badge badge-no">Tidak</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection

