@extends('layouts.app')
@section('title', 'Input Nilai — ' . $mahasiswa->nama)
@section('page-title', 'Input Nilai Mahasiswa')
@section('breadcrumb', 'ScholAR / Penilaian / ' . $mahasiswa->nama)

@section('content')

<div style="max-width: 680px;">
    <div class="card mb-4" style="border-left: 4px solid var(--gold);">
        <div class="card-body" style="padding: 16px 20px;">
            <div class="flex items-center gap-3">
                <div style="width:48px;height:48px;background:var(--navy);border-radius:50%;display:grid;place-items:center;font-size:20px;flex-shrink:0;">👤</div>
                <div>
                    <div class="fw-700" style="font-size:16px;color:var(--navy)">{{ $mahasiswa->nama }}</div>
                    <div class="text-muted text-sm">{{ $mahasiswa->nim }} · {{ $mahasiswa->prodi }} · Semester {{ $mahasiswa->semester }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">📝 Isi Nilai per Kriteria</div>
            <a href="{{ route('penilaian.index') }}" class="btn btn-ghost btn-sm">← Kembali</a>
        </div>
        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger mb-4">⚠️ {{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('penilaian.update', $mahasiswa) }}">
                @csrf @method('PUT')

                <div class="form-grid">
                    @foreach($kriterias as $krit)
                    <div class="form-group" style="background:var(--slate);padding:16px;border-radius:var(--radius-sm);">
                        <div class="flex justify-between items-center mb-3">
                            <div>
                                <span class="badge badge-no font-mono fw-700" style="margin-right:8px">{{ $krit->kode }}</span>
                                <span class="fw-700 text-sm">{{ $krit->nama }}</span>
                            </div>
                            <div class="flex gap-2 items-center">
                                <span class="badge {{ $krit->jenis === 'benefit' ? 'badge-benefit' : 'badge-cost' }}">
                                    {{ $krit->jenis === 'benefit' ? '↑ Benefit' : '↓ Cost' }}
                                </span>
                                <span class="text-muted" style="font-size:11px">{{ $krit->satuan ?? '' }}</span>
                            </div>
                        </div>
                        <input type="number" name="nilai[{{ $krit->id }}]"
                               value="{{ old('nilai.'.$krit->id, $penilaians[$krit->id] ?? '') }}"
                               step="0.01"
                               placeholder="Masukkan nilai..."
                               style="background:white;">
                        @if($krit->keterangan)
                            <div class="form-hint">{{ $krit->keterangan }}</div>
                        @endif
                    </div>
                    @endforeach

                    <div class="flex gap-3" style="justify-content:flex-end;padding-top:8px">
                        <a href="{{ route('penilaian.index') }}" class="btn btn-ghost">Batal</a>
                        <button type="submit" class="btn btn-primary">💾 Simpan Nilai</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
