<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function dashboard()
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        
        $total_barang = Barang::count();
        $total_peminjaman = Peminjaman::count();
        $total_pending = Peminjaman::where('status', 'pending')->count();
        
        $barangList = Barang::paginate(10);
        
        return view('dashboard.admin', compact(
            'total_barang',
            'total_peminjaman',
            'total_pending',
            'barangList'
        ));
    }
    
    // CRUD Barang
    public function indexBarang()
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $barang = Barang::paginate(10);
        return view('admin.barang.index', compact('barang'));
    }
    
    public function createBarang()
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        return view('admin.barang.create');
    }
    
    public function storeBarang(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);
        
        Barang::create($validated);
        
        return redirect()->route('admin.barang.index')
                        ->with('success', 'Barang berhasil ditambahkan!');
    }
    
    public function editBarang(Barang $barang)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        return view('admin.barang.edit', compact('barang'));
    }
    
    public function updateBarang(Request $request, Barang $barang)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);
        
        $barang->update($validated);
        
        return redirect()->route('admin.barang.index')
                        ->with('success', 'Barang berhasil diperbarui!');
    }
    
    public function destroyBarang(Barang $barang)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        
        $barang->delete();
        
        return redirect()->route('admin.barang.index')
                        ->with('success', 'Barang berhasil dihapus!');
    }
}
