@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <h2><i class="fas fa-tachometer-alt"></i> Dashboard Mahasiswa</h2>
            <p class="text-muted">Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Kelola peminjaman barang Anda.</p>
        </div>
    </div>

    <!-- Notifications Section -->
    @if($recentNotifications->count() > 0)
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-bell"></i> Notifikasi Terbaru
                            @if($unreadNotificationsCount > 0)
                                <span class="badge bg-danger ms-2">{{ $unreadNotificationsCount }}</span>
                            @endif
                        </h5>
                    </div>
                </div>
                <div class="card-body p-0">
                    @foreach($recentNotifications as $notification)
                        @php
                            $data = $notification->data;
                            $isApproved = strpos($notification->type, 'PeminjamanApproved') !== false;
                            $isUnread = is_null($notification->read_at);
                        @endphp
                        <div class="alert mb-2 {{ $isApproved ? 'alert-success' : 'alert-danger' }} {{ $isUnread ? 'border-left border-5' : '' }} m-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="alert-heading mb-2">
                                        @if($isApproved)
                                            <i class="fas fa-check-circle"></i> Peminjaman Disetujui!
                                        @else
                                            <i class="fas fa-times-circle"></i> Peminjaman Ditolak
                                        @endif
                                        @if($isUnread)
                                            <span class="badge bg-info ms-2">Baru</span>
                                        @endif
                                    </h6>

                                    <p class="mb-2">
                                        <strong>Barang:</strong> {{ $data['barang'] ?? 'N/A' }}<br>
                                        <strong>Jumlah:</strong> {{ $data['jumlah'] ?? 'N/A' }} unit
                                    </p>

                                    @if($isApproved)
                                        <div class="alert alert-info alert-sm mb-2 py-2 px-3" style="font-size: 13px;">
                                            <i class="fas fa-info-circle"></i> 
                                            Peminjaman Anda telah disetujui! Anda dapat mengambil barang sesuai jadwal yang telah ditentukan.
                                        </div>
                                    @else
                                        <div class="alert alert-warning alert-sm mb-2 py-2 px-3" style="font-size: 13px;">
                                            <strong>Alasan Penolakan:</strong> {{ $data['alasan'] ?? 'Tidak ada keterangan' }}
                                        </div>
                                    @endif

                                    <small class="text-muted">
                                        <i class="fas fa-clock"></i> 
                                        {{ $notification->created_at->diffForHumans() }}
                                    </small>
                                </div>

                                <div class="ms-3">
                                    <a href="{{ route('mahasiswa.peminjaman.show', $data['peminjaman_id'] ?? '#') }}" 
                                       class="btn btn-sm {{ $isApproved ? 'btn-success' : 'btn-danger' }}">
                                        <i class="fas fa-eye"></i> Lihat Detail
                                    </a>
                                    @if($isUnread)
                                        <form action="{{ route('notifications.mark-as-read', $notification->id) }}" 
                                              method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-secondary" title="Tandai sebagai sudah dibaca">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3 mb-md-0">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase mb-2">Total</h6>
                            <h3 class="mb-0">{{ $total_peminjaman }}</h3>
                        </div>
                        <div>
                            <i class="fas fa-box fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3 mb-md-0">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body bg-warning text-dark">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase mb-2">Menunggu</h6>
                            <h3 class="mb-0">{{ $peminjaman_pending }}</h3>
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
                            <h3 class="mb-0">{{ $peminjaman_approved }}</h3>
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
                            <h3 class="mb-0">{{ $peminjaman_rejected }}</h3>
                        </div>
                        <div>
                            <i class="fas fa-times-circle fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-lightning-bolt"></i> Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('mahasiswa.peminjaman.create') }}" class="btn btn-success btn-lg me-2">
                        <i class="fas fa-plus-circle"></i> Ajukan Peminjaman Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Peminjaman List -->
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-list"></i> Riwayat Peminjaman Saya</h5>
                </div>

                <div class="card-body">
                    @if($peminjaman->isEmpty())
                        <div class="alert alert-info text-center" role="alert">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <h5>Belum Ada Peminjaman</h5>
                            <p class="mb-0">Anda belum melakukan peminjaman barang apapun.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Nama Barang</th>
                                        <th style="width: 8%;">Qty</th>
                                        <th style="width: 15%;">Tanggal Pinjam</th>
                                        <th style="width: 15%;">Estimasi Kembali</th>
                                        <th style="width: 12%;">Status</th>
                                        <th style="width: 25%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($peminjaman as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <strong>{{ $item->barang->nama_barang }}</strong>
                                                <br>
                                                <small class="text-muted">{{ Str::limit($item->barang->deskripsi ?? '-', 30) }}</small>
                                            </td>
                                            <td><span class="badge bg-info">{{ $item->jumlah }}</span></td>
                                            <td>{{ $item->tanggal_pinjam?->format('d M Y') ?? 'N/A' }}</td>
                                            <td>{{ $item->tanggal_kembali_estimasi?->format('d M Y') ?? 'N/A' }}</td>
                                            <td>
                                                @switch($item->status)
                                                    @case('pending')
                                                        <span class="badge bg-warning text-dark">
                                                            <i class="fas fa-hourglass-half"></i> Menunggu
                                                        </span>
                                                        @break
                                                    @case('approved')
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-check"></i> Disetujui
                                                        </span>
                                                        @break
                                                    @case('rejected')
                                                        <span class="badge bg-danger">
                                                            <i class="fas fa-times"></i> Ditolak
                                                        </span>
                                                        @break
                                                    @case('returned')
                                                        <span class="badge bg-secondary">
                                                            <i class="fas fa-undo"></i> Dikembalikan
                                                        </span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('mahasiswa.peminjaman.show', $item->id) }}" 
                                                       class="btn btn-info" title="Lihat Detail">
                                                        <i class="fas fa-eye"></i> Detail
                                                    </a>
                                                    @if ($item->status === 'approved' || $item->status === 'pending')
                                                        <a href="{{ route('mahasiswa.peminjaman.print', $item->id) }}" 
                                                           class="btn btn-secondary" title="Cetak" target="_blank">
                                                            <i class="fas fa-print"></i> Cetak
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5">
                                                <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                                <p class="text-muted">Tidak ada data peminjaman</p>
                                            </td>
                                        </tr>
                                    @endempty
                                </tbody>
                            </table>
                        </div>
                    @endif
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
    
    .card-body {
        border-radius: 8px;
    }

    .alert-sm {
        font-size: 12px;
        padding: 0.5rem 1rem;
    }

    .border-left {
        border-left: 5px solid !important;
    }

    .alert-success.border-left {
        border-left-color: #155724 !important;
    }

    .alert-danger.border-left {
        border-left-color: #721c24 !important;
    }
</style>
@endsection
