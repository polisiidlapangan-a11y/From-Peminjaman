<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Notifications\PeminjamanApproved;
use App\Notifications\PeminjamanRejected;
use Illuminate\Http\Request;

class PeminjamanApprovalController extends Controller
{
    // Lihat daftar peminjaman (untuk staff)
    public function index()
    {
        abort_unless(auth()->user()->isStaff() || auth()->user()->isAdmin(), 403);
        $peminjaman = Peminjaman::with(['mahasiswa', 'barang'])->get();
        return view('approval.index', compact('peminjaman'));
    }

    // Lihat detail peminjaman untuk approval
    public function show($id)
    {
        abort_unless(auth()->user()->isStaff() || auth()->user()->isAdmin(), 403);
        $peminjaman = Peminjaman::with(['mahasiswa', 'barang'])->findOrFail($id);
        return view('approval.show', compact('peminjaman'));
    }

    // Approve peminjaman
    public function approve(Request $request, $id)
    {
        abort_unless(auth()->user()->isStaff() || auth()->user()->isAdmin(), 403);
        $peminjaman = Peminjaman::findOrFail($id);
        
        $peminjaman->update([
            'status' => 'approved',
            'catatan' => $request->input('catatan') ?? $peminjaman->catatan,
        ]);

        // Kirim notifikasi ke mahasiswa
        $peminjaman->mahasiswa->notify(new PeminjamanApproved($peminjaman));

        return redirect()->route('staff.dashboard')
                        ->with('success', 'Peminjaman disetujui dan notifikasi terkirim!');
    }

    // Reject peminjaman
    public function reject(Request $request, $id)
    {
        abort_unless(auth()->user()->isStaff() || auth()->user()->isAdmin(), 403);
        $validated = $request->validate([
            'alasan_penolakan' => 'required|string|min:5',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);
        
        $peminjaman->update([
            'status' => 'rejected',
            'alasan_penolakan' => $validated['alasan_penolakan'],
        ]);

        // Kirim notifikasi ke mahasiswa
        $peminjaman->mahasiswa->notify(new PeminjamanRejected($peminjaman));

        return redirect()->route('staff.dashboard')
                        ->with('success', 'Peminjaman ditolak dan notifikasi terkirim!');
    }

    // Mark as returned
    public function markAsReturned(Request $request, $id)
    {
        abort_unless(auth()->user()->isStaff() || auth()->user()->isAdmin(), 403);
        $peminjaman = Peminjaman::findOrFail($id);
        
        $peminjaman->update([
            'status' => 'returned',
            'tanggal_kembali_aktual' => now()->toDateString(),
            'catatan' => $request->input('catatan') ?? $peminjaman->catatan,
        ]);

        return redirect()->route('staff.dashboard')
                        ->with('success', 'Status peminjaman diubah menjadi dikembalikan!');
    }
}
