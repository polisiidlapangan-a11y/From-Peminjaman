@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body py-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 60px;"></i>
                    </div>
                    <h2 class="card-title mb-3">Pengajuan Berhasil!</h2>
                    <p class="card-text text-muted mb-4">
                        Pengajuan peminjaman barang Anda telah berhasil dikirim ke sistem. 
                        Staff akan melakukan verifikasi dan Anda akan menerima notifikasi melalui email.
                    </p>
                    
                    <div class="alert alert-info" role="alert">
                        <small>Silakan cek email Anda secara berkala untuk status peminjaman Anda.</small>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                        <a href="/" class="btn btn-primary">Kembali ke Beranda</a>
                        <a href="{{ route('mahasiswa.peminjaman.index') }}" class="btn btn-outline-primary">Lihat Riwayat Peminjaman</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
