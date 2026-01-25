@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row mb-4">
        <div class="col">
            <h2>Dashboard Staff Approval</h2>
            <p class="text-muted">Kelola peminjaman barang mahasiswa</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-title">Menunggu</h6>
                    <h3>{{ $total_pending }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title">Disetujui</h6>
                    <h3>{{ $total_approved }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6 class="card-title">Ditolak</h6>
                    <h3>{{ $total_rejected }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title">Dikembalikan</h6>
                    <h3>{{ $total_returned }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Peminjaman Table -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Daftar Peminjaman</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Tgl Peminjaman</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peminjamanList as $peminjaman)
                        <tr>
                            <td>
                                {{ $peminjaman->mahasiswa->nama ?? 'N/A' }}
                                <br>
                                <small class="text-muted">{{ $peminjaman->mahasiswa->user->email ?? 'N/A' }}</small>
                            </td>
                            <td>{{ $peminjaman->barang->nama_barang ?? 'N/A' }}</td>
                            <td>{{ $peminjaman->jumlah }}</td>
                            <td>{{ $peminjaman->tanggal_pinjam?->format('d M Y') ?? 'N/A' }}</td>
                            <td>
                                @if ($peminjaman->status === 'pending')
                                    <span class="badge bg-warning">Menunggu</span>
                                @elseif ($peminjaman->status === 'approved')
                                    <span class="badge bg-success">Disetujui</span>
                                @elseif ($peminjaman->status === 'rejected')
                                    <span class="badge bg-danger">Ditolak</span>
                                @else
                                    <span class="badge bg-info">Dikembalikan</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('staff.peminjaman.show', $peminjaman) }}" class="btn btn-sm btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if ($peminjaman->status === 'pending')
                                    <form action="{{ route('staff.peminjaman.approve', $peminjaman) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Setujui">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('staff.peminjaman.reject', $peminjaman) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" title="Tolak">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                @elseif ($peminjaman->status === 'approved')
                                    <form action="{{ route('staff.peminjaman.returned', $peminjaman) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-info" title="Tandai Dikembalikan">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Tidak ada peminjaman
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
