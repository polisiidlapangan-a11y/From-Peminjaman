# QUICK START GUIDE - Sistem Peminjaman Barang Mahasiswa

## Setup Cepat

### 1. Install Dependencies
```bash
cd c:\coding\laravel\form-mahasiswa
composer install
npm install
```

### 2. Setup Environment & Key
```bash
copy .env.example .env
php artisan key:generate
```

### 3. Setup Database
Buat database baru di MySQL:
```sql
CREATE DATABASE form_mahasiswa;
```

Edit `.env`:
```
DB_DATABASE=form_mahasiswa
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migration & Seeding
```bash
php artisan migrate
php artisan db:seed
```

### 5. Jalankan Server
```bash
php artisan serve
```

Buka browser ke: http://localhost:8000

---

## Menggunakan Sistem

### MAHASISWA - Mengajukan Peminjaman

1. Kunjungi http://localhost:8000
2. Klik tombol **"Form Peminjaman"** atau navigasi atas
3. Isi form:
   - NPM: 21234001 (contoh)
   - Nama: Ahmad Rahman
   - Email: ahmad@student.ac.id
   - No HP: 081234567890
   - Prodi: Teknik Informatika
   - Angkatan: 2021
4. Pilih barang dari dropdown (misal: Laptop HP)
5. Isi jumlah: 1
6. Pilih tanggal pinjam (besok atau hari depan)
7. Pilih tanggal kembali (1-2 minggu ke depan)
8. Tambah catatan (opsional)
9. Klik **"Ajukan Peminjaman"**
10. Lihat halaman sukses
11. Klik "Lihat Riwayat Peminjaman" untuk melihat status

### STAFF - Verifikasi Peminjaman

1. Kunjungi http://localhost:8000
2. Klik navigasi atas **"Verifikasi (Staff)"**
3. Lihat daftar peminjaman yang masuk
4. Klik tombol **"Detail"** untuk lihat info lengkap
5. Pilih aksi:
   - **"Acc"** = Setujui
     - Tambah catatan (opsional): "Barang sudah disiapkan di Ruang 101"
     - Klik "Ya, Setujui & Kirim Notifikasi"
   - **"Tolak"** = Tolak
     - Isi alasan: "Stok barang tidak tersedia"
     - Klik "Ya, Tolak & Kirim Notifikasi"
6. Mahasiswa akan menerima email notifikasi otomatis

### MAHASISWA - Setelah Disetujui

1. Kunjungi Riwayat Peminjaman
2. Cari pengajuan dengan status "Disetujui" (hijau)
3. Klik tombol **"Cetak"** untuk cetak bukti
4. Cetak/simpan dokumen PDF sebagai bukti
5. Ambil barang ke staff dengan membawa bukti ini

### STAFF - Catat Pengembalian Barang

1. Kunjungi Verifikasi (Staff)
2. Cari peminjaman dengan status "Disetujui"
3. Klik tombol **"Kembali"**
4. Catat kondisi barang (opsional):
   - "Barang dalam kondisi baik, tidak ada kerusakan"
5. Klik "Catat Pengembalian"
6. Status berubah menjadi "Dikembalikan"

---

## Test Data Barang yang Sudah Ada

Setelah db:seed, sudah ada 10 barang:
1. Laptop HP (5 unit)
2. Proyektor (3 unit)
3. Speaker Wireless (10 unit)
4. Kamera DSLR (4 unit)
5. Microphone Profesional (6 unit)
6. Tripod Kamera (8 unit)
7. Lampu Studio (7 unit)
8. Monitor LED 24 inch (6 unit)
9. Printer Brother (2 unit)
10. Hard Drive Eksternal 1TB (12 unit)

---

## Fitur Utama di Dashboard

| Fitur | Lokasi | Pengguna |
|-------|--------|---------|
| Form Peminjaman | /peminjaman/create | Mahasiswa |
| Riwayat | /peminjaman/index | Mahasiswa |
| Verifikasi | /approval/index | Staff |
| Cetak Bukti | Detail Peminjaman (Approved) | Mahasiswa |

---

## Status Warna

- **Kuning (⏳ Menunggu)** = Belum diverifikasi
- **Hijau (✓ Disetujui)** = Disetujui, bisa ambil barang & cetak bukti
- **Merah (✗ Ditolak)** = Ditolak, lihat alasannya
- **Abu-abu (↩ Dikembalikan)** = Proses selesai

---

## Catatan Penting

1. **Email Notifikasi**: Untuk benar-benar mengirim email, konfigurasi MAIL di `.env`
   - Default: Disimulasikan di log saja
   
2. **Database**: Setiap kali reset, jalankan:
   ```bash
   php artisan migrate:refresh --seed
   ```

3. **Troubleshoot**:
   - Error 500? Jalankan: `php artisan config:cache` & `php artisan cache:clear`
   - Database error? Buat ulang database dan jalankan migrate
   - Routes not found? Jalankan: `php artisan route:list`

---

## Contoh Alur Lengkap

```
MAHASISWA MENGISI FORM
        ↓
STAFF VERIFIKASI DI DASHBOARD
        ↓
SETUJUI → Email notifikasi ke mahasiswa
        ↓
MAHASISWA CEK EMAIL & RIWAYAT
        ↓
STATUS BERUBAH JADI "DISETUJUI" (hijau)
        ↓
MAHASISWA CETAK BUKTI
        ↓
MAHASISWA AMBIL BARANG KE STAFF
        ↓
STAFF CATAT PENGEMBALIAN (nanti)
        ↓
STATUS BERUBAH JADI "DIKEMBALIKAN"
        ↓
SELESAI ✓
```

---

Selamat menggunakan Sistem Peminjaman Barang Mahasiswa! 🎉
