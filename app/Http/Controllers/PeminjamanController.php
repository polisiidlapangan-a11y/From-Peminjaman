<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // Form peminjaman
    public function create()
    {
        abort_unless(auth()->user()->isMahasiswa(), 403);
        $barang = Barang::all();
        return view('peminjaman.form', compact('barang'));
    }

    // Simpan peminjaman baru
    public function store(Request $request)
    {
        abort_unless(auth()->user()->isMahasiswa(), 403);
        $validated = $request->validate([
            'npm' => 'required|string',
            'nama' => 'required|string',
            'email' => 'required|email',
            'no_hp' => 'required|string',
            'prodi' => 'required|string',
            'angkatan' => 'required|string',
            'barang_id' => 'required|exists:barang,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date|after:today',
            'tanggal_kembali_estimasi' => 'required|date|after:tanggal_pinjam',
            'catatan' => 'nullable|string',
        ]);

        // Cari atau buat mahasiswa
        $mahasiswa = Mahasiswa::firstOrCreate(
            ['npm' => $validated['npm']],
            [
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'],
                'prodi' => $validated['prodi'],
                'angkatan' => $validated['angkatan'],
            ]
        );

        // Buat peminjaman baru
        $peminjaman = Peminjaman::create([
            'mahasiswa_id' => $mahasiswa->id,
            'barang_id' => $validated['barang_id'],
            'jumlah' => $validated['jumlah'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_kembali_estimasi' => $validated['tanggal_kembali_estimasi'],
            'catatan' => $validated['catatan'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('mahasiswa.peminjaman.success')
                        ->with('success', 'Pengajuan peminjaman berhasil dikirim!');
    }

    // Halaman sukses
    public function success()
    {
        abort_unless(auth()->user()->isMahasiswa(), 403);
        return view('peminjaman.success');
    }

    // Lihat semua peminjaman mahasiswa (untuk mahasiswa)
    public function index()
    {
        abort_unless(auth()->user()->isMahasiswa(), 403);
        
        // Get current user's mahasiswa record
        $userEmail = auth()->user()->email;
        $mahasiswa = Mahasiswa::where('email', $userEmail)->first();
        
        if ($mahasiswa) {
            $peminjaman = Peminjaman::where('mahasiswa_id', $mahasiswa->id)
                                    ->orderBy('created_at', 'desc')
                                    ->with(['barang'])
                                    ->get();
        } else {
            $peminjaman = collect();
        }
        
        return view('peminjaman.index', compact('peminjaman'));
    }

    // Lihat detail peminjaman
    public function show($id)
    {
        abort_unless(auth()->user()->isMahasiswa(), 403);
        $peminjaman = Peminjaman::with(['mahasiswa', 'barang'])->findOrFail($id);
        
        // Verify ownership
        $userEmail = auth()->user()->email;
        abort_unless($peminjaman->mahasiswa->email === $userEmail, 403);
        
        return view('peminjaman.show', compact('peminjaman'));
    }

    // Cetak peminjaman
    public function print($id)
    {
        abort_unless(auth()->user()->isMahasiswa(), 403);
        $peminjaman = Peminjaman::with(['mahasiswa', 'barang'])->findOrFail($id);
        
        // Verify ownership
        $userEmail = auth()->user()->email;
        abort_unless($peminjaman->mahasiswa->email === $userEmail, 403);
        
        return view('peminjaman.print', compact('peminjaman'));
    }
}
