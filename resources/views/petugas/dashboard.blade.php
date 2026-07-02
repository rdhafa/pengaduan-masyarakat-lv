@extends('layouts.app')
@section('title', 'Dashboard Petugas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Dashboard Petugas</h5>
        <p class="text-muted small mb-0">Kelola semua laporan pengaduan masyarakat.</p>
    </div>
</div>

{{-- Statistik --}}
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="card text-center p-3">
            <div class="fs-1 fw-bold text-danger">{{ $stats['menunggu'] }}</div>
            <div class="small text-muted">Menunggu</div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card text-center p-3">
            <div class="fs-1 fw-bold text-warning">{{ $stats['proses'] }}</div>
            <div class="small text-muted">Diproses</div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card text-center p-3">
            <div class="fs-1 fw-bold text-success">{{ $stats['selesai'] }}</div>
            <div class="small text-muted">Selesai</div>
        </div>
    </div>
</div>

{{-- Tabel pengaduan --}}
@if($pengaduans->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
        Belum ada laporan masuk.
    </div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th style="width:130px">Tanggal</th>
                        <th style="width:150px">Pelapor</th>
                        <th>Isi Laporan</th>
                        <th style="width:110px">Foto</th>
                        <th style="width:100px">Status</th>
                        <th style="width:200px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengaduans as $i => $p)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td class="small">{{ $p->created_at->translatedFormat('d M Y H:i') }}</td>
                        <td>
                            <div class="fw-semibold small">{{ $p->pelapor->nama }}</div>
                            <div class="text-muted" style="font-size:.75rem">NIK: {{ $p->pelapor->nik }}</div>
                        </td>
                        <td class="small">{{ Str::limit($p->isi_laporan, 100) }}</td>
                        <td>
                            <img
                                src="{{ asset('storage/' . $p->foto) }}"
                                class="img-fluid rounded"
                                style="max-width:80px; cursor:pointer"
                                data-bs-toggle="modal"
                                data-bs-target="#fotoModal{{ $p->id }}"
                            >
                            <div class="modal fade" id="fotoModal{{ $p->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header py-2">
                                            <h6 class="modal-title">Foto — {{ $p->pelapor->nama }}</h6>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body text-center p-2">
                                            <img src="{{ asset('storage/' . $p->foto) }}" class="img-fluid rounded">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">{!! $p->status_badge !!}</td>
                        <td>
                            {{-- Tombol Verifikasi Status --}}
                            <button class="btn btn-sm btn-outline-success w-100 mb-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#verifikasiModal{{ $p->id }}">
                                <i class="bi bi-check2-circle"></i> Verifikasi
                            </button>

                            {{-- Tombol Tanggapi --}}
                            <button class="btn btn-sm btn-outline-warning w-100 mb-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#tanggapiModal{{ $p->id }}">
                                <i class="bi bi-chat-left-text"></i>
                                {{ $p->tanggapan ? 'Ubah Tanggapan' : 'Beri Tanggapan' }}
                            </button>

                            {{-- Tombol Hapus --}}
                            <form action="{{ route('petugas.pengaduan.destroy', $p) }}" method="POST"
                                  onsubmit="return confirm('Yakin hapus laporan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger w-100">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                            <a href="{{ route('petugas.pengaduan.print', $p) }}"
                            target="_blank"
                            class="btn btn-sm btn-outline-secondary w-100 mt-1">
                                <i class="bi bi-printer"></i> Print
                            </a>
                        </td>
                    </tr>

                    {{-- Modal Verifikasi Status --}}
                    <div class="modal fade" id="verifikasiModal{{ $p->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h6 class="modal-title fw-bold">Ubah Status Laporan</h6>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('petugas.pengaduan.verifikasi', $p) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <p class="small text-muted mb-2">Pelapor: <strong>{{ $p->pelapor->nama }}</strong></p>
                                        <label class="form-label fw-semibold">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="menunggu" @selected($p->status === 'menunggu')>⏳ Menunggu</option>
                                            <option value="proses"   @selected($p->status === 'proses')>🔄 Diproses</option>
                                            <option value="selesai"  @selected($p->status === 'selesai')>✅ Selesai</option>
                                        </select>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-pm btn-sm">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Modal Tanggapan --}}
                    <div class="modal fade" id="tanggapiModal{{ $p->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h6 class="modal-title fw-bold">Tanggapi Laporan</h6>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('petugas.pengaduan.tanggapi', $p) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="mb-3 p-3 bg-light rounded small">
                                            <strong>Isi Laporan:</strong>
                                            <p class="mb-0 mt-1">{{ $p->isi_laporan }}</p>
                                        </div>
                                        <label class="form-label fw-semibold">Tanggapan Petugas</label>
                                        <textarea
                                            name="tanggapan"
                                            rows="4"
                                            class="form-control"
                                            placeholder="Tulis perkembangan penanganan atau keterangan lainnya..."
                                            required
                                        >{{ $p->tanggapan }}</textarea>
                                        @if($p->tgl_tanggapan)
                                            <div class="form-text mt-1">
                                                Terakhir diperbarui: {{ $p->tgl_tanggapan->translatedFormat('d M Y H:i') }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-pm btn-sm">
                                            <i class="bi bi-send me-1"></i> Kirim Tanggapan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
