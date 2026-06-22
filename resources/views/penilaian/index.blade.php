@extends('layouts.app')
@section('title', 'Input Penilaian')
@section('page-title', 'Input Penilaian')
@section('breadcrumb', 'ScholAR / Input Penilaian')

@section('content')

@php
    $totalKriteria = $kriterias->count();
@endphp

<div class="alert alert-info mb-6">
    📋 Klik tombol <strong>Input Nilai</strong> pada setiap mahasiswa untuk mengisi nilai per kriteria.
    Pastikan semua mahasiswa sudah memiliki nilai sebelum menjalankan TOPSIS.
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">📝 Status Pengisian Nilai</div>
        <span class="text-muted text-sm">{{ $mahasiswas->count() }} mahasiswa · {{ $totalKriteria }} kriteria</span>
    </div>

    @if($mahasiswas->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">📋</div>
            <div class="empty-state-title">Belum ada mahasiswa</div>
            <div class="empty-state-text">Tambahkan data mahasiswa terlebih dahulu.</div>
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">+ Tambah Mahasiswa</a>
        </div>
    @else
        <div class="card-body">
            <div class="penilaian-grid">
                @foreach($mahasiswas as $mhs)
                @php
                    $filled = $mhs->penilaians()->count();
                    $pct = $totalKriteria > 0 ? ($filled / $totalKriteria) : 0;
                @endphp
                <div class="mhs-row">
                    <div style="flex:1">
                        <div class="mhs-name">{{ $mhs->nama }}</div>
                        <div class="mhs-nim">{{ $mhs->nim }}</div>
                        <div class="mhs-prodi">{{ $mhs->prodi }} · Semester {{ $mhs->semester }}</div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div>
                            <div class="text-muted" style="font-size:11px;margin-bottom:4px;text-align:right">
                                {{ $filled }}/{{ $totalKriteria }} kriteria
                            </div>
                            <div class="completion-dots">
                                @for($i = 0; $i < $totalKriteria; $i++)
                                    <div class="dot {{ $i < $filled ? 'filled' : 'empty' }}"></div>
                                @endfor
                            </div>
                        </div>

                        <a href="{{ route('penilaian.edit', $mhs) }}"
                           class="btn {{ $filled > 0 ? 'btn-ghost' : 'btn-gold' }} btn-sm">
                            {{ $filled > 0 ? '✏️ Edit Nilai' : '📝 Input Nilai' }}
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

@endsection
