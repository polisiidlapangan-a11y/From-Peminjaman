@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row mb-4">
        <div class="col">
            <h2>Dashboard Mahasiswa</h2>
            <p class="text-muted">Selamat datang, {{ auth()->user()->name }}!</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title">Total Peminjaman</h6>
                    <h3>{{ $total_peminjaman }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-title">Menunggu</h6>
                    <h3>{{ $peminjaman_pending }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title">Disetujui</h6>
                    <h3>{{ $peminjaman_approved }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6 class="card-title">Ditolak</h6>
                    <h3>{{ $peminjaman_rejected }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('mahasiswa.peminjaman.create') }}" class="btn btn-success btn-lg me-2">
                        <i class="fas fa-plus"></i> Ajukan Peminjaman Baru
                    </a>
                    <a href="{{ route('mahasiswa.peminjaman.index') }}" class="btn btn-info btn-lg">
                        <i class="fas fa-history"></i> Lihat Riwayat
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
