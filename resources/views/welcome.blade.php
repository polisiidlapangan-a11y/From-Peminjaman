@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="card border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <div class="card-body py-5">
                    <h1 class="display-4 fw-bold mb-4">
                        <i class="fas fa-box"></i> Sistem Peminjaman Barang Mahasiswa
                    </h1>
                    <p class="lead mb-4">
                        Platform digital untuk memudahkan proses peminjaman barang antara mahasiswa dan staff. 
                        Transparent, efisien, dan terintegrasi dengan notifikasi real-time.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('mahasiswa.peminjaman.create') }}" class="btn btn-success btn-lg">
                            <i class="fas fa-plus-circle"></i> Ajukan Peminjaman
                        </a>
                        <a href="{{ route('mahasiswa.peminjaman.index') }}" class="btn btn-info btn-lg">
                            <i class="fas fa-history"></i> Lihat Riwayat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="row mb-5">
        <h2 class="mb-4 fw-bold">
            <i class="fas fa-star"></i> Fitur Utama
        </h2>

        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-clipboard-list" style="font-size: 48px; color: #667eea;"></i>
                    </div>
                    <h5 class="card-title">Form Pengajuan</h5>
                    <p class="card-text">Ajukan peminjaman barang dengan mudah melalui form digital yang lengkap dan terstruktur.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-check-circle" style="font-size: 48px; color: #764ba2;"></i>
                    </div>
                    <h5 class="card-title">Verifikasi Staff</h5>
                    <p class="card-text">Staff dapat dengan mudah memverifikasi, menyetujui, atau menolak pengajuan peminjaman.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-bell" style="font-size: 48px; color: #f39c12;"></i>
                    </div>
                    <h5 class="card-title">Notifikasi Email</h5>
                    <p class="card-text">Mahasiswa menerima notifikasi real-time via email untuk setiap update status peminjaman.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-print" style="font-size: 48px; color: #27ae60;"></i>
                    </div>
                    <h5 class="card-title">Cetak Bukti</h5>
                    <p class="card-text">Cetak bukti peminjaman barang yang telah disetujui untuk arsip dan keperluan lainnya.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-history" style="font-size: 48px; color: #e74c3c;"></i>
                    </div>
                    <h5 class="card-title">Riwayat Lengkap</h5>
                    <p class="card-text">Pantau semua riwayat peminjaman Anda dengan status update yang jelas dan transparan.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-exchange-alt" style="font-size: 48px; color: #3498db;"></i>
                    </div>
                    <h5 class="card-title">Pengelolaan Return</h5>
                    <p class="card-text">Catat pengembalian barang dengan catatan kondisi untuk pengelolaan yang lebih baik.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- How to Use Section -->
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-question-circle"></i> Cara Menggunakan Sistem
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3">
                                <i class="fas fa-graduation-cap"></i> Untuk Mahasiswa
                            </h5>
                            <div class="timeline">
                                <div class="timeline-item mb-3">
                                    <span class="badge bg-primary rounded-pill me-2">1</span>
                                    <strong>Buka Form Peminjaman</strong>
                                    <p class="ms-4 text-muted small">Klik tombol "Form Peminjaman" di navigasi atas atau di halaman beranda ini.</p>
                                </div>
                                <div class="timeline-item mb-3">
                                    <span class="badge bg-primary rounded-pill me-2">2</span>
                                    <strong>Isi Data Pribadi</strong>
                                    <p class="ms-4 text-muted small">Masukkan NPM, nama, email, nomor HP, program studi, dan angkatan Anda.</p>
                                </div>
                                <div class="timeline-item mb-3">
                                    <span class="badge bg-primary rounded-pill me-2">3</span>
                                    <strong>Pilih Barang & Tanggal</strong>
                                    <p class="ms-4 text-muted small">Pilih barang yang ingin dipinjam, jumlah, dan tanggal pinjam-kembali yang diinginkan.</p>
                                </div>
                                <div class="timeline-item mb-3">
                                    <span class="badge bg-primary rounded-pill me-2">4</span>
                                    <strong>Kirim Pengajuan</strong>
                                    <p class="ms-4 text-muted small">Klik tombol "Ajukan Peminjaman". Pengajuan Anda akan dikirim ke staff untuk diverifikasi.</p>
                                </div>
                                <div class="timeline-item mb-3">
                                    <span class="badge bg-success rounded-pill me-2">5</span>
                                    <strong>Terima Notifikasi</strong>
                                    <p class="ms-4 text-muted small">Cek email Anda untuk notifikasi persetujuan atau penolakan dari staff.</p>
                                </div>
                                <div class="timeline-item">
                                    <span class="badge bg-success rounded-pill me-2">6</span>
                                    <strong>Cetak & Ambil Barang</strong>
                                    <p class="ms-4 text-muted small">Jika disetujui, cetak bukti peminjaman dan ambil barang di staff.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h5 class="mb-3">
                                <i class="fas fa-user-tie"></i> Untuk Staff/Admin
                            </h5>
                            <div class="timeline">
                                <div class="timeline-item mb-3">
                                    <span class="badge bg-danger rounded-pill me-2">1</span>
                                    <strong>Buka Dashboard Verifikasi</strong>
                                    <p class="ms-4 text-muted small">Klik "Verifikasi (Staff)" di navigasi atas untuk melihat semua pengajuan.</p>
                                </div>
                                <div class="timeline-item mb-3">
                                    <span class="badge bg-danger rounded-pill me-2">2</span>
                                    <strong>Review Pengajuan</strong>
                                    <p class="ms-4 text-muted small">Lihat detail pengajuan dengan mengklik tombol "Detail" untuk informasi lengkap.</p>
                                </div>
                                <div class="timeline-item mb-3">
                                    <span class="badge bg-danger rounded-pill me-2">3</span>
                                    <strong>Setujui atau Tolak</strong>
                                    <p class="ms-4 text-muted small">Klik "Acc" untuk menyetujui atau "Tolak" untuk menolak dengan alasan yang jelas.</p>
                                </div>
                                <div class="timeline-item mb-3">
                                    <span class="badge bg-danger rounded-pill me-2">4</span>
                                    <strong>Notifikasi Terkirim Otomatis</strong>
                                    <p class="ms-4 text-muted small">Sistem akan mengirimkan email notifikasi ke mahasiswa secara otomatis.</p>
                                </div>
                                <div class="timeline-item mb-3">
                                    <span class="badge bg-warning rounded-pill me-2">5</span>
                                    <strong>Terima Barang</strong>
                                    <p class="ms-4 text-muted small">Saat mahasiswa mengambil barang, catat penerimaannya.</p>
                                </div>
                                <div class="timeline-item">
                                    <span class="badge bg-warning rounded-pill me-2">6</span>
                                    <strong>Catat Pengembalian</strong>
                                    <p class="ms-4 text-muted small">Saat barang dikembalikan, klik "Kembali" dan catat kondisi barangnya.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Access Section -->
    <div class="row mb-5">
        <div class="col-md-12">
            <h3 class="mb-4 fw-bold">
                <i class="fas fa-rocket"></i> Akses Cepat
            </h3>
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="{{ route('mahasiswa.peminjaman.create') }}" class="btn btn-primary w-100 py-3 text-start">
                        <i class="fas fa-plus-circle fa-lg mb-2 d-block"></i>
                        <strong>Buat Pengajuan</strong>
                        <small class="d-block text-white-50">Form peminjaman baru</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('mahasiswa.peminjaman.index') }}" class="btn btn-info w-100 py-3 text-start">
                        <i class="fas fa-list fa-lg mb-2 d-block"></i>
                        <strong>Riwayat Peminjaman</strong>
                        <small class="d-block text-white-50">Lihat status peminjaman</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('staff.dashboard') }}" class="btn btn-danger w-100 py-3 text-start">
                        <i class="fas fa-tasks fa-lg mb-2 d-block"></i>
                        <strong>Verifikasi Peminjaman</strong>
                        <small class="d-block text-white-50">Dashboard staff/admin</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-success w-100 py-3 text-start" data-bs-toggle="modal" data-bs-target="#guideModal">
                        <i class="fas fa-info-circle fa-lg mb-2 d-block"></i>
                        <strong>Panduan Sistem</strong>
                        <small class="d-block text-white-50">Lihat panduan lengkap</small>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Legend -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-tags"></i> Penjelasan Status Peminjaman
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <span class="badge bg-warning text-dark me-2">⏳ Menunggu</span>
                                <small>Pengajuan sudah dikirim dan menunggu verifikasi dari staff.</small>
                            </div>
                            <div class="mb-3">
                                <span class="badge bg-success me-2">✓ Disetujui</span>
                                <small>Pengajuan telah disetujui oleh staff. Mahasiswa dapat mengambil barang.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <span class="badge bg-danger me-2">✗ Ditolak</span>
                                <small>Pengajuan ditolak oleh staff. Cek alasan penolakan di detail peminjaman.</small>
                            </div>
                            <div class="mb-3">
                                <span class="badge bg-secondary me-2">↩ Dikembalikan</span>
                                <small>Barang telah dikembalikan dan proses peminjaman selesai.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .timeline-item {
        position: relative;
        padding-left: 10px;
    }
    
    .timeline-item::before {
        content: '';
        position: absolute;
        left: 18px;
        top: 30px;
        width: 2px;
        height: 50px;
        background-color: #dee2e6;
    }
    
    .timeline-item:last-child::before {
        display: none;
    }
    
    .btn {
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }
</style>

<!-- Guide Modal -->
<div class="modal fade" id="guideModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Panduan Singkat Sistem</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h6 class="fw-bold mb-3">Tata Cara Pengajuan Peminjaman:</h6>
                <ol>
                    <li>Klik menu "Form Peminjaman" di navigasi atas</li>
                    <li>Isi semua data pribadi (NPM, nama, email, nomor HP, prodi, angkatan)</li>
                    <li>Pilih barang yang ingin dipinjam</li>
                    <li>Tentukan jumlah barang dan tanggal pinjam-kembali</li>
                    <li>Tambahkan catatan jika diperlukan (opsional)</li>
                    <li>Klik tombol "Ajukan Peminjaman"</li>
                    <li>Tunggu notifikasi di email Anda</li>
                </ol>
                <hr>
                <h6 class="fw-bold mb-3">Untuk Staff/Admin:</h6>
                <ol>
                    <li>Buka menu "Verifikasi (Staff)" untuk melihat daftar pengajuan</li>
                    <li>Klik "Detail" untuk melihat informasi lengkap pengajuan</li>
                    <li>Klik "Acc" jika menyetujui atau "Tolak" jika menolak</li>
                    <li>Sistem akan mengirim email notifikasi ke mahasiswa secara otomatis</li>
                    <li>Saat barang dikembalikan, klik "Kembali" untuk mencatat pengembalian</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
