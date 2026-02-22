<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bukti Peminjaman Barang - {{ $peminjaman->mahasiswa->nama }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
            background: #f5f5f5;
            color: #333;
        }
        .container {
            max-width: 850px;
            margin: 0 auto;
            background: white;
            padding: 50px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 35px;
            border-bottom: 4px solid #007bff;
            padding-bottom: 25px;
        }
        .header h1 {
            color: #007bff;
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header .subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .header .doc-number {
            color: #999;
            font-size: 12px;
            font-style: italic;
        }
        .section {
            margin-bottom: 35px;
        }
        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: #007bff;
            text-transform: uppercase;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table tr {
            border-bottom: 1px solid #eee;
        }
        .info-table tr:last-child {
            border-bottom: none;
        }
        .info-table td {
            padding: 14px 0;
            font-size: 13px;
            line-height: 1.6;
        }
        .info-table td:first-child {
            width: 35%;
            font-weight: 600;
            color: #333;
        }
        .info-table td:last-child {
            color: #555;
            padding-right: 20px;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-approved {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border: 1px solid #b1dfbb;
        }
        .status-pending {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            color: #856404;
            border: 1px solid #ffdab9;
        }
        .terms-list {
            list-style-position: inside;
            padding: 0 15px;
        }
        .terms-list li {
            font-size: 12px;
            color: #555;
            line-height: 1.8;
            margin-bottom: 10px;
        }
        .signature-section {
            margin-top: 60px;
            margin-bottom: 30px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
        }
        .signature-box {
            text-align: center;
        }
        .signature-box p {
            font-size: 12px;
            margin-bottom: 70px;
            color: #666;
            font-weight: 600;
        }
        .signature-box .line {
            border-top: 1px solid #333;
            margin-top: 15px;
            padding-top: 10px;
            font-size: 12px;
            color: #333;
            font-weight: 600;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            text-align: center;
            font-size: 11px;
            color: #999;
            line-height: 1.6;
        }
        .print-button {
            text-align: center;
            margin-bottom: 30px;
        }
        .print-button button {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            border: none;
            padding: 12px 40px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,123,255,0.3);
            transition: all 0.3s ease;
        }
        .print-button button:hover {
            background: linear-gradient(135deg, #0056b3 0%, #003d82 100%);
            box-shadow: 0 4px 12px rgba(0,123,255,0.4);
        }
        @media print {
            .print-button {
                display: none;
            }
            body {
                background: white;
                padding: 0;
            }
            .container {
                box-shadow: none;
                padding: 40px;
            }
        }
        .row-2col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        .qr-section {
            text-align: center;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #eee;
        }
        .qr-section small {
            color: #999;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="print-button">
        <button onclick="window.print()"><i class="fas fa-print"></i> 🖨️  Cetak Dokumen</button>
    </div>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Bukti Peminjaman Barang</h1>
            <p class="subtitle">Sistem Manajemen Peminjaman Barang</p>
            <p class="doc-number">No. Peminjaman: #{{ str_pad($peminjaman->id, 6, '0', STR_PAD_LEFT) }}</p>
        </div>

        <!-- Data Mahasiswa -->
        <div class="section">
            <div class="section-title">📋 Data Mahasiswa</div>
            <div class="row-2col">
                <div>
                    <table class="info-table">
                        <tr>
                            <td>Nama Lengkap</td>
                            <td><strong>{{ $peminjaman->mahasiswa->nama }}</strong></td>
                        </tr>
                        <tr>
                            <td>NPM</td>
                            <td>{{ $peminjaman->mahasiswa->npm }}</td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td>{{ $peminjaman->mahasiswa->email }}</td>
                        </tr>
                        <tr>
                            <td>Nomor HP</td>
                            <td>{{ $peminjaman->mahasiswa->no_hp }}</td>
                        </tr>
                    </table>
                </div>
                <div>
                    <table class="info-table">
                        <tr>
                            <td>Program Studi</td>
                            <td>{{ $peminjaman->mahasiswa->prodi }}</td>
                        </tr>
                        <tr>
                            <td>Angkatan</td>
                            <td>{{ $peminjaman->mahasiswa->angkatan }}</td>
                        </tr>
                        <tr>
                            <td>Tanggal Pengajuan</td>
                            <td>{{ $peminjaman->created_at->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <td>Status</td>
                            <td>
                                @if($peminjaman->status === 'approved')
                                    <span class="status-badge status-approved">✓ Disetujui</span>
                                @else
                                    <span class="status-badge status-pending">⏳ {{ ucwords($peminjaman->status) }}</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Detail Barang -->
        <div class="section">
            <div class="section-title">📦 Detail Barang & Peminjaman</div>
            <table class="info-table">
                <tr>
                    <td>Nama Barang</td>
                    <td><strong>{{ $peminjaman->barang->nama_barang }}</strong></td>
                </tr>
                <tr>
                    <td>Deskripsi</td>
                    <td>{{ $peminjaman->barang->deskripsi ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Jumlah Dipinjam</td>
                    <td><strong>{{ $peminjaman->jumlah }} unit</strong></td>
                </tr>
                <tr>
                    <td>Stok Tersedia</td>
                    <td>{{ $peminjaman->barang->stok }} unit</td>
                </tr>
                <tr>
                    <td>Tanggal Pinjam</td>
                    <td>{{ $peminjaman->tanggal_pinjam?->format('d-m-Y (l)') ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td>Estimasi Tanggal Kembali</td>
                    <td>{{ $peminjaman->tanggal_kembali_estimasi?->format('d-m-Y (l)') ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td>Durasi Peminjaman</td>
                    <td>
                        @if($peminjaman->tanggal_pinjam && $peminjaman->tanggal_kembali_estimasi)
                            {{ $peminjaman->tanggal_pinjam->diffInDays($peminjaman->tanggal_kembali_estimasi) }} hari
                        @else
                            N/A
                        @endif
                    </td>
                </tr>
                @if($peminjaman->tanggal_kembali_aktual)
                <tr>
                    <td>Tanggal Kembali Aktual</td>
                    <td>{{ $peminjaman->tanggal_kembali_aktual?->format('d-m-Y (l)') }}</td>
                </tr>
                @endif
            </table>
        </div>

        <!-- Catatan -->
        @if($peminjaman->catatan)
        <div class="section">
            <div class="section-title">💬 Catatan Mahasiswa</div>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 4px; border-left: 4px solid #007bff;">
                <p style="font-size: 13px; color: #555; line-height: 1.6; margin: 0;">{{ $peminjaman->catatan }}</p>
            </div>
        </div>
        @endif

        <!-- Ketentuan -->
        <div class="section">
            <div class="section-title">⚠️ Ketentuan Peminjaman</div>
            <ol class="terms-list">
                <li>Peminjam sepenuhnya bertanggung jawab atas keamanan barang yang dipinjam</li>
                <li>Barang harus dikembalikan dalam kondisi baik sesuai tanggal yang telah ditentukan</li>
                <li>Jika terjadi kerusakan atau kehilangan, peminjam harus mengganti barang sesuai nilai barangnya</li>
                <li>Perpanjangan peminjaman harus seizin dan persetujuan pihak pengelola barang</li>
                <li>Keterlambatan pengembalian akan dikenakan denda sesuai dengan peraturan yang berlaku</li>
                <li>Barang yang dipinjam tidak boleh dipindahtangankan kepada orang lain tanpa izin</li>
            </ol>
        </div>

        <!-- Signatures -->
        <div class="signature-section">
            <div class="signature-box">
                <p>Peminjam</p>
                <div class="line">{{ $peminjaman->mahasiswa->nama }}</div>
            </div>
            <div class="signature-box">
                <p>Petugas Verifikasi</p>
                <div class="line">_____________________</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Dokumen ini adalah bukti sah peminjaman barang.</strong></p>
            <p>Dicetak pada: {{ now()->format('d-m-Y H:i:s') }}</p>
            <p>Silakan simpan dokumen ini sebagai arsip dan bukti peminjaman Anda</p>
        </div>
    </div>
</body>
</html>
            font-size: 14px;
        }
        .print-button button:hover {
            background: #0056b3;
        }
        @media print {
            .print-button {
                display: none;
            }
            body {
                background: white;
                padding: 0;
            }
        }
        .signature-section {
            margin-top: 50px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        .signature-box {
            text-align: center;
        }
        .signature-box p {
            font-size: 12px;
            margin-bottom: 60px;
            color: #666;
        }
        .signature-box .line {
            border-top: 1px solid #333;
            margin-top: 10px;
            padding-top: 5px;
            font-size: 12px;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="print-button">
        <button onclick="window.print()">🖨️ Cetak Dokumen</button>
    </div>

    <div class="container">
        <div class="header">
            <h1>BUKTI PEMINJAMAN BARANG</h1>
            <p>Sistem Manajemen Peminjaman Barang Mahasiswa</p>
        </div>

        <div class="section">
            <div class="section-title">Data Mahasiswa</div>
            <table class="info-table">
                <tr>
                    <td>Nama Lengkap</td>
                    <td>{{ $peminjaman->mahasiswa->nama }}</td>
                </tr>
                <tr>
                    <td>NPM</td>
                    <td>{{ $peminjaman->mahasiswa->npm }}</td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>{{ $peminjaman->mahasiswa->email }}</td>
                </tr>
                <tr>
                    <td>Nomor HP</td>
                    <td>{{ $peminjaman->mahasiswa->no_hp }}</td>
                </tr>
                <tr>
                    <td>Program Studi</td>
                    <td>{{ $peminjaman->mahasiswa->prodi }}</td>
                </tr>
                <tr>
                    <td>Angkatan</td>
                    <td>{{ $peminjaman->mahasiswa->angkatan }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">Detail Peminjaman</div>
            <table class="info-table">
                <tr>
                    <td>No. Peminjaman</td>
                    <td>#{{ str_pad($peminjaman->id, 6, '0', STR_PAD_LEFT) }}</td>
                </tr>
                <tr>
                    <td>Nama Barang</td>
                    <td>{{ $peminjaman->barang->nama_barang }}</td>
                </tr>
                <tr>
                    <td>Deskripsi Barang</td>
                    <td>{{ $peminjaman->barang->deskripsi ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Jumlah</td>
                    <td>{{ $peminjaman->jumlah }} unit</td>
                </tr>
                <tr>
                    <td>Tanggal Pinjam</td>
                    <td>{{ $peminjaman->tanggal_pinjam?->format('d-m-Y') ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td>Estimasi Tanggal Kembali</td>
                    <td>{{ $peminjaman->tanggal_kembali_estimasi?->format('d-m-Y') ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td>
                        <span class="status-badge status-approved">✓ DISETUJUI</span>
                    </td>
                </tr>
                <tr>
                    <td>Tanggal Persetujuan</td>
                    <td>{{ $peminjaman->updated_at->format('d-m-Y H:i') }}</td>
                </tr>
            </table>
        </div>

        @if($peminjaman->catatan)
        <div class="section">
            <div class="section-title">Catatan Tambahan</div>
            <p style="font-size: 13px; color: #666; line-height: 1.6;">{{ $peminjaman->catatan }}</p>
        </div>
        @endif

        <div class="section">
            <div class="section-title">Ketentuan Peminjaman</div>
            <ol style="font-size: 12px; color: #666; line-height: 1.8; padding-left: 20px;">
                <li>Peminjam bertanggung jawab penuh atas keamanan barang yang dipinjam</li>
                <li>Barang harus dikembalikan dalam kondisi baik sesuai tanggal yang telah ditentukan</li>
                <li>Jika terjadi kerusakan atau kehilangan, peminjam harus mengganti barang sesuai nilai barang</li>
                <li>Perpanjangan peminjaman harus seizin pihak pengelola barang</li>
                <li>Keterlambatan pengembalian akan dikenakan denda sesuai peraturan yang berlaku</li>
            </ol>
        </div>

        <div class="signature-section">
            <div class="signature-box">
                <p>Peminjam</p>
                <div class="line">{{ $peminjaman->mahasiswa->nama }}</div>
            </div>
            <div class="signature-box">
                <p>Petugas Verifikasi</p>
                <div class="line">_____________________</div>
            </div>
        </div>

        <div class="footer">
            <p>Dokumen ini dicetak pada {{ now()->format('d-m-Y H:i:s') }}</p>
            <p>Silakan simpan dokumen ini sebagai bukti peminjaman Anda</p>
        </div>
    </div>
</body>
</html>
