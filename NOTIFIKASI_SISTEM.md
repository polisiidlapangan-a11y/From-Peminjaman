# Panduan Sistem Notifikasi Peminjaman Barang

## 📌 Overview

Sistem notifikasi telah ditingkatkan untuk memberikan pengalaman pengguna yang lebih baik. Mahasiswa sekarang dapat melihat notifikasi approval/rejection langsung di dashboard mereka dengan alert visual yang jelas, tidak hanya melalui email.

---

## 🔔 Jenis-Jenis Notifikasi

### 1. Email Notifications
Dikirim secara otomatis ketika peminjaman disetujui atau ditolak.

**Untuk Approval:**
- Subject: "Peminjaman Barang Disetujui"
- Berisi: Detail barang, jumlah, tanggal pinjam, link untuk melihat detail

**Untuk Rejection:**
- Subject: "Peminjaman Barang Ditolak"
- Berisi: Alasan penolakan, link untuk melihat detail

### 2. Database Notifications
Tersimpan di database dalam tabel `notifications` untuk tracking dan display di aplikasi.

### 3. Dashboard Notifications (NEW)
Notifikasi visual yang muncul di dashboard mahasiswa.

**Fitur:**
- Tampilan alert dengan badge warna berbeda (hijau untuk approved, merah untuk rejected)
- Badge "Baru" untuk notifikasi yang belum dibaca
- Tombol "Lihat Detail" untuk redirect ke halaman peminjaman
- Tombol "Tandai sebagai sudah dibaca" untuk mark as read
- Informasi kapan notifikasi diterima (misal: "5 menit yang lalu")

### 4. Toast Notifications
Pop-up notifikasi di sudut kanan bawah halaman.

**Fitur:**
- Muncul otomatis setelah action (approve, reject, dll)
- Auto dismiss setelah 5 detik
- Warna berbeda untuk success, error, warning, info

### 5. Navbar Badge (NEW)
Menampilkan jumlah notifikasi yang belum dibaca di navbar.

**Fitur:**
- Badge merah dengan angka jumlah notifikasi
- Muncul di link "Riwayat"
- Update real-time setelah membuka dashboard

---

## 📊 Lokasi dan Tampilan Notifikasi

### Dashboard Mahasiswa
**URL:** `http://127.0.0.1:8000/mahasiswa/dashboard`

```
┌────────────────────────────────────────┐
│ 🔔 Notifikasi Terbaru              [5] │
├────────────────────────────────────────┤
│                                        │
│ [✓] Peminjaman Disetujui!       [Baru]│
│     Barang: Laptop                     │
│     Jumlah: 1 unit                     │
│     ℹ️ Peminjaman Anda telah disetujui │
│     [Lihat Detail] [Tandai dibaca]     │
│                                        │
│ [✗] Peminjaman Ditolak           [Baru]│
│     Barang: Monitor                    │
│     Alasan: Stok tidak mencukupi       │
│     [Lihat Detail] [Tandai dibaca]     │
│                                        │
└────────────────────────────────────────┘
```

### Navbar Badge
```
📋 Peminjaman Barang
                            🏠 Beranda
                            + Ajukan Peminjaman
                            📜 Riwayat [5] 👈 Badge notifikasi
                            👤 Nama User [mahasiswa]
```

### Toast Notification
```
┌─────────────────────────────┐
│ ✓ Berhasil                    │
│ Peminjaman disetujui dan     │
│ notifikasi terkirim!        [x]│
└─────────────────────────────┘
```

---

## 🔄 Alur Notifikasi

### Tahap 1: Staff Menyetujui Peminjaman
```
Staff klik "Setujui"
     ↓
Status berubah ke "approved"
     ↓
Email dikirim ke mahasiswa
     ↓
Database notification disimpan
     ↓
Toast notification muncul di halaman staff
```

### Tahap 2: Mahasiswa Membuka Dashboard
```
Mahasiswa login dan buka dashboard
     ↓
Controller fetch recent notifications
     ↓
Notifikasi ditampilkan di dashboard
     ↓
Badge notifikasi muncul di navbar (jika belum dibaca)
```

### Tahap 3: Mahasiswa Membaca Notifikasi
```
Mahasiswa lihat notifikasi di dashboard
     ↓
Klik "Lihat Detail" untuk redirect
ATAU
Klik "Tandai sebagai sudah dibaca" untuk mark read
     ↓
Notifikasi status berubah di database
     ↓
Badge di navbar berkurang
```

---

## 🎨 Warna dan Styling

### Alert Status Colors
| Status | Warna | Icon |
|--------|-------|------|
| Approval | Hijau (Success) | ✓ |
| Rejection | Merah (Danger) | ✗ |
| Pending Information | Biru (Info) | ℹ️ |

### Badge Styling
| Tipe | Warna | Makna |
|-----|-------|--------|
| Baru | Biru | Belum dibaca |
| Disetujui | Hijau | Status approved |
| Ditolak | Merah | Status rejected |

---

## 💾 Database Schema

### Notifications Table
```sql
Column          | Type       | Desc
id              | uuid       | Primary key
notifiable_id   | bigint     | User ID (FK)
notifiable_type | string     | Model type
type            | string     | Notification class name
data            | json       | Notification data
read_at         | timestamp  | Waktu dibaca
created_at      | timestamp  | Waktu dibuat
updated_at      | timestamp  | Waktu diupdate
```

### Sample Data JSON
**PeminjamanApproved:**
```json
{
  "peminjaman_id": 1,
  "barang": "Laptop",
  "jumlah": 1,
  "status": "approved",
  "message": "Peminjaman Anda telah disetujui!"
}
```

**PeminjamanRejected:**
```json
{
  "peminjaman_id": 2,
  "barang": "Monitor",
  "jumlah": 2,
  "status": "rejected",
  "alasan": "Stok barang tidak mencukupi",
  "message": "Peminjaman Anda telah ditolak."
}
```

---

## 🔧 Implementation Details

### Controller Update
**MahasiswaDashboardController.php**

```php
// Fetch recent notifications
$recentNotifications = $user->notifications()
    ->where('type', 'like', '%PeminjamanApproved%')
    ->orWhere('type', 'like', '%PeminjamanRejected%')
    ->orderBy('created_at', 'desc')
    ->limit(5)
    ->get();

// Count unread notifications
$unreadNotificationsCount = $user->unreadNotifications()
    ->where('type', 'like', '%Peminjaman%')
    ->count();
```

### View Components
**dashboard/mahasiswa.blade.php**

```php
@foreach($recentNotifications as $notification)
    @php
        $data = $notification->data;
        $isApproved = strpos($notification->type, 'PeminjamanApproved') !== false;
        $isUnread = is_null($notification->read_at);
    @endphp
    
    <div class="alert {{ $isApproved ? 'alert-success' : 'alert-danger' }}">
        <!-- Notification content -->
    </div>
@endforeach
```

**components/toast-notification.blade.php**

```php
@if(session('success'))
    <div class="toast show">
        <div class="toast-header bg-success">
            {{ session('success') }}
        </div>
    </div>
@endif
```

### Routes
**web.php**

```php
Route::middleware('auth')->group(function () {
    Route::post('notifications/{id}/mark-as-read', function ($id) {
        auth()->user()->notifications()->find($id)?->markAsRead();
        return back();
    })->name('notifications.mark-as-read');
});
```

### Navbar Integration
**layouts/app.blade.php**

```php
<li class="nav-item">
    <a class="nav-link position-relative" href="{{ route('mahasiswa.peminjaman.index') }}">
        <i class="fas fa-history"></i> Riwayat
        @if($unreadCount > 0)
            <span class="badge bg-danger">{{ $unreadCount }}</span>
        @endif
    </a>
</li>
```

---

## 📝 Panduan Pengguna

### Untuk Mahasiswa

#### Melihat Notifikasi
1. Login dengan akun mahasiswa
2. Buka Dashboard (Home)
3. Lihat section "🔔 Notifikasi Terbaru" di atas
4. Notifikasi akan menampilkan:
   - Status approval/rejection
   - Detail barang dan jumlah
   - Pesan informatif
   - Waktu notifikasi diterima

#### Mendapatkan Informasi Lebih Detail
1. Klik tombol "Lihat Detail" pada notifikasi
2. Akan redirect ke halaman detail peminjaman
3. Lihat informasi lengkap: data mahasiswa, jadwal, dll

#### Menandai Notifikasi Sebagai Sudah Dibaca
1. Klik tombol "Tandai dibaca" pada notifikasi
2. Notifikasi akan hilang dari section "Baru"
3. Badge di navbar akan berkurang

#### Cek Email Notifikasi
1. Buka email Anda
2. Cari email dari sistem (sesuai MAIL_FROM di config)
3. Baca detail approval/rejection
4. Klik link di email untuk masuk ke aplikasi

### Tips Penting
- **Cek Notifikasi Secara Berkala** - Update notifikasi setiap kali dashboard dibuka
- **Tandai Sebagai Dibaca** - Agar tidak ketinggalan notifikasi penting
- **Backup Email** - Jangan hapus email notifikasi sebelum action
- **Hubungi Staff** - Jika ada pertanyaan tentang rejection

---

## 🐛 Troubleshooting

### Notifikasi Tidak Muncul di Dashboard
**Kemungkinan Masalah:**
- Notifications table belum di-migrate
- Database notification belum disimpan

**Solusi:**
```bash
# Run migrations
php artisan migrate

# Clear cache
php artisan cache:clear
```

### Email Notifikasi Tidak Terkirim
**Kemungkinan Masalah:**
- SMTP configuration salah
- Mail driver belum dikonfigurasi

**Solusi:**
1. Check `.env` file untuk MAIL_* configuration
2. Test email: `php artisan tinker`
   ```
   >>> Mail::raw('Test', function($m) { $m->to('test@example.com'); });
   ```

### Badge Notifikasi Tidak Update
**Kemungkinan Masalah:**
- Cache belum di-clear
- Session expired

**Solusi:**
1. Clear cache: `php artisan cache:clear`
2. Refresh halaman browser
3. Login kembali

### Toast Notification Tidak Hilang
**Kemungkinan Masalah:**
- Bootstrap JS tidak dimuat
- Script error di console

**Solusi:**
1. Check browser console untuk error
2. Verifykan Bootstrap JS sudah include di layout
3. Restart server: `php artisan serve`

---

## ✅ Checklist Fitur

- [x] Email notifications (approval & rejection)
- [x] Database notifications storage
- [x] Dashboard notification display
- [x] Unread notifications badge
- [x] Toast notifications
- [x] Navbar notification badge
- [x] Mark as read functionality
- [x] Real-time notification update
- [x] Notification details page
- [x] Responsive design

---

## 🚀 Testing Notifications

### Test Scenario 1: Mahasiswa Menerima Approval
```
1. Login as mahasiswa
2. Submit peminjaman
3. Login as staff
4. Approve peminjaman
5. Verify: Email terkirim + notification di DB
6. Login as mahasiswa
7. Refresh dashboard
8. Verify: Notifikasi muncul di dashboard dengan badge "Baru"
```

### Test Scenario 2: Mahasiswa Menerima Rejection
```
1. Follow langkah 1-2 dari Test Scenario 1
3. Login as staff
4. Reject peminjaman dengan alasan
5. Verify: Email terkirim dengan alasan
6. Login as mahasiswa
7. Refresh dashboard
8. Verify: Notifikasi rejection muncul dengan alert merah
```

### Test Scenario 3: Mark Notification as Read
```
1. Dari dashboard dengan notifikasi "Baru"
2. Klik "Tandai dibaca"
3. Verify: Badge "Baru" hilang
4. Verify: Badge navbar berkurang
5. Verify: Toast notification muncul (sukses)
```

---

## 📞 Support

Untuk pertanyaan atau masalah terkait notifikasi:
1. Check dokumentasi ini terlebih dahulu
2. Check browser console untuk error
3. Lihat Laravel logs: `storage/logs/laravel.log`
4. Hubungi admin sistem

---

**Dibuat:** Februari 2026  
**Versi:** 2.0 (dengan Notification System)  
**Status:** Production Ready
