<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengaduan #{{ $pengaduan->id }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 13px; color: #111; padding: 40px; }

        .header { text-align: center; border-bottom: 3px solid #1a6b3a; padding-bottom: 16px; margin-bottom: 24px; }
        .header h1 { font-size: 18px; color: #1a6b3a; }
        .header p  { font-size: 12px; color: #555; margin-top: 4px; }

        .section { margin-bottom: 20px; }
        .section-title { font-weight: bold; font-size: 12px; text-transform: uppercase;
                         color: #1a6b3a; border-bottom: 1px solid #ccc; padding-bottom: 4px; margin-bottom: 10px; }

        table.detail { width: 100%; border-collapse: collapse; }
        table.detail td { padding: 6px 8px; vertical-align: top; }
        table.detail td:first-child { width: 160px; color: #555; font-weight: bold; }

        .status { display: inline-block; padding: 3px 10px; border-radius: 4px;
                  font-size: 12px; font-weight: bold; }
        .status-menunggu { background: #fde8e8; color: #c0392b; }
        .status-proses   { background: #fef3e2; color: #d35400; }
        .status-selesai  { background: #e8f8ee; color: #1a6b3a; }

        .foto { max-width: 280px; border: 1px solid #ddd; border-radius: 6px; margin-top: 8px; }

        .tanggapan-box { background: #f5f5f5; border-left: 4px solid #1a6b3a;
                         padding: 12px; border-radius: 4px; font-size: 13px; }

        .footer { margin-top: 48px; display: flex; justify-content: flex-end; }
        .ttd { text-align: center; width: 200px; }
        .ttd .ttd-space { height: 64px; }
        .ttd p { border-top: 1px solid #333; padding-top: 4px; font-size: 12px; }

        @media print {
            body { padding: 20px; }
            .no-print { display: none !important; }
            /* Hindari gambar terpotong antar halaman */
            img { page-break-inside: avoid; }
        }
    </style>
</head>
<body>

    {{-- Tombol print — hilang saat dicetak --}}
    <div class="no-print" style="margin-bottom:20px; display:flex; gap:8px;">
        <button onclick="window.print()"
                style="padding:8px 20px; background:#1a6b3a; color:#fff; border:none; border-radius:6px; cursor:pointer; font-size:14px;">
            🖨️ Print / Save as PDF
        </button>
        <button onclick="window.history.back()"
                style="padding:8px 20px; background:#eee; border:none; border-radius:6px; cursor:pointer; font-size:14px;">
            ← Kembali
        </button>
    </div>

    {{-- Header --}}
    <div class="header">
        <h1>LAPORAN PENGADUAN MASYARAKAT</h1>
        <p>Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
        <p>No. Laporan: #{{ str_pad($pengaduan->id, 5, '0', STR_PAD_LEFT) }}</p>
    </div>

    {{-- Data Pelapor --}}
    <div class="section">
        <div class="section-title">Data Pelapor</div>
        <table class="detail">
            <tr><td>NIK</td><td>: {{ $pengaduan->pelapor->nik }}</td></tr>
            <tr><td>Nama</td><td>: {{ $pengaduan->pelapor->nama }}</td></tr>
            <tr><td>No. Telepon</td><td>: {{ $pengaduan->pelapor->telp }}</td></tr>
        </table>
    </div>

    {{-- Detail Pengaduan --}}
    <div class="section">
        <div class="section-title">Detail Pengaduan</div>
        <table class="detail">
            <tr>
                <td>Tanggal Laporan</td>
                <td>: {{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }} WIB</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>:
                    <span class="status status-{{ $pengaduan->status }}">
                        {{ ucfirst($pengaduan->status) }}
                    </span>
                </td>
            </tr>
            <tr>
                <td>Isi Laporan</td>
                <td>: {{ $pengaduan->isi_laporan }}</td>
            </tr>
            <tr>
                <td>Foto Bukti</td>
                <td>:<br>
                    <img src="{{ asset('storage/' . $pengaduan->foto) }}" class="foto">
                </td>
            </tr>
        </table>
    </div>

    {{-- Tanggapan Petugas --}}
    <div class="section">
        <div class="section-title">Tanggapan Petugas</div>
        @if($pengaduan->tanggapan)
            <div class="tanggapan-box">{{ $pengaduan->tanggapan }}</div>
            <p style="margin-top:6px; font-size:12px; color:#555;">
                Ditanggapi oleh <strong>{{ $pengaduan->petugas?->nama ?? '-' }}</strong>
                pada {{ $pengaduan->tgl_tanggapan?->translatedFormat('d F Y, H:i') }} WIB
            </p>
        @else
            <p style="color:#999; font-style:italic;">Belum ada tanggapan dari petugas.</p>
        @endif
    </div>

    {{-- Tanda Tangan --}}
    <div class="footer">
        <div class="ttd">
            <p style="margin-bottom:4px">Petugas yang menangani,</p>
            <div class="ttd-space"></div>
            <p>{{ $pengaduan->petugas?->nama ?? '____________________' }}</p>
        </div>
    </div>

</body>
</html>