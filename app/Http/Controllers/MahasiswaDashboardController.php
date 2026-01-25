<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;

class MahasiswaDashboardController extends Controller
{
    public function dashboard()
    {
        abort_unless(auth()->user()->isMahasiswa(), 403);
        
        $peminjaman = Peminjaman::all();
        $total_peminjaman = $peminjaman->count();
        $peminjaman_pending = $peminjaman->where('status', 'pending')->count();
        $peminjaman_approved = $peminjaman->where('status', 'approved')->count();
        $peminjaman_rejected = $peminjaman->where('status', 'rejected')->count();
        
        return view('dashboard.mahasiswa', compact(
            'total_peminjaman',
            'peminjaman_pending',
            'peminjaman_approved',
            'peminjaman_rejected'
        ));
    }
}
