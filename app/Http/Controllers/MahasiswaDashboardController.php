<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Mahasiswa;
use App\Models\Barang;
use Illuminate\Http\Request;

class MahasiswaDashboardController extends Controller
{
    public function dashboard()
    {
        abort_unless(auth()->user()->isMahasiswa(), 403);
        
        // Get current user
        $user = auth()->user();
        
        // Get current user's mahasiswa record
        $userEmail = $user->email;
        $mahasiswa = Mahasiswa::where('email', $userEmail)->first();
        
        // Get peminjaman for current mahasiswa
        if ($mahasiswa) {
            $peminjaman = Peminjaman::where('mahasiswa_id', $mahasiswa->id)
                                    ->orderBy('created_at', 'desc')
                                    ->with(['barang'])
                                    ->get();
        } else {
            $peminjaman = collect();
        }
        
        // Get recent notifications
        $recentNotifications = $user->notifications()
                                    ->where('type', 'like', '%PeminjamanApproved%')
                                    ->orWhere('type', 'like', '%PeminjamanRejected%')
                                    ->orderBy('created_at', 'desc')
                                    ->limit(5)
                                    ->get();
        
        // Get unread notifications count
        $unreadNotificationsCount = $user->unreadNotifications()
                                        ->where('type', 'like', '%Peminjaman%')
                                        ->count();
        
        $total_peminjaman = $peminjaman->count();
        $peminjaman_pending = $peminjaman->where('status', 'pending')->count();
        $peminjaman_approved = $peminjaman->where('status', 'approved')->count();
        $peminjaman_rejected = $peminjaman->where('status', 'rejected')->count();
        $peminjaman_returned = $peminjaman->where('status', 'returned')->count();
        
        return view('dashboard.mahasiswa', compact(
            'peminjaman',
            'total_peminjaman',
            'peminjaman_pending',
            'peminjaman_approved',
            'peminjaman_rejected',
            'peminjaman_returned',
            'mahasiswa',
            'recentNotifications',
            'unreadNotificationsCount'
        ));
    }
}
