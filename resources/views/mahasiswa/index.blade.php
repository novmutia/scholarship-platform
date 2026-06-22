@extends('layouts.app')
@section('title', 'Data Mahasiswa')
@section('page-title', 'Data Mahasiswa')
@section('breadcrumb', 'ScholAR / Data Mahasiswa')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <div class="text-sm text-muted">Total {{ $mahasiswas->count() }} mahasiswa terdaftar</div>
    </div>
    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">
        + Tambah Mahasiswa
    </a>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">👥 Daftar Calon Penerima Beasiswa</div>
    </div>

    @if($mahasiswas->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">👤</div>
            <div class="empty-state-title">Belum ada data mahasiswa</div>
            <div class="empty-state-text">Tambahkan mahasiswa calon penerima beasiswa terlebih dahulu.</div>
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">+ Tambah Sekarang</a>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Semester</th>
                        <th>Email</th>
                        <th>Nilai Terisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mahasiswas as $i => $mhs)
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td class="font-mono fw-700">{{ $mhs->nim }}</td>
                        <td class="fw-700">{{ $mhs->nama }}</td>
                        <td class="text-sm">{{ $mhs->prodi }}</td>
                        <td>
                            <span class="badge badge-no">Sem {{ $mhs->semester }}</span>
                        </td>
                        <td class="text-muted text-sm">{{ $mhs->email ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $mhs->penilaians_count > 0 ? 'badge-benefit' : 'badge-no' }}">
                                {{ $mhs->penilaians_count }} kriteria
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('penilaian.edit', $mhs) }}" class="btn btn-ghost btn-sm">📝 Nilai</a>
                                <a href="{{ route('mahasiswa.edit', $mhs) }}" class="btn btn-ghost btn-sm">Edit</a>
                                <form method="POST" action="{{ route('mahasiswa.destroy', $mhs) }}"
                                      onsubmit="return confirm('Hapus {{ $mhs->nama }}?')">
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
    @endif
</div>

@endsection
