@extends('layouts.app')
@section('title', 'Kriteria & Bobot')
@section('page-title', 'Kriteria & Bobot')
@section('breadcrumb', 'ScholAR / Kriteria & Bobot')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div class="text-sm text-muted">{{ $kriterias->count() }} kriteria · Total bobot harus = 100%</div>
    <a href="{{ route('kriteria.create') }}" class="btn btn-primary">+ Tambah Kriteria</a>
</div>

@if(abs($totalBobot - 100) > 0.01 && $kriterias->count() > 0)
    <div class="alert alert-warning mb-4">
        ⚠️ Total bobot saat ini <strong>{{ number_format($totalBobot, 1) }}%</strong>.
        Perhitungan TOPSIS memerlukan total bobot tepat 100%.
    </div>
@endif

<div class="card">
    <div class="card-header">
        <div class="card-title">📊 Daftar Kriteria Penilaian</div>
    </div>

    @if($kriterias->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">📊</div>
            <div class="empty-state-title">Belum ada kriteria</div>
            <div class="empty-state-text">Tambahkan kriteria penilaian beasiswa dan tentukan bobotnya.</div>
            <a href="{{ route('kriteria.create') }}" class="btn btn-primary">+ Tambah Kriteria</a>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Bobot</th>
                        <th>Jenis</th>
                        <th>Satuan</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kriterias as $krit)
                    <tr>
                        <td>
                            <span class="badge badge-no font-mono fw-700">{{ $krit->kode }}</span>
                        </td>
                        <td class="fw-700">{{ $krit->nama }}</td>
                        <td style="min-width: 140px;">
                            <div class="flex items-center gap-2">
                                <span class="fw-700 text-navy">{{ number_format($krit->bobot, 0) }}%</span>
                                <div class="bobot-bar" style="width:80px">
                                    <div class="bobot-fill" style="width:{{ $krit->bobot }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $krit->jenis === 'benefit' ? 'badge-benefit' : 'badge-cost' }}">
                                {{ $krit->jenis === 'benefit' ? '↑ Benefit' : '↓ Cost' }}
                            </span>
                        </td>
                        <td class="text-sm text-muted">{{ $krit->satuan ?? '—' }}</td>
                        <td class="text-sm text-muted" style="max-width:200px">{{ $krit->keterangan ?? '—' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('kriteria.edit', $krit) }}" class="btn btn-ghost btn-sm">Edit</a>
                                <form method="POST" action="{{ route('kriteria.destroy', $krit) }}"
                                      onsubmit="return confirm('Hapus kriteria {{ $krit->kode }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="bobot-total-bar">
            <span class="bobot-total-label">Total Bobot:</span>
            <span class="bobot-total-val {{ abs($totalBobot - 100) < 0.01 ? 'bobot-ok' : 'bobot-warn' }}">
                {{ number_format($totalBobot, 1) }}%
            </span>
            @if(abs($totalBobot - 100) < 0.01)
                <span class="badge badge-benefit">✓ Valid</span>
            @else
                <span class="badge badge-cost">✗ Harus 100%</span>
            @endif
        </div>
    @endif
</div>

@endsection
