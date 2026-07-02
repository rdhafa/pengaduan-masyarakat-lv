@extends('layouts.app')
@section('title', 'Dashboard — Masyarakat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Selamat datang, {{ auth()->user()->nama }}!</h5>
        <p class="text-muted small mb-0">Berikut daftar laporan pengaduan Anda.</p>
    </div>
    <a href="{{ route('masyarakat.pengaduan.create') }}" class="btn btn-pm">
        <i class="bi bi-plus-circle me-1"></i> Buat Laporan
    </a>
</div>

@if($pengaduans->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
        Belum ada laporan. <a href="{{ route('masyarakat.pengaduan.create') }}">Buat laporan pertama Anda.</a>
    </div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th style="width:140px">Tanggal</th>
                        <th>Isi Laporan</th>
                        <th style="width:120px">Foto</th>
                        <th>Tanggapan Petugas</th>
                        <th style="width:110px">Status</th>
                        <th style="width:160px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengaduans as $i => $p)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td class="small">{{ $p->created_at->translatedFormat('d M Y H:i') }}</td>
                        <td>{{ $p->isi_laporan }}</td>
                        <td>
                            <img
                                src="{{ asset('storage/' . $p->foto) }}"
                                alt="Foto Laporan"
                                class="img-fluid rounded"
                                style="max-width:100px; cursor:pointer"
                                data-bs-toggle="modal"
                                data-bs-target="#fotoModal{{ $p->id }}"
                            >
                            {{-- Modal foto besar --}}
                            <div class="modal fade" id="fotoModal{{ $p->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header py-2">
                                            <h6 class="modal-title">Foto Laporan</h6>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body text-center p-2">
                                            <img src="{{ asset('storage/' . $p->foto) }}" class="img-fluid rounded">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($p->tanggapan)
                                <p class="mb-1">{{ $p->tanggapan }}</p>
                                <small class="text-muted">
                                    {{ $p->tgl_tanggapan?->translatedFormat('d M Y H:i') }}
                                    @if($p->petugas) — {{ $p->petugas->nama }} @endif
                                </small>
                            @else
                                <span class="text-muted small fst-italic">Belum ada tanggapan</span>
                            @endif
                        </td>
                        <td class="text-center">
                            {!! $p->status_badge !!}
                        </td>
                        <td class="text-center">
                            @if($p->status === 'menunggu')
                                <a href="{{ route('masyarakat.pengaduan.edit', $p) }}"
                                   class="btn btn-sm btn-outline-primary mb-1">
                                    <i class="bi bi-pencil"></i> Ubah
                                </a>
                                <form action="{{ route('masyarakat.pengaduan.destroy', $p) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small fst-italic">Tidak dapat diubah</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
