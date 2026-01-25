@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Riwayat Peminjaman Barang</h4>
                </div>

                <div class="card-body">
                    @if($peminjaman->isEmpty())
                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle"></i> Belum ada data peminjaman.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Mahasiswa</th>
                                        <th>NPM</th>
                                        <th>Barang</th>
                                        <th>Jumlah</th>
                                        <th>Tgl Pinjam</th>
                                        <th>Tgl Kembali Est.</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($peminjaman as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->mahasiswa->nama }}</td>
                                            <td>{{ $item->mahasiswa->npm }}</td>
                                            <td>{{ $item->barang->nama_barang }}</td>
                                            <td>{{ $item->jumlah }}</td>
                                            <td>{{ $item->tanggal_pinjam?->format('d-m-Y') ?? 'N/A' }}</td>
                                            <td>{{ $item->tanggal_kembali_estimasi?->format('d-m-Y') ?? 'N/A' }}</td>
                                            <td>
                                                @if($item->status == 'pending')
                                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                                @elseif($item->status == 'approved')
                                                    <span class="badge bg-success">Disetujui</span>
                                                @elseif($item->status == 'rejected')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @elseif($item->status == 'returned')
                                                    <span class="badge bg-secondary">Dikembalikan</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('mahasiswa.peminjaman.show', $item->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if ($item->status === 'pending')
                                                    <a href="{{ route('mahasiswa.peminjaman.print', $item->id) }}" class="btn btn-sm btn-secondary" title="Cetak">
                                                        <i class="fas fa-print"></i>
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
