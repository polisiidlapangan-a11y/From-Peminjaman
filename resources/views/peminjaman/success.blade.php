@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-lg">
                <div class="card-body py-5 px-5 text-center">
                    <!-- Success Icon -->
                    <div class="mb-4">
                        <div style="display: inline-block; width: 80px; height: 80px; background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-check-circle text-success" style="font-size: 50px;"></i>
                        </div>
                    </div>

                    <!-- Title -->
                    <h2 class="card-title mb-3 h3" style="color: #155724; font-weight: 700;">
                        Pengajuan Berhasil Dikirim!
                    </h2>

                    <!-- Message -->
                    <p class="card-text text-muted mb-4" style="font-size: 15px; line-height: 1.6;">
                        Terima kasih telah mengajukan peminjaman barang. Pengajuan Anda telah berhasil dikirim ke sistem dan sedang menunggu verifikasi dari staff pengelola barang.
                    </p>

                    <!-- Info Boxes -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="alert alert-info border-0" role="alert" style="background: #d1ecf1; border-left: 4px solid #17a2b8;">
                                <h6 class="mb-2" style="color: #0c5460;">📧 Notifikasi</h6>
                                <small class="text-muted">Anda akan menerima email ketika pengajuan Anda disetujui atau ditolak</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="alert alert-warning border-0" role="alert" style="background: #fff3cd; border-left: 4px solid #ffc107;">
                                <h6 class="mb-2" style="color: #856404;">⏳ Status</h6>
                                <small class="text-muted">Status pengajuan Anda masih dalam proses verifikasi</small>
                            </div>
                        </div>
                    </div>

                    <!-- Next Steps -->
                    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 25px; text-align: left;">
                        <h6 style="color: #333; margin-bottom: 15px; font-weight: 600;">
                            <i class="fas fa-tasks text-primary me-2"></i>Langkah Selanjutnya:
                        </h6>
                        <ol style="font-size: 13px; color: #666; line-height: 2; padding-left: 20px;">
                            <li>Tunggu verifikasi dari staff pengelola barang</li>
                            <li>Cek email Anda untuk notifikasi persetujuan atau penolakan</li>
                            <li>Jika disetujui, lihat riwayat peminjaman untuk mencetak bukti</li>
                            <li>Ambil barang pada tanggal dan jam yang telah ditentukan</li>
                        </ol>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-home"></i> Kembali ke Dashboard
                        </a>
                        <a href="{{ route('mahasiswa.peminjaman.index') }}" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-history"></i> Lihat Riwayat
                        </a>
                    </div>

                    <!-- Help Text -->
                    <div class="mt-4">
                        <small class="text-muted">
                            <i class="fas fa-question-circle me-1"></i>
                            Jika ada pertanyaan, silakan hubungi staff pengelola barang di lokasi penyimpanan barang.
                        </small>
                    </div>
                </div>
            </div>

            <!-- Additional Info Card -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h6 class="card-title mb-3">
                        <i class="fas fa-lightbulb text-warning me-2"></i>Tips Penting
                    </h6>
                    <ul class="mb-0" style="font-size: 13px; line-height: 1.8; color: #666;">
                        <li>Pastikan data yang Anda isi sudah benar sebelum mengajukan</li>
                        <li>Siapkan barang Anda untuk dikembalikan sesuai tanggal yang ditentukan</li>
                        <li>Jika ada perubahan rencana, segera hubungi staff</li>
                        <li>Jangan lupa untuk mencetak bukti peminjaman sebagai arsip</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 12px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .btn-lg {
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 6px;
    }
</style>
@endsection
