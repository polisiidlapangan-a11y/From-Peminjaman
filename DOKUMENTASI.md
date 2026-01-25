# Sistem Peminjaman Barang Mahasiswa

## Deskripsi Proyek

Sistem Peminjaman Barang Mahasiswa adalah aplikasi web berbasis Laravel yang memudahkan proses peminjaman barang antara mahasiswa dan staff. Sistem ini menyediakan fitur lengkap mulai dari form pengajuan, verifikasi oleh staff, notifikasi email, hingga cetak bukti peminjaman.

## Fitur Utama

### Untuk Mahasiswa:
- 📋 **Form Pengajuan Peminjaman**: Mahasiswa dapat mengajukan peminjaman barang dengan mudah
- 📧 **Notifikasi Email**: Menerima notifikasi approval/rejection otomatis via email
- 📃 **Riwayat Peminjaman**: Lihat semua riwayat peminjaman dengan status update
- 🖨️ **Cetak Bukti**: Cetak bukti peminjaman yang telah disetujui

### Untuk Staff/Admin:
- 📊 **Dashboard Verifikasi**: Lihat semua pengajuan yang masuk
- ✅ **Approval/Rejection**: Setujui atau tolak pengajuan dengan catatan
- 📬 **Notifikasi Otomatis**: Sistem otomatis mengirim email notifikasi ke mahasiswa
- 📦 **Pengelolaan Return**: Catat pengembalian barang dengan kondisi

## Teknologi yang Digunakan

- **Backend**: Laravel 11
- **Frontend**: Bootstrap 5, Blade Template
- **Database**: MySQL
- **Notifikasi**: Laravel Mail (Email)
- **Responsive Design**: Bootstrap 5

## Struktur Database

### Tabel `mahasiswa`
- id
- npm (NPM Mahasiswa)
- nama (Nama Lengkap)
- email
- no_hp (Nomor HP)
- prodi (Program Studi)
- angkatan
- timestamps

### Tabel `barang`
- id
- nama_barang
- stok
- deskripsi
- timestamps

### Tabel `peminjaman`
- id
- mahasiswa_id (FK)
- barang_id (FK)
- jumlah
- tanggal_pinjam
- tanggal_kembali_estimasi
- tanggal_kembali_aktual (nullable)
- status (pending, approved, rejected, returned)
- alasan_penolakan (nullable)
- catatan (nullable)
- timestamps

## Cara Instalasi

### 1. Clone Repository
```bash
git clone <repository-url>
cd form-mahasiswa
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=form_mahasiswa
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run Migrations
```bash
php artisan migrate
```

### 6. Seed Database (Data Barang Awal)
```bash
php artisan db:seed
```

### 7. Build Assets
```bash
npm run build
```

### 8. Start Server
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## Cara Menggunakan

### Untuk Mahasiswa

1. **Buka halaman beranda** - `http://localhost:8000`
2. **Klik "Form Peminjaman"** di navigasi atas
3. **Isi data pribadi**:
   - NPM
   - Nama Lengkap
   - Email
   - Nomor HP
   - Program Studi
   - Angkatan
4. **Isi detail peminjaman**:
   - Pilih barang yang ingin dipinjam
   - Tentukan jumlah
   - Tentukan tanggal pinjam
   - Tentukan tanggal kembali estimasi
   - Tambahkan catatan (opsional)
5. **Klik tombol "Ajukan Peminjaman"**
6. **Tunggu notifikasi email** untuk status approval/rejection
7. **Jika disetujui**, kunjungi halaman riwayat peminjaman dan klik cetak untuk mendapatkan bukti

### Untuk Staff/Admin

1. **Buka halaman verifikasi** - Klik "Verifikasi (Staff)" di navigasi atas
2. **Lihat daftar pengajuan** yang masuk
3. **Klik tombol "Detail"** untuk melihat informasi lengkap
4. **Pilih tindakan**:
   - **Setujui (ACC)**: Isi catatan jika ada, kemudian klik "Setujui & Kirim Notifikasi"
   - **Tolak**: Isi alasan penolakan, kemudian klik "Tolak & Kirim Notifikasi"
5. **Sistem otomatis** mengirim email notifikasi ke mahasiswa
6. **Saat barang diterima**, tidak ada tindakan khusus
7. **Saat barang dikembalikan**, klik "Kembali" dan catat kondisinya

## Routes/URL Utama

### Untuk Mahasiswa:
- `/` - Halaman beranda
- `/peminjaman/create` - Form peminjaman
- `/peminjaman/success` - Halaman sukses setelah submit
- `/peminjaman/index` - Riwayat peminjaman
- `/peminjaman/{id}` - Detail peminjaman
- `/peminjaman/{id}/print` - Cetak bukti peminjaman

### Untuk Staff:
- `/approval/index` - Dashboard verifikasi
- `/approval/{id}` - Detail peminjaman untuk verifikasi
- `/approval/{id}/approve` - Approve peminjaman (POST)
- `/approval/{id}/reject` - Reject peminjaman (POST)
- `/approval/{id}/returned` - Mark as returned (POST)

## Status Peminjaman

- **⏳ Menunggu (Pending)**: Pengajuan telah dikirim, menunggu verifikasi staff
- **✓ Disetujui (Approved)**: Pengajuan disetujui, mahasiswa dapat mengambil barang
- **✗ Ditolak (Rejected)**: Pengajuan ditolak dengan alasan tertentu
- **↩ Dikembalikan (Returned)**: Barang telah dikembalikan, proses selesai

## Notifikasi Email

Sistem menggunakan Laravel Mail untuk mengirim notifikasi. Notifikasi dikirim dalam 2 kasus:

### 1. PeminjamanApproved
Dikirim ketika staff menyetujui pengajuan peminjaman.
- Email ke: mahasiswa@email.com
- Isi: Informasi barang, jumlah, tanggal pinjam-kembali

### 2. PeminjamanRejected
Dikirim ketika staff menolak pengajuan peminjaman.
- Email ke: mahasiswa@email.com
- Isi: Informasi barang dan alasan penolakan

## Konfigurasi Email

Edit file `.env` untuk konfigurasi email:
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=no-reply@peminjaman.local
MAIL_FROM_NAME="Sistem Peminjaman Barang"
```

## File-file Penting

### Controllers
- `app/Http/Controllers/PeminjamanController.php` - Handle form dan riwayat mahasiswa
- `app/Http/Controllers/PeminjamanApprovalController.php` - Handle verifikasi staff

### Models
- `app/Models/Mahasiswa.php` - Model mahasiswa
- `app/Models/Barang.php` - Model barang
- `app/Models/Peminjaman.php` - Model peminjaman

### Notifications
- `app/Notifications/PeminjamanApproved.php` - Notifikasi approval
- `app/Notifications/PeminjamanRejected.php` - Notifikasi rejection

### Views
- `resources/views/peminjaman/form.blade.php` - Form peminjaman
- `resources/views/peminjaman/index.blade.php` - Riwayat peminjaman
- `resources/views/peminjaman/show.blade.php` - Detail peminjaman
- `resources/views/peminjaman/print.blade.php` - Cetak bukti
- `resources/views/approval/index.blade.php` - Dashboard verifikasi
- `resources/views/approval/show.blade.php` - Detail untuk verifikasi

## Troubleshooting

### Email tidak terkirim
- Pastikan konfigurasi `.env` sudah benar
- Test dengan `php artisan tinker` dan `Mail::raw('test', function($m){ $m->to('test@test.com'); });`

### Database error
- Pastikan database sudah dibuat: `CREATE DATABASE form_mahasiswa;`
- Run migration: `php artisan migrate`
- Seed data: `php artisan db:seed`

### Page not found
- Pastikan routes sudah terdaftar dengan `php artisan route:list`
- Clear cache: `php artisan cache:clear`

## License

MIT License

## Kontribusi

Untuk berkontribusi, silakan buat pull request dengan deskripsi yang jelas.

## Support

Untuk bantuan dan pertanyaan, silakan hubungi tim development.
