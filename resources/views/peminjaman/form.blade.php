@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Form Peminjaman Barang</h4>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Terjadi kesalahan!</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('mahasiswa.peminjaman.store') }}" method="POST">
                        @csrf

                        <h5 class="mt-4 mb-3">Data Mahasiswa</h5>
                        <hr>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="npm" class="form-label">NPM <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('npm') is-invalid @enderror" 
                                       id="npm" name="npm" value="{{ old('npm') }}" required>
                                @error('npm')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                       id="nama" name="nama" value="{{ old('nama') }}" required>
                                @error('nama')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="no_hp" class="form-label">Nomor HP <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('no_hp') is-invalid @enderror" 
                                       id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required>
                                @error('no_hp')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="prodi" class="form-label">Program Studi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('prodi') is-invalid @enderror" 
                                       id="prodi" name="prodi" value="{{ old('prodi') }}" required>
                                @error('prodi')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="angkatan" class="form-label">Angkatan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('angkatan') is-invalid @enderror" 
                                       id="angkatan" name="angkatan" value="{{ old('angkatan') }}" placeholder="2020" required>
                                @error('angkatan')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <h5 class="mt-4 mb-3">Detail Peminjaman</h5>
                        <hr>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="barang_id" class="form-label">Barang <span class="text-danger">*</span></label>
                                <select class="form-select @error('barang_id') is-invalid @enderror" 
                                        id="barang_id" name="barang_id" required>
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach($barang as $item)
                                        <option value="{{ $item->id }}" {{ old('barang_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->nama_barang }} (Stok: {{ $item->stok }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('barang_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('jumlah') is-invalid @enderror" 
                                       id="jumlah" name="jumlah" value="{{ old('jumlah') }}" min="1" required>
                                @error('jumlah')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror" 
                                       id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}" required>
                                @error('tanggal_pinjam')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="tanggal_kembali_estimasi" class="form-label">Tanggal Kembali Estimasi <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_kembali_estimasi') is-invalid @enderror" 
                                       id="tanggal_kembali_estimasi" name="tanggal_kembali_estimasi" value="{{ old('tanggal_kembali_estimasi') }}" required>
                                @error('tanggal_kembali_estimasi')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="catatan" class="form-label">Catatan (Opsional)</label>
                            <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                      id="catatan" name="catatan" rows="4" placeholder="Masukkan catatan tambahan jika ada...">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="/" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Ajukan Peminjaman</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
