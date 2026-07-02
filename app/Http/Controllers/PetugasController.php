<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetugasController extends Controller {
    // Dashboard petugas — semua pengaduan dari seluruh masyarakat
    public function dashboard() {
        $pengaduans   = Pengaduan::with('pelapor', 'petugas')->latest()->get();
        $totalMasyarakat = User::where('role', 'masyarakat')->count();
        $stats = [
            'menunggu' => $pengaduans->where('status', 'menunggu')->count(),
            'proses'   => $pengaduans->where('status', 'proses')->count(),
            'selesai'  => $pengaduans->where('status', 'selesai')->count(),
        ];
        return view('petugas.dashboard', compact('pengaduans', 'totalMasyarakat', 'stats'));
    }

    // Daftar akun masyarakat (hanya read — sesuai spesifikasi admin)
    public function akunMasyarakat() {
        $masyarakat = User::where('role', 'masyarakat')->latest()->get();
        return view('petugas.akun_masyarakat', compact('masyarakat'));
    }

    // Verifikasi: ubah status pengaduan
    public function verifikasi(Request $request, Pengaduan $pengaduan) {
        $request->validate([
            'status' => ['required', 'in:menunggu,proses,selesai'],
        ]);

        $pengaduan->update([
            'status'     => $request->status,
            'petugas_id' => Auth::id(),
        ]);

        return back()->with('success', 'Status pengaduan berhasil diperbarui.');
    }

    // Kirim/ubah tanggapan petugas
    public function tanggapi(Request $request, Pengaduan $pengaduan) {
        $request->validate([
            'tanggapan' => ['required', 'string', 'min:5'],
        ], [
            'tanggapan.min' => 'Tanggapan minimal 5 karakter.',
        ]);

        $pengaduan->update([
            'tanggapan'     => $request->tanggapan,
            'tgl_tanggapan' => now(),
            'petugas_id'    => Auth::id(),
        ]);

        return back()->with('success', 'Tanggapan berhasil disimpan.');
    }

    // Hapus pengaduan (admin/petugas bisa hapus semua)
    public function destroy(Pengaduan $pengaduan) {
        \Illuminate\Support\Facades\Storage::disk('public')->delete($pengaduan->foto);
        $pengaduan->delete();
        return back()->with('success', 'Pengaduan berhasil dihapus.');
    }

    public function print(Pengaduan $pengaduan) {
        $pengaduan->load('pelapor', 'petugas');
        return view('petugas.print_laporan', compact('pengaduan'));
    }
}
