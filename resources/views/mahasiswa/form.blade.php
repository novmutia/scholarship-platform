@extends('layouts.app')
@section('title', $mahasiswa ? 'Edit Mahasiswa' : 'Tambah Mahasiswa')
@section('page-title', $mahasiswa ? 'Edit Data Mahasiswa' : 'Tambah Mahasiswa')
@section('breadcrumb', 'ScholAR / Mahasiswa / ' . ($mahasiswa ? 'Edit' : 'Tambah'))

@section('content')

<div style="max-width: 640px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                {{ $mahasiswa ? '✏️ Edit' : '➕ Tambah' }} Data Mahasiswa
            </div>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-ghost btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            <form method="POST"
                  action="{{ $mahasiswa ? route('mahasiswa.update', $mahasiswa) : route('mahasiswa.store') }}">
                @csrf
                @if($mahasiswa) @method('PUT') @endif

                @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        ⚠️ {{ $errors->first() }}
                    </div>
                @endif

                <div class="form-grid">
                    <div class="form-grid form-grid-2">
                        <div class="form-group">
                            <label for="nim">NIM</label>
                            <input type="text" id="nim" name="nim"
                                   value="{{ old('nim', $mahasiswa?->nim) }}"
                                   placeholder="2100001" required>
                        </div>
                        <div class="form-group">
                            <label for="semester">Semester</label>
                            <select id="semester" name="semester" required>
                                @for($s = 1; $s <= 14; $s++)
                                    <option value="{{ $s }}"
                                        {{ old('semester', $mahasiswa?->semester) == $s ? 'selected' : '' }}>
                                        Semester {{ $s }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama"
                               value="{{ old('nama', $mahasiswa?->nama) }}"
                               placeholder="Ahmad Fauzi" required>
                    </div>

                    <div class="form-group">
                        <label for="prodi">Program Studi</label>
                        <input type="text" id="prodi" name="prodi"
                               value="{{ old('prodi', $mahasiswa?->prodi) }}"
                               placeholder="Teknik Informatika" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email <span class="text-muted">(opsional)</span></label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email', $mahasiswa?->email) }}"
                               placeholder="mahasiswa@email.com">
                    </div>

                    <div class="flex gap-3" style="justify-content: flex-end; padding-top: 8px;">
                        <a href="{{ route('mahasiswa.index') }}" class="btn btn-ghost">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            {{ $mahasiswa ? '💾 Simpan Perubahan' : '➕ Tambah Mahasiswa' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
