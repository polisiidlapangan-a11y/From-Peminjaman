<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class StaffDashboardController extends Controller
{
    public function dashboard()
    {
        abort_unless(auth()->user()->isStaff() || auth()->user()->isAdmin(), 403);
        
        $peminjamanList = Peminjaman::with(['mahasiswa', 'barang'])->get();
        $total_pending = $peminjamanList->where('status', 'pending')->count();
        $total_approved = $peminjamanList->where('status', 'approved')->count();
        $total_rejected = $peminjamanList->where('status', 'rejected')->count();
        $total_returned = $peminjamanList->where('status', 'returned')->count();
        
        return view('dashboard.staff', compact(
            'peminjamanList',
            'total_pending',
            'total_approved',
            'total_rejected',
            'total_returned'
        ));
    }
}
