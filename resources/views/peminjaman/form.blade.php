@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0"><i class="fas fa-file-alt"></i> Form Pengajuan Peminjaman Barang</h4>
                            <p class="mb-0 mt-1 small">Isi formulir di bawah untuk mengajukan peminjaman barang</p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <div class="d-flex align-items-start">
                                <div>
                                    <strong><i class="fas fa-exclamation-circle"></i> Terjadi Kesalahan!</strong>
                                    <ul class="mb-0 mt-2 small">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('mahasiswa.peminjaman.store') }}" method="POST">
                        @csrf

                        <!-- Section 1: Data Mahasiswa -->
                        <div class="mb-4">
                            <h5 class="mb-3">
                                <span class="badge bg-primary me-2">1</span>
                                Data Diri Mahasiswa
                            </h5>
                            <hr class="mb-3">

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="npm" class="form-label">
                                        <i class="fas fa-id-card"></i> NPM 
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('npm') is-invalid @enderror" 
                                           id="npm" name="npm" value="{{ old('npm') }}" 
                                           placeholder="Contoh: 123456789" required>
                                    @error('npm')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="nama" class="form-label">
                                        <i class="fas fa-user"></i> Nama Lengkap 
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                           id="nama" name="nama" value="{{ old('nama') }}" 
                                           placeholder="Masukkan nama lengkap Anda" required>
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope"></i> Email 
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" 
                                           placeholder="Contoh: nama@email.com" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="no_hp" class="form-label">
                                        <i class="fas fa-phone"></i> Nomor HP 
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('no_hp') is-invalid @enderror" 
                                           id="no_hp" name="no_hp" value="{{ old('no_hp') }}" 
                                           placeholder="Contoh: 08123456789" required>
                                    @error('no_hp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="prodi" class="form-label">
                                        <i class="fas fa-graduation-cap"></i> Program Studi 
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('prodi') is-invalid @enderror" 
                                           id="prodi" name="prodi" value="{{ old('prodi') }}" 
                                           placeholder="Contoh: Teknik Informatika" required>
                                    @error('prodi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="angkatan" class="form-label">
                                        <i class="fas fa-calendar"></i> Angkatan 
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('angkatan') is-invalid @enderror" 
                                           id="angkatan" name="angkatan" value="{{ old('angkatan') }}" 
                                           placeholder="Contoh: 2021" required>
                                    @error('angkatan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Detail Peminjaman -->
                        <div class="mb-4">
                            <h5 class="mb-3">
                                <span class="badge bg-primary me-2">2</span>
                                Detail Peminjaman Barang
                            </h5>
                            <hr class="mb-3">

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="barang_id" class="form-label">
                                        <i class="fas fa-box"></i> Pilih Barang 
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('barang_id') is-invalid @enderror" 
                                            id="barang_id" name="barang_id" required>
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach($barang as $item)
                                            <option value="{{ $item->id }}" 
                                                    {{ old('barang_id') == $item->id ? 'selected' : '' }}>
                                                {{ $item->nama_barang }} (Stok: {{ $item->stok }} unit)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('barang_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="jumlah" class="form-label">
                                        <i class="fas fa-plus"></i> Jumlah 
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control @error('jumlah') is-invalid @enderror" 
                                           id="jumlah" name="jumlah" value="{{ old('jumlah') }}" 
                                           min="1" placeholder="Masukkan jumlah barang yang dipinjam" required>
                                    @error('jumlah')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="tanggal_pinjam" class="form-label">
                                        <i class="fas fa-calendar-check"></i> Tanggal Pinjam 
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror" 
                                           id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}" required>
                                    @error('tanggal_pinjam')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Harus hari setelah hari ini</small>
                                </div>
                                <div class="col-md-6">
                                    <label for="tanggal_kembali_estimasi" class="form-label">
                                        <i class="fas fa-calendar-times"></i> Tanggal Kembali Estimasi 
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" class="form-control @error('tanggal_kembali_estimasi') is-invalid @enderror" 
                                           id="tanggal_kembali_estimasi" name="tanggal_kembali_estimasi" 
                                           value="{{ old('tanggal_kembali_estimasi') }}" required>
                                    @error('tanggal_kembali_estimasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Harus setelah tanggal pinjam</small>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Catatan -->
                        <div class="mb-4">
                            <h5 class="mb-3">
                                <span class="badge bg-primary me-2">3</span>
                                Catatan (Opsional)
                            </h5>
                            <hr class="mb-3">

                            <label for="catatan" class="form-label">
                                <i class="fas fa-sticky-note"></i> Catatan Tambahan
                            </label>
                            <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                      id="catatan" name="catatan" rows="4" 
                                      placeholder="Masukkan catatan atau keterangan tambahan jika ada...">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Catatan ini akan membantu staff dalam memverifikasi pengajuan Anda</small>
                        </div>

                        <!-- Buttons -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                            <a href="/" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane"></i> Ajukan Peminjaman
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Info Box -->
            <div class="alert alert-info mt-4" role="alert">
                <h5 class="alert-heading"><i class="fas fa-info-circle"></i> Informasi Penting</h5>
                <ul class="mb-0 small">
                    <li>Pastikan semua data yang Anda isi <strong>benar dan akurat</strong></li>
                    <li>Pengajuan akan segera diverifikasi oleh staff pengelola barang</li>
                    <li>Anda akan menerima <strong>notifikasi melalui email</strong> ketika pengajuan Anda disetujui atau ditolak</li>
                    <li>Hubungi staff jika ada pertanyaan tentang ketersediaan barang</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 10px;
        transition: box-shadow 0.3s ease;
    }
    
    .card-header {
        border-radius: 10px 10px 0 0;
    }
    
    .bg-gradient {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    }
    
    .form-label {
        font-weight: 500;
        color: #333;
        margin-bottom: 8px;
    }
    
    .form-control:focus,
    .form-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
</style>
@endsection
