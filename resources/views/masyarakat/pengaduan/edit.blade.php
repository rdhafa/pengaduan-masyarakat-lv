@extends('layouts.app')
@section('title', 'Ubah Laporan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card p-4">
            <h5 class="fw-bold mb-1"><i class="bi bi-pencil-square me-2 text-success"></i>Ubah Laporan</h5>
            <p class="text-muted small mb-4">Laporan hanya bisa diubah selama masih berstatus <strong>Menunggu</strong>.</p>

            @if($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('masyarakat.pengaduan.update', $pengaduan) }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Isi Laporan <span class="text-danger">*</span></label>
                    <textarea
                        name="isi_laporan"
                        rows="5"
                        class="form-control @error('isi_laporan') is-invalid @enderror"
                        required
                    >{{ old('isi_laporan', $pengaduan->isi_laporan) }}</textarea>
                    @error('isi_laporan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Foto Bukti</label>
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $pengaduan->foto) }}" alt="Foto saat ini" class="img-thumbnail" style="max-height:150px">
                        <p class="form-text mt-1">Foto saat ini. Kosongkan jika tidak ingin menggantinya.</p>
                    </div>
                    <input
                        type="file"
                        name="foto"
                        class="form-control @error('foto') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png"
                    >
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('masyarakat.dashboard') }}" class="btn btn-outline-secondary w-50">Batal</a>
                    <button type="submit" class="btn btn-pm w-50">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
