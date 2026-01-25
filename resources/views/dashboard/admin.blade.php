@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row mb-4">
        <div class="col">
            <h2>Admin Dashboard</h2>
            <p class="text-muted">Kelola sistem peminjaman barang</p>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title">Total Barang</h6>
                    <h3>{{ $total_barang }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title">Total Peminjaman</h6>
                    <h3>{{ $total_peminjaman }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-title">Menunggu Approval</h6>
                    <h3>{{ $total_pending }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Barang Management Section -->
    <div class="card">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Manajemen Barang</h5>
            <a href="{{ route('admin.barang.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Tambah Barang
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama Barang</th>
                        <th>Stok</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangList as $barang)
                        <tr>
                            <td>#{{ $barang->id }}</td>
                            <td><strong>{{ $barang->nama_barang }}</strong></td>
                            <td>
                                @if ($barang->stok > 0)
                                    <span class="badge bg-success">{{ $barang->stok }}</span>
                                @else
                                    <span class="badge bg-danger">Habis</span>
                                @endif
                            </td>
                            <td>{{ Str::limit($barang->deskripsi, 50) }}</td>
                            <td>
                                <a href="{{ route('admin.barang.edit', $barang) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.barang.destroy', $barang) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Belum ada barang
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($barangList->hasPages())
            <div class="card-footer">
                {{ $barangList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
