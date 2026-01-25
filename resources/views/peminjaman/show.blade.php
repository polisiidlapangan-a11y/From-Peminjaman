@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Detail Peminjaman Barang</h4>
                    <a href="{{ route('mahasiswa.peminjaman.index') }}" class="btn btn-sm btn-light">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Data Mahasiswa</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td><strong>Nama</strong></td>
                                    <td>{{ $peminjaman->mahasiswa->nama }}</td>
                                </tr>
                                <tr>
                                    <td><strong>NPM</strong></td>
                                    <td>{{ $peminjaman->mahasiswa->npm }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email</strong></td>
                                    <td>{{ $peminjaman->mahasiswa->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>No HP</strong></td>
                                    <td>{{ $peminjaman->mahasiswa->no_hp }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Prodi</strong></td>
                                    <td>{{ $peminjaman->mahasiswa->prodi }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Angkatan</strong></td>
                                    <td>{{ $peminjaman->mahasiswa->angkatan }}</td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h6 class="text-muted">Status Peminjaman</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td><strong>Status</strong></td>
                                    <td>
                                        @if($peminjaman->status == 'pending')
                                            <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                                        @elseif($peminjaman->status == 'approved')
                                            <span class="badge bg-success">Disetujui</span>
                                        @elseif($peminjaman->status == 'rejected')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @elseif($peminjaman->status == 'returned')
                                            <span class="badge bg-secondary">Dikembalikan</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Tanggal Pengajuan</strong></td>
                                    <td>{{ $peminjaman->created_at->format('d-m-Y H:i') }}</td>
                                </tr>
                                @if($peminjaman->status == 'rejected')
                                    <tr>
                                        <td><strong>Alasan Penolakan</strong></td>
                                        <td><span class="text-danger">{{ $peminjaman->alasan_penolakan }}</span></td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <hr>

                    <h6 class="text-muted">Detail Barang Peminjaman</h6>
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Nama Barang</strong></td>
                            <td>{{ $peminjaman->barang->nama_barang }}</td>
                        </tr>
                        <tr>
                            <td><strong>Deskripsi</strong></td>
                            <td>{{ $peminjaman->barang->deskripsi ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Jumlah Pinjam</strong></td>
                            <td>{{ $peminjaman->jumlah }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Pinjam</strong></td>
                            <td>{{ $peminjaman->tanggal_pinjam?->format('d-m-Y') ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Kembali (Estimasi)</strong></td>
                            <td>{{ $peminjaman->tanggal_kembali_estimasi?->format('d-m-Y') ?? 'N/A' }}</td>
                        </tr>
                        @if($peminjaman->tanggal_kembali_aktual)
                            <tr>
                                <td><strong>Tanggal Kembali (Aktual)</strong></td>
                                <td>{{ $peminjaman->tanggal_kembali_aktual?->format('d-m-Y') ?? 'N/A' }}</td>
                            </tr>
                        @endif
                    </table>

                    @if($peminjaman->catatan)
                        <hr>
                        <h6 class="text-muted">Catatan</h6>
                        <p>{{ $peminjaman->catatan }}</p>
                    @endif

                    <hr>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        @if($peminjaman->status == 'approved')
                            <a href="{{ route('mahasiswa.peminjaman.print', $peminjaman->id) }}" class="btn btn-secondary">
                                <i class="fas fa-print"></i> Cetak
                            </a>
                        @endif
                        <a href="{{ route('mahasiswa.peminjaman.index') }}" class="btn btn-primary">
                            <i class="fas fa-list"></i> Lihat Semua Peminjaman
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
