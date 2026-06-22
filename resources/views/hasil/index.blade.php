@extends('layouts.app')
@section('title', 'Hasil & Ranking TOPSIS')
@section('page-title', 'Hasil & Ranking TOPSIS')
@section('breadcrumb', 'ScholAR / Hasil & Ranking')

@section('content')

@if(empty($data) || empty($data['results']))
    <div class="card">
        <div class="empty-state">
            <div class="empty-state-icon">📊</div>
            <div class="empty-state-title">Belum ada data untuk dihitung</div>
            <div class="empty-state-text">Pastikan data mahasiswa, kriteria, dan penilaian sudah lengkap.</div>
            <a href="{{ route('dashboard') }}" class="btn btn-primary">← Kembali ke Dashboard</a>
        </div>
    </div>
@else

@php
    $kriterias   = $data['kriterias'];
    $mahasiswas  = $data['mahasiswas'];
    $matrix      = $data['matrix'];
    $R           = $data['R'];
    $V           = $data['V'];
    $Aplus       = $data['Aplus'];
    $Aminus      = $data['Aminus'];
    $Dplus       = $data['Dplus'];
    $Dminus      = $data['Dminus'];
    $Vi          = $data['Vi'];
    $results     = $data['results'];
@endphp

{{-- STEP NAVIGATION --}}
<div class="steps-nav mb-6">
    <button class="step-btn active" onclick="showStep(1, this)">
        <span class="step-num">①</span>Matriks Keputusan
    </button>
    <button class="step-btn" onclick="showStep(2, this)">
        <span class="step-num">②</span>Normalisasi
    </button>
    <button class="step-btn" onclick="showStep(3, this)">
        <span class="step-num">③</span>Matriks Terbobot
    </button>
    <button class="step-btn" onclick="showStep(4, this)">
        <span class="step-num">④</span>Solusi Ideal
    </button>
    <button class="step-btn" onclick="showStep(5, this)">
        <span class="step-num">⑤</span>Jarak D⁺ D⁻
    </button>
    <button class="step-btn" onclick="showStep(6, this)">
        <span class="step-num">⑥</span>Nilai Vi
    </button>
    <button class="step-btn" onclick="showStep(7, this)">
        <span class="step-num">⑦</span>Ranking Final
    </button>
</div>

{{-- STEP 1 --}}
<div class="step-content" id="step-1">
    <div class="card">
        <div class="card-header">
            <div class="card-title">① Matriks Keputusan (X)</div>
            <span class="text-muted text-sm">Nilai asli setiap mahasiswa terhadap setiap kriteria</span>
        </div>
        <div class="table-wrap">
            <table class="matrix-table">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        @foreach($kriterias as $krit)
                            <th>{{ $krit->kode }}<br><span style="font-weight:400;color:var(--muted)">{{ $krit->jenis === 'benefit' ? '↑' : '↓' }}</span></th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($mahasiswas as $mhs)
                    <tr>
                        <td>{{ $mhs->nama }}</td>
                        @foreach($kriterias as $krit)
                            <td>{{ number_format($matrix[$mhs->id][$krit->id], 2) }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- STEP 2 --}}
<div class="step-content" id="step-2" style="display:none">
    <div class="card">
        <div class="card-header">
            <div class="card-title">② Matriks Normalisasi (R)</div>
            <span class="text-muted text-sm">r<sub>ij</sub> = x<sub>ij</sub> / √(Σ x<sub>kj</sub>²)</span>
        </div>
        <div class="table-wrap">
            <table class="matrix-table">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        @foreach($kriterias as $krit)<th>{{ $krit->kode }}</th>@endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($mahasiswas as $mhs)
                    <tr>
                        <td>{{ $mhs->nama }}</td>
                        @foreach($kriterias as $krit)
                            <td>{{ number_format($R[$mhs->id][$krit->id], 4) }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- STEP 3 --}}
<div class="step-content" id="step-3" style="display:none">
    <div class="card">
        <div class="card-header">
            <div class="card-title">③ Matriks Terbobot (V)</div>
            <span class="text-muted text-sm">v<sub>ij</sub> = w<sub>j</sub> × r<sub>ij</sub></span>
        </div>
        <div class="alert alert-info" style="margin:16px 24px 0">
            Bobot: @foreach($kriterias as $krit) <strong>{{ $krit->kode }}</strong>={{ number_format($krit->bobot,0) }}% @if(!$loop->last)· @endif @endforeach
        </div>
        <div class="table-wrap" style="margin-top:0">
            <table class="matrix-table">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        @foreach($kriterias as $krit)<th>{{ $krit->kode }}</th>@endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($mahasiswas as $mhs)
                    <tr>
                        <td>{{ $mhs->nama }}</td>
                        @foreach($kriterias as $krit)
                            <td>{{ number_format($V[$mhs->id][$krit->id], 4) }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- STEP 4 --}}
<div class="step-content" id="step-4" style="display:none">
    <div class="card">
        <div class="card-header">
            <div class="card-title">④ Solusi Ideal Positif (A⁺) & Negatif (A⁻)</div>
        </div>
        <div class="table-wrap">
            <table class="matrix-table">
                <thead>
                    <tr>
                        <th>Solusi</th>
                        @foreach($kriterias as $krit)
                            <th>{{ $krit->kode }}<br><span style="font-weight:400;color:var(--muted)">{{ $krit->jenis }}</span></th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="color:var(--emerald);font-weight:700">A⁺ (Ideal +)</td>
                        @foreach($kriterias as $krit)
                            <td style="color:var(--emerald);font-weight:700">{{ number_format($Aplus[$krit->id], 5) }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td style="color:var(--coral);font-weight:700">A⁻ (Ideal −)</td>
                        @foreach($kriterias as $krit)
                            <td style="color:var(--coral);font-weight:700">{{ number_format($Aminus[$krit->id], 5) }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="card-body" style="padding-top:0">
            <div class="alert alert-info" style="margin-top:16px">
                💡 Benefit → A⁺ = max, A⁻ = min &nbsp;|&nbsp; Cost → A⁺ = min, A⁻ = max
            </div>
        </div>
    </div>
</div>

{{-- STEP 5 --}}
<div class="step-content" id="step-5" style="display:none">
    <div class="card">
        <div class="card-header">
            <div class="card-title">⑤ Jarak ke Solusi Ideal (D⁺ dan D⁻)</div>
            <span class="text-muted text-sm">D⁺ = √Σ(v<sub>ij</sub> − A⁺<sub>j</sub>)² &nbsp;·&nbsp; D⁻ = √Σ(v<sub>ij</sub> − A⁻<sub>j</sub>)²</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>D⁺ (Jarak ke Ideal Positif)</th>
                        <th>D⁻ (Jarak ke Ideal Negatif)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mahasiswas as $mhs)
                    <tr>
                        <td class="fw-700">{{ $mhs->nama }}</td>
                        <td class="font-mono" style="color:var(--coral)">{{ number_format($Dplus[$mhs->id], 4) }}</td>
                        <td class="font-mono" style="color:var(--emerald)">{{ number_format($Dminus[$mhs->id], 4) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- STEP 6 --}}
<div class="step-content" id="step-6" style="display:none">
    <div class="card">
        <div class="card-header">
            <div class="card-title">⑥ Nilai Preferensi (V<sub>i</sub>)</div>
            <span class="text-muted text-sm">V<sub>i</sub> = D⁻<sub>i</sub> / (D⁺<sub>i</sub> + D⁻<sub>i</sub>) · Rentang: 0 – 1</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>D⁺</th>
                        <th>D⁻</th>
                        <th>V<sub>i</sub></th>
                        <th>Visualisasi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $sortedVi = $Vi; arsort($sortedVi); @endphp
                    @foreach($sortedVi as $mhsId => $vi)
                    @php $mhs = $mahasiswas->find($mhsId); $viClass = $vi >= 0.6 ? 'high' : ($vi >= 0.4 ? 'medium' : 'low'); @endphp
                    <tr>
                        <td class="fw-700">{{ $mhs->nama }}</td>
                        <td class="font-mono text-sm">{{ number_format($Dplus[$mhsId], 4) }}</td>
                        <td class="font-mono text-sm">{{ number_format($Dminus[$mhsId], 4) }}</td>
                        <td class="font-mono fw-700" style="color:var(--navy)">{{ number_format($vi, 4) }}</td>
                        <td>
                            <div class="vi-bar">
                                <div class="vi-track">
                                    <div class="vi-fill {{ $viClass }}" style="width:{{ $vi * 100 }}%"></div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- STEP 7: FINAL RANKING --}}
<div class="step-content" id="step-7" style="display:none">
    <div class="card">
        <div class="card-header">
            <div class="card-title">⑦ Ranking Final & Rekomendasi</div>
            <span class="badge badge-benefit">{{ collect($results)->where('direkomendasikan', true)->count() }} Direkomendasikan</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Nama Mahasiswa</th>
                        <th>NIM</th>
                        <th>Program Studi</th>
                        <th>D⁺</th>
                        <th>D⁻</th>
                        <th>V<sub>i</sub></th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results as $r)
                    @php
                        $rankClass = match($r['ranking']) { 1 => 'rank-1', 2 => 'rank-2', 3 => 'rank-3', default => '' };
                        $badgeClass = match($r['ranking']) { 1 => 'r1', 2 => 'r2', 3 => 'r3', default => 'rn' };
                        $vi = $r['vi'];
                        $viClass = $vi >= 0.6 ? 'high' : ($vi >= 0.4 ? 'medium' : 'low');
                    @endphp
                    <tr class="{{ $rankClass }}">
                        <td><span class="rank-badge {{ $badgeClass }}">{{ $r['ranking'] }}</span></td>
                        <td class="fw-700">{{ $r['mahasiswa']->nama }}</td>
                        <td class="font-mono text-muted">{{ $r['mahasiswa']->nim }}</td>
                        <td class="text-sm">{{ $r['mahasiswa']->prodi }}</td>
                        <td class="font-mono text-sm">{{ number_format($r['d_plus'], 4) }}</td>
                        <td class="font-mono text-sm">{{ number_format($r['d_minus'], 4) }}</td>
                        <td>
                            <div class="vi-bar">
                                <div class="vi-track">
                                    <div class="vi-fill {{ $viClass }}" style="width:{{ $vi * 100 }}%"></div>
                                </div>
                                <span class="vi-val">{{ number_format($vi, 4) }}</span>
                            </div>
                        </td>
                        <td>
                            @if($r['direkomendasikan'])
                                <span class="badge badge-yes">⭐ Direkomendasikan</span>
                            @else
                                <span class="badge badge-no">Tidak</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endif

<script>
function showStep(n, btn) {
    document.querySelectorAll('.step-content').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.step-btn').forEach(el => el.classList.remove('active'));
    document.getElementById('step-' + n).style.display = '';
    btn.classList.add('active');
}
</script>

@endsection
