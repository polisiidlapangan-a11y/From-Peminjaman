@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Detail Peminjaman - Verifikasi</h4>
                    <a href="{{ route('staff.dashboard') }}" class="btn btn-sm btn-light">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="card-body">
                    <div class="alert alert-info" role="alert">
                        <strong>Status:</strong> 
                        @if($peminjaman->status == 'pending')
                            <span class="badge bg-warning text-dark">⏳ Menunggu Persetujuan</span>
                        @elseif($peminjaman->status == 'approved')
                            <span class="badge bg-success">✓ Disetujui</span>
                        @elseif($peminjaman->status == 'rejected')
                            <span class="badge bg-danger">✗ Ditolak</span>
                        @elseif($peminjaman->status == 'returned')
                            <span class="badge bg-secondary">↩ Dikembalikan</span>
                        @endif
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted text-uppercase mb-3">📋 Data Mahasiswa</h6>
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
                                    <td><a href="mailto:{{ $peminjaman->mahasiswa->email }}">{{ $peminjaman->mahasiswa->email }}</a></td>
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
                            <h6 class="text-muted text-uppercase mb-3">📦 Detail Barang</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td><strong>Nama Barang</strong></td>
                                    <td>{{ $peminjaman->barang->nama_barang }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Deskripsi</strong></td>
                                    <td>{{ $peminjaman->barang->deskripsi ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Stok Tersedia</strong></td>
                                    <td>
                                        <span class="badge bg-info">{{ $peminjaman->barang->stok }} unit</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Jumlah Dipinjam</strong></td>
                                    <td>{{ $peminjaman->jumlah }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Stok Setelah</strong></td>
                                    <td>
                                        <span class="badge bg-warning">{{ $peminjaman->barang->stok - $peminjaman->jumlah }} unit</span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <h6 class="text-muted text-uppercase mb-3">📅 Jadwal Peminjaman</h6>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td style="width: 30%;"><strong>Tanggal Pengajuan</strong></td>
                            <td>{{ $peminjaman->created_at->format('d-m-Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Pinjam</strong></td>
                            <td>{{ $peminjaman->tanggal_pinjam?->format('d-m-Y') ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Estimasi Tanggal Kembali</strong></td>
                            <td>{{ $peminjaman->tanggal_kembali_estimasi?->format('d-m-Y') ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Durasi Peminjaman</strong></td>
                            <td>{{ $peminjaman->tanggal_pinjam && $peminjaman->tanggal_kembali_estimasi ? $peminjaman->tanggal_pinjam->diffInDays($peminjaman->tanggal_kembali_estimasi) . ' hari' : 'N/A' }}</td>
                        </tr>
                        @if($peminjaman->tanggal_kembali_aktual)
                        <tr>
                            <td><strong>Tanggal Kembali Aktual</strong></td>
                            <td>{{ $peminjaman->tanggal_kembali_aktual?->format('d-m-Y') ?? 'N/A' }}</td>
                        </tr>
                        @endif
                    </table>

                    @if($peminjaman->catatan)
                    <hr>
                    <h6 class="text-muted text-uppercase mb-3">💬 Catatan Mahasiswa</h6>
                    <div class="alert alert-secondary" role="alert">
                        {{ $peminjaman->catatan }}
                    </div>
                    @endif

                    @if($peminjaman->status == 'rejected' && $peminjaman->alasan_penolakan)
                    <hr>
                    <h6 class="text-muted text-uppercase mb-3">❌ Alasan Penolakan</h6>
                    <div class="alert alert-danger" role="alert">
                        {{ $peminjaman->alasan_penolakan }}
                    </div>
                    @endif

                    <hr class="my-4">

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        @if($peminjaman->status == 'pending')
                            <button class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#approveModalFull">
                                <i class="fas fa-check-circle"></i> Setujui Peminjaman
                            </button>
                            <button class="btn btn-danger btn-lg" data-bs-toggle="modal" data-bs-target="#rejectModalFull">
                                <i class="fas fa-times-circle"></i> Tolak Peminjaman
                            </button>
                        @elseif($peminjaman->status == 'approved')
                            <button class="btn btn-warning btn-lg" data-bs-toggle="modal" data-bs-target="#returnModalFull">
                                <i class="fas fa-undo"></i> Catat Pengembalian
                            </button>
                        @endif
                        <a href="{{ route('staff.dashboard') }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-list"></i> Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Approve -->
<div class="modal fade" id="approveModalFull" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Setujui Peminjaman Barang</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('staff.peminjaman.approve', $peminjaman->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>Perhatian:</strong> Setelah disetujui, notifikasi akan dikirim ke email mahasiswa.
                    </div>
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Mahasiswa</strong></td>
                            <td>{{ $peminjaman->mahasiswa->nama }}</td>
                        </tr>
                        <tr>
                            <td><strong>Barang</strong></td>
                            <td>{{ $peminjaman->barang->nama_barang }}</td>
                        </tr>
                        <tr>
                            <td><strong>Jumlah</strong></td>
                            <td>{{ $peminjaman->jumlah }}</td>
                        </tr>
                    </table>
                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan Tambahan (Opsional)</label>
                        <textarea class="form-control" name="catatan" rows="4" placeholder="Misalnya: Barang sudah disiapkan di ruang..." value="{{ $peminjaman->catatan }}"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-check"></i> Ya, Setujui & Kirim Notifikasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Reject -->
<div class="modal fade" id="rejectModalFull" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Tolak Peminjaman Barang</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('staff.peminjaman.reject', $peminjaman->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <strong>Perhatian:</strong> Setelah ditolak, notifikasi akan dikirim ke email mahasiswa dengan alasan penolakan.
                    </div>
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Mahasiswa</strong></td>
                            <td>{{ $peminjaman->mahasiswa->nama }}</td>
                        </tr>
                        <tr>
                            <td><strong>Barang</strong></td>
                            <td>{{ $peminjaman->barang->nama_barang }}</td>
                        </tr>
                        <tr>
                            <td><strong>Jumlah</strong></td>
                            <td>{{ $peminjaman->jumlah }}</td>
                        </tr>
                    </table>
                    <div class="mb-3">
                        <label for="alasan_penolakan" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="alasan_penolakan" rows="4" placeholder="Misalnya: Stok barang tidak mencukupi, atau alasan lainnya..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-lg">
                        <i class="fas fa-times"></i> Ya, Tolak & Kirim Notifikasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Return -->
<div class="modal fade" id="returnModalFull" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Catat Pengembalian Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('staff.peminjaman.returned', $peminjaman->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Mahasiswa</strong></td>
                            <td>{{ $peminjaman->mahasiswa->nama }}</td>
                        </tr>
                        <tr>
                            <td><strong>Barang</strong></td>
                            <td>{{ $peminjaman->barang->nama_barang }}</td>
                        </tr>
                        <tr>
                            <td><strong>Jumlah</strong></td>
                            <td>{{ $peminjaman->jumlah }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Pinjam</strong></td>
                            <td>{{ $peminjaman->tanggal_pinjam?->format('d-m-Y') ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Est. Tanggal Kembali</strong></td>
                            <td>{{ $peminjaman->tanggal_kembali_estimasi?->format('d-m-Y') ?? 'N/A' }}</td>
                        </tr>
                    </table>
                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan Kondisi Barang (Opsional)</label>
                        <textarea class="form-control" name="catatan" rows="4" placeholder="Catat kondisi barang saat dikembalikan, apakah ada kerusakan atau tidak..." value="{{ $peminjaman->catatan }}"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning btn-lg">
                        <i class="fas fa-check"></i> Catat Pengembalian
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
