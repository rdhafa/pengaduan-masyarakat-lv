@extends('layouts.app')
@section('title', 'Daftar — Pengaduan Masyarakat')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-6 col-lg-5">
        <div class="card p-4">
            <div class="text-center mb-4">
                <i class="bi bi-person-plus-fill text-success fs-1"></i>
                <h4 class="fw-bold mt-2">Buat Akun</h4>
                <p class="text-muted small">Isi data diri dengan benar untuk mendaftar.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">NIK <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="nik"
                        class="form-control @error('nik') is-invalid @enderror"
                        value="{{ old('nik') }}"
                        placeholder="16 digit NIK"
                        maxlength="16"
                        pattern="\d{16}"
                        required
                    >
                    @error('nik')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="nama"
                        class="form-control @error('nama') is-invalid @enderror"
                        value="{{ old('nama') }}"
                        placeholder="Nama sesuai KTP"
                        maxlength="35"
                        required
                    >
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="username"
                        class="form-control @error('username') is-invalid @enderror"
                        value="{{ old('username') }}"
                        placeholder="Huruf, angka, _ atau -"
                        maxlength="25"
                        required
                    >
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">No. Telepon <span class="text-danger">*</span></label>
                    <input
                        type="tel"
                        name="telp"
                        class="form-control @error('telp') is-invalid @enderror"
                        value="{{ old('telp') }}"
                        placeholder="Contoh: 08123456789"
                        maxlength="13"
                        pattern="\d{8,13}"
                        required
                    >
                    @error('telp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                    <input
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Minimal 6 karakter"
                        autocomplete="new-password"
                        required
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-pm w-100">
                    <i class="bi bi-person-check me-1"></i> Daftar Sekarang
                </button>
            </form>

            <hr>
            <p class="text-center small mb-0">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-success fw-semibold">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
