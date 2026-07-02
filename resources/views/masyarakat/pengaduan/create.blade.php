@extends('layouts.app')
@section('title', 'Buat Laporan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card p-4">
            <h5 class="fw-bold mb-1"><i class="bi bi-file-earmark-plus me-2 text-success"></i>Buat Laporan Pengaduan</h5>
            <p class="text-muted small mb-4">Tulis laporan dengan jelas dan sertakan foto sebagai bukti.</p>

            @if($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('masyarakat.pengaduan.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf

                {{-- Info pelapor — read only dari session --}}
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">NIK</label>
                        <input type="text" class="form-control bg-light" value="{{ auth()->user()->nik }}" readonly>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">Nama</label>
                        <input type="text" class="form-control bg-light" value="{{ auth()->user()->nama }}" readonly>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Isi Laporan <span class="text-danger">*</span></label>
                    <textarea
                        name="isi_laporan"
                        rows="5"
                        class="form-control @error('isi_laporan') is-invalid @enderror"
                        placeholder="Jelaskan masalah Anda secara lengkap dan detail..."
                        required
                    >{{ old('isi_laporan') }}</textarea>
                    @error('isi_laporan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Foto Bukti <span class="text-danger">*</span></label>
                    <input
                        type="file"
                        name="foto"
                        class="form-control @error('foto') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png"
                        required
                    >
                    <div class="form-text">Format: jpg, jpeg, png. Maks. 10MB.</div>
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('masyarakat.dashboard') }}" class="btn btn-outline-secondary w-50">Batal</a>
                    <button type="submit" class="btn btn-pm w-50">
                        <i class="bi bi-send me-1"></i> Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
