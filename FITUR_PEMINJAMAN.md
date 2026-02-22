# Dokumentasi Fitur Sistem Peminjaman Barang

## 📋 Daftar Isi
1. [Pengenalan Fitur](#pengenalan-fitur)
2. [Dashboard Mahasiswa](#dashboard-mahasiswa)
3. [Dashboard Staff](#dashboard-staff)
4. [Alur Peminjaman](#alur-peminjaman)
5. [Fitur-Fitur](#fitur-fitur)
6. [Panduan Penggunaan](#panduan-penggunaan)

---

## 🎯 Pengenalan Fitur

Sistem Peminjaman Barang ini adalah aplikasi web yang memungkinkan mahasiswa untuk mengajukan peminjaman barang dan staff untuk melakukan verifikasi, persetujuan/penolakan, serta pencatatan pengembalian barang.

### Fitur Utama:
- ✅ **Form Peminjaman** - Mahasiswa dapat mengajukan peminjaman dengan data lengkap
- ✅ **Dashboard Mahasiswa** - Tampilan riwayat dan status peminjaman
- ✅ **Dashboard Staff** - Verifikasi dan approval peminjaman dengan tabs status
- ✅ **Notifikasi Email** - Mahasiswa menerima notifikasi approval/rejection
- ✅ **Print Bukti** - Cetak bukti peminjaman sebagai dokumen resmi
- ✅ **Tracking Status** - Monitoring status dari pending hingga dikembalikan

---

## 🎓 Dashboard Mahasiswa

**URL:** `http://127.0.0.1:8000/mahasiswa/dashboard`

### Tampilan Dashboard:
```
┌─────────────────────────────────────┐
│ Dashboard Mahasiswa                 │
├─────────────────────────────────────┤
│ Stats Cards:                        │
│ • Total Peminjaman                  │
│ • Menunggu Persetujuan              │
│ • Disetujui                         │
│ • Ditolak                           │
├─────────────────────────────────────┤
│ Quick Actions:                      │
│ [+ Ajukan Peminjaman Baru]          │
├─────────────────────────────────────┤
│ Riwayat Peminjaman (Tabel):         │
│ • Nama Barang                       │
│ • Jumlah                            │
│ • Tanggal Pinjam                    │
│ • Status (with badges)              │
│ • Aksi (Detail, Cetak)              │
└─────────────────────────────────────┘
```

### Fitur Dashboard Mahasiswa:
1. **Statistik Peminjaman**
   - Total peminjaman
   - Peminjaman pending (menunggu)
   - Peminjaman approved (disetujui)
   - Peminjaman rejected (ditolak)

2. **Riwayat Peminjaman**
   - Menampilkan semua peminjaman mahasiswa
   - Filter berdasarkan status
   - Dapat melihat detail setiap peminjaman
   - Dapat mencetak bukti peminjaman

3. **Aksi Cepat**
   - Tombol "Ajukan Peminjaman Baru"
   - Langsung ke form pengajuan

---

## 👨‍💼 Dashboard Staff

**URL:** `http://127.0.0.1:8000/staff/dashboard`

### Tampilan Dashboard:
```
┌──────────────────────────────────────────┐
│ Dashboard Verifikasi Peminjaman         │
├──────────────────────────────────────────┤
│ Stats Cards:                             │
│ • Menunggu (warning)                     │
│ • Disetujui (success)                    │
│ • Ditolak (danger)                       │
│ • Dikembalikan (info)                    │
├──────────────────────────────────────────┤
│ Tabs Navigation:                         │
│ [Menunggu] [Disetujui] [Ditolak]        │
│ [Dikembalikan] [Semua]                  │
├──────────────────────────────────────────┤
│ Peminjaman Table (berbeda per tab):     │
│ • No, Mahasiswa, Barang, Qty, Tgl, Aksi │
│ + Detail button untuk setiap peminjaman │
└──────────────────────────────────────────┘
```

### Fitur Dashboard Staff:

1. **Statistik Peminjaman**
   - Total menunggu verifikasi
   - Total yang disetujui
   - Total yang ditolak
   - Total yang sudah dikembalikan

2. **Tabs Peminjaman**
   - **Menunggu** - Peminjaman yang perlu diverifikasi
   - **Disetujui** - Peminjaman yang sudah disetujui
   - **Ditolak** - Peminjaman yang ditolak
   - **Dikembalikan** - Peminjaman yang sudah dikembalikan
   - **Semua** - Menampilkan semua peminjaman

3. **Aksi Verifikasi**
   - Klik "Detail" untuk melihat informasi lengkap
   - Di halaman detail dapat melakukan:
     - ✅ **Setujui** - Approve peminjaman
     - ❌ **Tolak** - Reject peminjaman
     - ↩️ **Catat Pengembalian** - Tandai barang sudah dikembalikan

---

## 🔄 Alur Peminjaman

### Tahap 1: Pengajuan Peminjaman
```
Mahasiswa membuka form peminjaman
         ↓
Isi data diri (NPM, Nama, Email, No HP, Prodi, Angkatan)
         ↓
Pilih barang yang ingin dipinjam
         ↓
Isi tanggal pinjam dan estimasi tanggal kembali
         ↓
Tambahkan catatan (opsional)
         ↓
Klik "Ajukan Peminjaman"
         ↓
Sistem menyimpan ke database dengan status "PENDING"
         ↓
Mahasiswa menerima konfirmasi sukses
```

### Tahap 2: Verifikasi Staff
```
Staff membuka Dashboard Staff
         ↓
Lihat peminjaman dengan status "PENDING" di tab "Menunggu"
         ↓
Klik tombol "Detail" untuk melihat informasi lengkap
         ↓
Staff melakukan verifikasi:
  - Cek stok barang tersedia atau tidak
  - Cek data mahasiswa valid
  - Cek jadwal peminjaman reasonable
         ↓
Staff memilih untuk "Setujui" atau "Tolak"
```

### Tahap 3: Approval
```
Jika DISETUJUI:
  ↓
Status berubah menjadi "APPROVED"
  ↓
Sistem mengirimkan email notifikasi ke mahasiswa
  ↓
Mahasiswa dapat melihat status "Disetujui" di dashboard
  ↓
Mahasiswa dapat mencetak bukti peminjaman
  ↓
Mahasiswa mengambil barang

ATAU

Jika DITOLAK:
  ↓
Staff mengisi alasan penolakan
  ↓
Status berubah menjadi "REJECTED"
  ↓
Sistem mengirimkan email notifikasi dengan alasan ke mahasiswa
  ↓
Mahasiswa dapat melihat alasan penolakan
```

### Tahap 4: Pengembalian
```
Mahasiswa mengembalikan barang kepada staff
         ↓
Staff melakukan verifikasi kondisi barang
         ↓
Staff membuka halaman peminjaman (status "Disetujui")
         ↓
Staff klik "Catat Pengembalian"
         ↓
Staff mengisi catatan kondisi barang (opsional)
         ↓
Status berubah menjadi "RETURNED"
         ↓
Proses peminjaman selesai
```

---

## ✨ Fitur-Fitur

### 1. Form Peminjaman yang Lengkap
**Lokasi:** `/mahasiswa/peminjaman/create`

**Fitur:**
- Form terstruktur dengan 3 section:
  1. Data Diri Mahasiswa
  2. Detail Peminjaman Barang
  3. Catatan Tambahan
- Validasi data real-time
- Error handling yang jelas
- Tampilan responsif

**Validasi:**
```
- NPM: Required, string
- Nama: Required, string
- Email: Required, valid email
- No HP: Required, string
- Prodi: Required, string
- Angkatan: Required, string
- Barang: Required, exists di tabel barang
- Jumlah: Required, integer, min 1
- Tanggal Pinjam: Required, date, after today
- Tanggal Kembali: Required, date, after tanggal pinjam
- Catatan: Optional, string
```

### 2. Dashboard Interaktif
**Mahasiswa:**
- Statistik peminjaman visual dengan cards
- Tabel riwayat peminjaman lengkap
- Badge status berwarna untuk easy identification
- Aksi quick access

**Staff:**
- Tabs untuk filter peminjaman berdasarkan status
- Statistik real-time
- Informasi mahasiswa terintegrasi
- Tombol aksi langsung dari table

### 3. Sistem Notifikasi
**Email Notifications:**
- Notifikasi approval dengan detail peminjaman
- Notifikasi rejection dengan alasan penolakan
- Notifikasi tersimpan di database notifications

**Trigger:**
```
Approval → Email + Database notification
Rejection → Email + Database notification
```

### 4. Cetak Bukti Peminjaman
**Fitur:**
- Desain profesional untuk printable
- Informasi lengkap mahasiswa dan barang
- Status dan tanggal persetujuan
- Ketentuan peminjaman
- Area signature untuk tanda tangan

**Lokasi:** `/mahasiswa/peminjaman/{id}/print`

### 5. Halaman Detail Peminjaman
**Untuk Mahasiswa:**
- View lengkap data peminjaman
- Status peminjaman dengan badge
- Alamat alasan penolakan (jika ditolak)
- Tombol aksi (Detail, Cetak, dll)

**Untuk Staff:**
- Informasi lengkap mahasiswa
- Detail barang lengkap
- Jadwal peminjaman
- Modal untuk aksi (Approve, Reject, Return)

---

## 📖 Panduan Penggunaan

### Untuk Mahasiswa

#### 1. Mengajukan Peminjaman
```
1. Login ke aplikasi
2. Klik menu "Ajukan Peminjaman Baru" di dashboard
3. Isi form dengan data yang benar:
   - Data diri (harus sesuai dengan data akademik)
   - Pilih barang yang ingin dipinjam
   - Tentukan tanggal pinjam dan kembali
   - Tambahkan catatan jika perlu
4. Klik "Ajukan Peminjaman"
5. Tunggu halaman konfirmasi sukses
```

#### 2. Melihat Status Peminjaman
```
1. Buka Dashboard Mahasiswa
2. Lihat statistik di atas (pending/approved/rejected)
3. Scroll ke bawah untuk melihat "Riwayat Peminjaman"
4. Klik "Detail" untuk melihat informasi lengkap
5. Klik "Cetak" untuk mencetak bukti (jika disetujui)
```

#### 3. Mencetak Bukti Peminjaman
```
1. Pastikan peminjaman sudah disetujui (status: Disetujui)
2. Buka riwayat peminjaman
3. Klik tombol "Cetak" pada peminjaman yang ingin dicetak
4. Halaman print akan terbuka
5. Klik "Cetak Dokumen" atau gunakan Ctrl+P
6. Simpan atau print dokumen
```

#### 4. Mengecek Notifikasi
```
1. Cek email pada inbox
2. Cari email dengan subjek:
   - "Peminjaman Barang Disetujui" (jika approved)
   - "Peminjaman Barang Ditolak" (jika rejected)
3. Baca informasi detail di email
4. Klik tombol "Lihat Detail" untuk melihat di aplikasi
```

### Untuk Staff

#### 1. Melihat Peminjaman yang Perlu Diverifikasi
```
1. Login dengan role Staff/Admin
2. Buka Dashboard Staff
3. Lihat statistik "Menunggu" di atas
4. Buka tab "Menunggu" untuk melihat daftar
5. Lihat informasi: Mahasiswa, Barang, Qty, Tanggal
```

#### 2. Menyetujui Peminjaman
```
1. Klik "Detail" pada peminjaman yang ingin disetujui
2. Verifikasi informasi:
   - Data mahasiswa lengkap
   - Barang tersedia
   - Jadwal reasonable
3. Klik tombol "Setujui Peminjaman"
4. Modal akan muncul
5. Tambahkan catatan jika perlu (opsional)
6. Klik "Ya, Setujui & Kirim Notifikasi"
7. Sistem akan mengirimkan email ke mahasiswa
8. Redirect ke dashboard dengan konfirmasi sukses
```

#### 3. Menolak Peminjaman
```
1. Klik "Detail" pada peminjaman yang ingin ditolak
2. Review alasan penolakan
3. Klik tombol "Tolak Peminjaman"
4. Modal akan muncul
5. Isi alasan penolakan dengan jelas dan detail
6. Klik "Ya, Tolak & Kirim Notifikasi"
7. Sistem akan mengirimkan email dengan alasan ke mahasiswa
```

#### 4. Mencatat Pengembalian Barang
```
1. Buka tab "Disetujui" untuk lihat peminjaman aktif
2. Klik "Detail" pada peminjaman yang akan dikembalikan
3. Verifikasi: Mahasiswa membawa barang
4. Cek kondisi barang
5. Klik tombol "Catat Pengembalian"
6. Modal akan muncul
7. Isi catatan kondisi barang (opsional)
   Contoh: "Barang dalam kondisi baik, tidak ada kerusakan"
8. Klik "Catat Pengembalian"
9. Status berubah menjadi "Dikembalikan"
```

#### 5. Melihat Riwayat Lengkap
```
1. Buka tab "Semua" untuk melihat semua peminjaman
2. Lihat status setiap peminjaman
3. Gunakan tab lain untuk filter spesifik:
   - "Menunggu" = Perlu aksi
   - "Disetujui" = Sedang berjalan
   - "Ditolak" = Sudah ditolak
   - "Dikembalikan" = Sudah selesai
```

---

## 🔧 Integrasi Sistem

### Database Tables
```
Peminjaman Table:
- id (PK)
- mahasiswa_id (FK)
- barang_id (FK)
- jumlah
- tanggal_pinjam
- tanggal_kembali_estimasi
- tanggal_kembali_aktual
- status (pending, approved, rejected, returned)
- alasan_penolakan
- catatan
- created_at
- updated_at
```

### Models Relationships
```
Peminjaman → belongsTo(Mahasiswa)
Peminjaman → belongsTo(Barang)
Mahasiswa → hasMany(Peminjaman)
Barang → hasMany(Peminjaman)
```

### Routes
```
Mahasiswa Routes:
- GET  /mahasiswa/dashboard
- GET  /mahasiswa/peminjaman/create
- POST /mahasiswa/peminjaman/store
- GET  /mahasiswa/peminjaman/success
- GET  /mahasiswa/peminjaman
- GET  /mahasiswa/peminjaman/{id}
- GET  /mahasiswa/peminjaman/{id}/print

Staff Routes:
- GET  /staff/dashboard
- GET  /staff/peminjaman/{id}
- POST /staff/peminjaman/{id}/approve
- POST /staff/peminjaman/{id}/reject
- POST /staff/peminjaman/{id}/returned
```

### Notifications
```
PeminjamanApproved:
- Triggers setelah approval
- Kirim email + database notification
- Include: detail barang, tanggal, link

PeminjamanRejected:
- Triggers setelah rejection
- Kirim email + database notification
- Include: alasan penolakan, link
```

---

## ✅ Checklist Implementasi

- [x] Dashboard Mahasiswa dengan statistik dan riwayat
- [x] Dashboard Staff dengan tabs dan verifikasi
- [x] Form Peminjaman yang user-friendly
- [x] Print bukti peminjaman profesional
- [x] Sistem notifikasi email
- [x] Status tracking lengkap
- [x] Permission/Authorization
- [x] Error handling
- [x] Success messaging
- [x] Responsive design

---

## 🚀 Cara Test Features

### Test Scenario 1: Mahasiswa Mengajukan Peminjaman
```
1. Login sebagai mahasiswa
2. Buka dashboard
3. Klik "Ajukan Peminjaman Baru"
4. Isi form dengan data lengkap
5. Submit
6. Verifikasi: Status pending di riwayat
```

### Test Scenario 2: Staff Menyetujui Peminjaman
```
1. Login sebagai staff
2. Buka dashboard staff
3. Lihat peminjaman di tab "Menunggu"
4. Klik "Detail"
5. Klik "Setujui Peminjaman"
6. Isi modal dan submit
7. Verifikasi: Email terkirim, status berubah approved
```

### Test Scenario 3: Staff Menolak Peminjaman
```
1. Dari halaman detail peminjaman yang pending
2. Klik "Tolak Peminjaman"
3. Isi alasan penolakan
4. Submit
5. Verifikasi: Status rejected, email notifikasi terkirim
```

### Test Scenario 4: Pencatatan Pengembalian
```
1. Dari tab "Disetujui", pilih peminjaman approved
2. Klik "Detail"
3. Klik "Catat Pengembalian"
4. Isi catatan kondisi barang
5. Submit
6. Verifikasi: Status returned
```

---

## 📞 Troubleshooting

### Email Notifikasi Tidak Terkirim
- Cek konfigurasi mail di `.env`
- Pastikan MAIL_DRIVER sudah dikonfigurasi
- Cek log: `storage/logs/laravel.log`

### Dashboard Tidak Menampilkan Data
- Clear cache: `php artisan cache:clear`
- Refresh database: `php artisan migrate:refresh --seed`

### Notifikasi Database Tidak Tersimpan
- Pastikan tabel notifications sudah ada
- Run: `php artisan migrate`

---

## 📝 Notes
- Sistem ini menggunakan Laravel 11
- Email notifications memerlukan konfigurasi SMTP
- Pastikan role user sudah benar (mahasiswa/staff/admin)
- Backup database sebelum melakukan testing

---

**Dibuat:** Februari 2026
**Versi:** 1.0.0
**Status:** Production Ready
