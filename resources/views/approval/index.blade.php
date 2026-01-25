@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-tasks"></i> Verifikasi Peminjaman - Dashboard Staff
                    </h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($peminjaman->isEmpty())
                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle"></i> Tidak ada pengajuan peminjaman untuk diverifikasi.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 15%;">Mahasiswa</th>
                                        <th style="width: 12%;">NPM</th>
                                        <th style="width: 15%;">Barang</th>
                                        <th style="width: 8%;">Qty</th>
                                        <th style="width: 10%;">Tgl Pinjam</th>
                                        <th style="width: 10%;">Status</th>
                                        <th style="width: 20%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($peminjaman as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <strong>{{ $item->mahasiswa->nama }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $item->mahasiswa->email }}</small>
                                            </td>
                                            <td>{{ $item->mahasiswa->npm }}</td>
                                            <td>{{ $item->barang->nama_barang }}</td>
                                            <td>{{ $item->jumlah }}</td>
                                            <td>{{ $item->tanggal_pinjam?->format('d-m-Y') ?? 'N/A' }}</td>
                                            <td>
                                                @if($item->status == 'pending')
                                                    <span class="badge bg-warning text-dark">⏳ Menunggu</span>
                                                @elseif($item->status == 'approved')
                                                    <span class="badge bg-success">✓ Disetujui</span>
                                                @elseif($item->status == 'rejected')
                                                    <span class="badge bg-danger">✗ Ditolak</span>
                                                @elseif($item->status == 'returned')
                                                    <span class="badge bg-secondary">↩ Dikembalikan</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('staff.peminjaman.show', $item->id) }}" class="btn btn-sm btn-primary" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>
                                                @if($item->status == 'pending')
                                                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#approveModal{{ $item->id }}" title="Setujui">
                                                        <i class="fas fa-check"></i> Acc
                                                    </button>
                                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $item->id }}" title="Tolak">
                                                        <i class="fas fa-times"></i> Tolak
                                                    </button>
                                                @endif
                                                @if($item->status == 'approved')
                                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#returnModal{{ $item->id }}" title="Kembalikan">
                                                        <i class="fas fa-undo"></i> Kembali
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>

                                        <!-- Modal Approve -->
                                        <div class="modal fade" id="approveModal{{ $item->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-success text-white">
                                                        <h5 class="modal-title">Setujui Peminjaman</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('staff.peminjaman.approve', $item->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <p><strong>Mahasiswa:</strong> {{ $item->mahasiswa->nama }}</p>
                                                            <p><strong>Barang:</strong> {{ $item->barang->nama_barang }}</p>
                                                            <p><strong>Jumlah:</strong> {{ $item->jumlah }}</p>
                                                            <div class="mb-3">
                                                                <label for="catatan" class="form-label">Catatan (Opsional)</label>
                                                                <textarea class="form-control" name="catatan" rows="3" placeholder="Masukkan catatan jika ada..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-success">
                                                                <i class="fas fa-check"></i> Setujui & Kirim Notifikasi
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Modal Reject -->
                                        <div class="modal fade" id="rejectModal{{ $item->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title">Tolak Peminjaman</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('staff.peminjaman.reject', $item->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <p><strong>Mahasiswa:</strong> {{ $item->mahasiswa->nama }}</p>
                                                            <p><strong>Barang:</strong> {{ $item->barang->nama_barang }}</p>
                                                            <div class="mb-3">
                                                                <label for="alasan_penolakan" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                                                <textarea class="form-control" name="alasan_penolakan" rows="4" placeholder="Masukkan alasan penolakan..." required></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-danger">
                                                                <i class="fas fa-times"></i> Tolak & Kirim Notifikasi
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Modal Return -->
                                        <div class="modal fade" id="returnModal{{ $item->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-warning text-dark">
                                                        <h5 class="modal-title">Catat Pengembalian Barang</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('staff.peminjaman.returned', $item->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <p><strong>Mahasiswa:</strong> {{ $item->mahasiswa->nama }}</p>
                                                            <p><strong>Barang:</strong> {{ $item->barang->nama_barang }}</p>
                                                            <p><strong>Jumlah:</strong> {{ $item->jumlah }}</p>
                                                            <div class="mb-3">
                                                                <label for="catatan" class="form-label">Catatan Kondisi Barang (Opsional)</label>
                                                                <textarea class="form-control" name="catatan" rows="3" placeholder="Cek kondisi barang, catat jika ada kerusakan..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-warning">
                                                                <i class="fas fa-check"></i> Catat Pengembalian
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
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
