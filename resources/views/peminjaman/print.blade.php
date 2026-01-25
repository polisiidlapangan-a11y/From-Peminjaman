<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Peminjaman Barang</title>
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
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #007bff;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 5px;
        }
        .header p {
            color: #666;
            font-size: 14px;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: #007bff;
            text-transform: uppercase;
            border-bottom: 2px solid #007bff;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table tr {
            border-bottom: 1px solid #eee;
        }
        .info-table td {
            padding: 12px;
            font-size: 13px;
        }
        .info-table td:first-child {
            width: 30%;
            font-weight: 600;
            color: #333;
        }
        .info-table td:last-child {
            color: #666;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 12px;
        }
        .status-approved {
            background: #d4edda;
            color: #155724;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            text-align: center;
            font-size: 12px;
            color: #999;
        }
        .print-button {
            text-align: center;
            margin-bottom: 20px;
        }
        .print-button button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 4px;
            cursor: pointer;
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
