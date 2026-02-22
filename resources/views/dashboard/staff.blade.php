@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <h2><i class="fas fa-tasks"></i> Dashboard Verifikasi Peminjaman</h2>
            <p class="text-muted">Kelola dan verifikasi pengajuan peminjaman mahasiswa</p>
        </div>
    </div>

    <!-- Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3 mb-md-0">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body bg-warning text-dark">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase mb-2">Menunggu</h6>
                            <h3 class="mb-0">{{ $total_pending }}</h3>
                        </div>
                        <div>
                            <i class="fas fa-hourglass-half fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3 mb-md-0">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body bg-success text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase mb-2">Disetujui</h6>
                            <h3 class="mb-0">{{ $total_approved }}</h3>
                        </div>
                        <div>
                            <i class="fas fa-check-circle fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3 mb-md-0">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body bg-danger text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase mb-2">Ditolak</h6>
                            <h3 class="mb-0">{{ $total_rejected }}</h3>
                        </div>
                        <div>
                            <i class="fas fa-times-circle fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3 mb-md-0">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body bg-info text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase mb-2">Dikembalikan</h6>
                            <h3 class="mb-0">{{ $total_returned }}</h3>
                        </div>
                        <div>
                            <i class="fas fa-undo fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-dark">
            <ul class="nav nav-tabs nav-fill card-header-tabs" id="peminjamanTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" 
                            type="button" role="tab" aria-controls="pending" aria-selected="true">
                        <i class="fas fa-hourglass-half"></i> Menunggu ({{ $total_pending }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="approved-tab" data-bs-toggle="tab" data-bs-target="#approved" 
                            type="button" role="tab" aria-controls="approved" aria-selected="false">
                        <i class="fas fa-check"></i> Disetujui ({{ $total_approved }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="rejected-tab" data-bs-toggle="tab" data-bs-target="#rejected" 
                            type="button" role="tab" aria-controls="rejected" aria-selected="false">
                        <i class="fas fa-times"></i> Ditolak ({{ $total_rejected }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="returned-tab" data-bs-toggle="tab" data-bs-target="#returned" 
                            type="button" role="tab" aria-controls="returned" aria-selected="false">
                        <i class="fas fa-undo"></i> Dikembalikan ({{ $total_returned }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" 
                            type="button" role="tab" aria-controls="all" aria-selected="false">
                        <i class="fas fa-list"></i> Semua
                    </button>
                </li>
            </ul>
        </div>

        <!-- Tab Content -->
        <div class="tab-content" id="peminjamanTabsContent">
            <!-- Pending Tab -->
            <div class="tab-pane fade show active" id="pending" role="tabpanel" aria-labelledby="pending-tab">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 18%;">Mahasiswa</th>
                                <th style="width: 20%;">Barang</th>
                                <th style="width: 8%;">Qty</th>
                                <th style="width: 12%;">Tanggal Pinjam</th>
                                <th style="width: 20%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($peminjamanList->where('status', 'pending') as $peminjaman)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $peminjaman->mahasiswa->nama ?? 'N/A' }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $peminjaman->mahasiswa->npm ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $peminjaman->barang->nama_barang ?? 'N/A' }}</strong>
                                        <br>
                                        <small class="text-muted">Stok: {{ $peminjaman->barang->stok ?? 'N/A' }}</small>
                                    </td>
                                    <td><span class="badge bg-info">{{ $peminjaman->jumlah }}</span></td>
                                    <td>{{ $peminjaman->tanggal_pinjam?->format('d M Y') ?? 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('staff.peminjaman.show', $peminjaman) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">Tidak ada peminjaman yang menunggu verifikasi</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Approved Tab -->
            <div class="tab-pane fade" id="approved" role="tabpanel" aria-labelledby="approved-tab">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 18%;">Mahasiswa</th>
                                <th style="width: 20%;">Barang</th>
                                <th style="width: 8%;">Qty</th>
                                <th style="width: 12%;">Tanggal Pinjam</th>
                                <th style="width: 20%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($peminjamanList->where('status', 'approved') as $peminjaman)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $peminjaman->mahasiswa->nama ?? 'N/A' }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $peminjaman->mahasiswa->npm ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $peminjaman->barang->nama_barang ?? 'N/A' }}</strong>
                                        <br>
                                        <small class="text-muted">Stok: {{ $peminjaman->barang->stok ?? 'N/A' }}</small>
                                    </td>
                                    <td><span class="badge bg-success">{{ $peminjaman->jumlah }}</span></td>
                                    <td>{{ $peminjaman->tanggal_pinjam?->format('d M Y') ?? 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('staff.peminjaman.show', $peminjaman) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">Tidak ada peminjaman yang disetujui</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Rejected Tab -->
            <div class="tab-pane fade" id="rejected" role="tabpanel" aria-labelledby="rejected-tab">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 18%;">Mahasiswa</th>
                                <th style="width: 20%;">Barang</th>
                                <th style="width: 12%;">Alasan Penolakan</th>
                                <th style="width: 20%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($peminjamanList->where('status', 'rejected') as $peminjaman)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $peminjaman->mahasiswa->nama ?? 'N/A' }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $peminjaman->mahasiswa->npm ?? 'N/A' }}</small>
                                    </td>
                                    <td>{{ $peminjaman->barang->nama_barang ?? 'N/A' }}</td>
                                    <td>
                                        <small>{{ Str::limit($peminjaman->alasan_penolakan ?? '-', 40) }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('staff.peminjaman.show', $peminjaman) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">Tidak ada peminjaman yang ditolak</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Returned Tab -->
            <div class="tab-pane fade" id="returned" role="tabpanel" aria-labelledby="returned-tab">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 18%;">Mahasiswa</th>
                                <th style="width: 20%;">Barang</th>
                                <th style="width: 12%;">Tanggal Pinjam</th>
                                <th style="width: 12%;">Tanggal Kembali</th>
                                <th style="width: 15%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($peminjamanList->where('status', 'returned') as $peminjaman)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $peminjaman->mahasiswa->nama ?? 'N/A' }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $peminjaman->mahasiswa->npm ?? 'N/A' }}</small>
                                    </td>
                                    <td>{{ $peminjaman->barang->nama_barang ?? 'N/A' }}</td>
                                    <td>{{ $peminjaman->tanggal_pinjam?->format('d M Y') ?? 'N/A' }}</td>
                                    <td>{{ $peminjaman->tanggal_kembali_aktual?->format('d M Y') ?? 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('staff.peminjaman.show', $peminjaman) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">Tidak ada peminjaman yang dikembalikan</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- All Tab -->
            <div class="tab-pane fade" id="all" role="tabpanel" aria-labelledby="all-tab">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 15%;">Mahasiswa</th>
                                <th style="width: 18%;">Barang</th>
                                <th style="width: 7%;">Qty</th>
                                <th style="width: 10%;">Tanggal</th>
                                <th style="width: 12%;">Status</th>
                                <th style="width: 15%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($peminjamanList as $peminjaman)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $peminjaman->mahasiswa->nama ?? 'N/A' }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $peminjaman->mahasiswa->npm ?? 'N/A' }}</small>
                                    </td>
                                    <td>{{ $peminjaman->barang->nama_barang ?? 'N/A' }}</td>
                                    <td>{{ $peminjaman->jumlah }}</td>
                                    <td>{{ $peminjaman->tanggal_pinjam?->format('d M Y') ?? 'N/A' }}</td>
                                    <td>
                                        @switch($peminjaman->status)
                                            @case('pending')
                                                <span class="badge bg-warning text-dark"><i class="fas fa-hourglass-half"></i> Menunggu</span>
                                                @break
                                            @case('approved')
                                                <span class="badge bg-success"><i class="fas fa-check"></i> Disetujui</span>
                                                @break
                                            @case('rejected')
                                                <span class="badge bg-danger"><i class="fas fa-times"></i> Ditolak</span>
                                                @break
                                            @case('returned')
                                                <span class="badge bg-secondary"><i class="fas fa-undo"></i> Dikembalikan</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        <a href="{{ route('staff.peminjaman.show', $peminjaman) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">Tidak ada data peminjaman</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 8px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    
    .nav-link {
        color: white;
        border-bottom: 3px solid transparent;
    }
    
    .nav-link:hover {
        color: rgba(255,255,255,0.8);
    }
    
    .nav-link.active {
        color: white;
        border-bottom-color: #0d6efd;
        background-color: transparent;
    }
</style>
@endsection
