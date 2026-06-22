@extends('layouts.app')
@section('title', $kriteria ? 'Edit Kriteria' : 'Tambah Kriteria')
@section('page-title', $kriteria ? 'Edit Kriteria' : 'Tambah Kriteria')
@section('breadcrumb', 'ScholAR / Kriteria / ' . ($kriteria ? 'Edit' : 'Tambah'))

@section('content')

<div style="max-width: 640px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">{{ $kriteria ? '✏️ Edit' : '➕ Tambah' }} Kriteria</div>
            <a href="{{ route('kriteria.index') }}" class="btn btn-ghost btn-sm">← Kembali</a>
        </div>
        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger mb-4">⚠️ {{ $errors->first() }}</div>
            @endif

            <form method="POST"
                  action="{{ $kriteria ? route('kriteria.update', $kriteria) : route('kriteria.store') }}">
                @csrf
                @if($kriteria) @method('PUT') @endif

                <div class="form-grid">
                    <div class="form-grid form-grid-2">
                        <div class="form-group">
                            <label for="kode">Kode Kriteria</label>
                            <input type="text" id="kode" name="kode"
                                   value="{{ old('kode', $kriteria?->kode) }}"
                                   placeholder="C1" required>
                            <div class="form-hint">Contoh: C1, C2, C3</div>
                        </div>
                        <div class="form-group">
                            <label for="bobot">Bobot (%)</label>
                            <input type="number" id="bobot" name="bobot" min="0" max="100" step="0.01"
                                   value="{{ old('bobot', $kriteria?->bobot) }}"
                                   placeholder="35" required>
                            <div class="form-hint">Total semua kriteria harus = 100%</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nama">Nama Kriteria</label>
                        <input type="text" id="nama" name="nama"
                               value="{{ old('nama', $kriteria?->nama) }}"
                               placeholder="IPK (Indeks Prestasi Kumulatif)" required>
                    </div>

                    <div class="form-grid form-grid-2">
                        <div class="form-group">
                            <label for="jenis">Jenis Kriteria</label>
                            <select id="jenis" name="jenis" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="benefit" {{ old('jenis', $kriteria?->jenis) === 'benefit' ? 'selected' : '' }}>
                                    ↑ Benefit (semakin besar semakin baik)
                                </option>
                                <option value="cost" {{ old('jenis', $kriteria?->jenis) === 'cost' ? 'selected' : '' }}>
                                    ↓ Cost (semakin kecil semakin baik)
                                </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="satuan">Satuan</label>
                            <input type="text" id="satuan" name="satuan"
                                   value="{{ old('satuan', $kriteria?->satuan) }}"
                                   placeholder="Skala 0-4">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea id="keterangan" name="keterangan" rows="2"
                                  placeholder="Penjelasan singkat tentang kriteria ini...">{{ old('keterangan', $kriteria?->keterangan) }}</textarea>
                    </div>

                    <div class="flex gap-3" style="justify-content:flex-end;padding-top:8px">
                        <a href="{{ route('kriteria.index') }}" class="btn btn-ghost">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            {{ $kriteria ? '💾 Simpan Perubahan' : '➕ Tambah Kriteria' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
