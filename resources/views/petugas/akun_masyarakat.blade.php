@extends('layouts.app')
@section('title', 'Daftar Akun Masyarakat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Daftar Akun Masyarakat</h5>
        <p class="text-muted small mb-0">Total: {{ $masyarakat->count() }} akun terdaftar.</p>
    </div>
    <a href="{{ route('petugas.dashboard') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>NIK</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>No. Telepon</th>
                    <th>Terdaftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($masyarakat as $i => $m)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td><code>{{ $m->nik }}</code></td>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->username }}</td>
                    <td>{{ $m->telp }}</td>
                    <td class="small text-muted">{{ $m->created_at->translatedFormat('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada akun masyarakat terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
