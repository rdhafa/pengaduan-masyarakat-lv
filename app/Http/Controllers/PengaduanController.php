<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    // Dashboard masyarakat — tampilkan semua pengaduan miliknya
    public function index()
    {
        $pengaduans = Auth::user()->pengaduans()->latest()->get();
        return view('masyarakat.dashboard', compact('pengaduans'));
    }

    // Form tambah pengaduan
    public function create()
    {
        return view('masyarakat.pengaduan.create');
    }

    // Simpan pengaduan baru
    public function store(Request $request)
    {
        $request->validate([
            'isi_laporan' => ['required', 'string', 'min:10'],
            'foto'        => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:10240'],
        ], [
            'isi_laporan.min'  => 'Isi laporan minimal 10 karakter.',
            'foto.image'       => 'File harus berupa gambar.',
            'foto.mimes'       => 'Format foto harus jpg, jpeg, atau png.',
            'foto.max'         => 'Ukuran foto maksimal 10MB.',
        ]);

        $namaFoto = $request->file('foto')->store('foto', 'public');

        Pengaduan::create([
            'user_id'     => Auth::id(),
            'isi_laporan' => $request->isi_laporan,
            'foto'        => $namaFoto,
            'status'      => 'menunggu',
        ]);

        return redirect()->route('masyarakat.dashboard')->with('success', 'Pengaduan berhasil dikirim!');
    }

    // Form edit pengaduan (hanya jika masih "menunggu")
    public function edit(Pengaduan $pengaduan)
    {
        // Pastikan pengaduan milik user yang sedang login
        abort_if($pengaduan->user_id !== Auth::id(), 403);
        // Pengaduan yang sudah diproses tidak bisa diubah
        abort_if($pengaduan->status !== 'menunggu', 403, 'Pengaduan yang sudah diproses tidak dapat diubah.');

        return view('masyarakat.pengaduan.edit', compact('pengaduan'));
    }

    // Simpan perubahan pengaduan
    public function update(Request $request, Pengaduan $pengaduan)
    {
        abort_if($pengaduan->user_id !== Auth::id(), 403);
        abort_if($pengaduan->status !== 'menunggu', 403, 'Pengaduan yang sudah diproses tidak dapat diubah.');

        $request->validate([
            'isi_laporan' => ['required', 'string', 'min:10'],
            'foto'        => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:10240'],
        ]);

        $data = ['isi_laporan' => $request->isi_laporan];

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            Storage::disk('public')->delete($pengaduan->foto);
            $data['foto'] = $request->file('foto')->store('foto', 'public');
        }

        $pengaduan->update($data);

        return redirect()->route('masyarakat.dashboard')->with('success', 'Pengaduan berhasil diperbarui!');
    }

    // Hapus pengaduan (hanya jika masih "menunggu")
    public function destroy(Pengaduan $pengaduan)
    {
        abort_if($pengaduan->user_id !== Auth::id(), 403);
        abort_if($pengaduan->status !== 'menunggu', 403, 'Pengaduan yang sudah diproses tidak dapat dihapus.');

        Storage::disk('public')->delete($pengaduan->foto);
        $pengaduan->delete();

        return redirect()->route('masyarakat.dashboard')->with('success', 'Pengaduan berhasil dihapus.');
    }
}
