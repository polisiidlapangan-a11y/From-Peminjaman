# 🛠️ PANDUAN IMPLEMENTASI FITUR PRIORITY 1

## Quick Implementation Guide untuk Fitur-Fitur Penting

---

## 1️⃣ SEARCH & FILTER (Priority 1 - CRITICAL)

### A. MAHASISWA DASHBOARD - Tambah Search/Filter

#### Step 1: Update Controller
```php
// app/Http/Controllers/MahasiswaDashboardController.php

public function dashboard(Request $request)
{
    abort_unless(auth()->user()->isMahasiswa(), 403);
    
    $user = auth()->user();
    $userEmail = $user->email;
    $mahasiswa = Mahasiswa::where('email', $userEmail)->first();
    
    if ($mahasiswa) {
        $query = Peminjaman::where('mahasiswa_id', $mahasiswa->id)
                            ->with(['barang']);
        
        // SEARCH BY BARANG NAME
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->whereHas('barang', function ($q) use ($search) {
                $q->where('nama_barang', 'LIKE', "%{$search}%");
            });
        }
        
        // FILTER BY STATUS
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }
        
        // FILTER BY DATE RANGE
        if ($request->filled('date_from') && $request->filled('date_to')) {
            $query->whereBetween('tanggal_pinjam', [
                $request->get('date_from'),
                $request->get('date_to')
            ]);
        }
        
        $peminjaman = $query->orderBy('created_at', 'desc')->get();
    } else {
        $peminjaman = collect();
    }
    
    // ... rest of the code
    
    return view('dashboard.mahasiswa', compact(
        'peminjaman',
        'total_peminjaman',
        // ... other data
    ));
}
```

#### Step 2: Update Blade View
```blade
<!-- resources/views/dashboard/mahasiswa.blade.php -->

<!-- TAMBAHKAN FILTER SECTION SEBELUM TABLE -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="fas fa-filter"></i> Filter & Pencarian</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('mahasiswa.dashboard') }}" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Cari Barang</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="{{ request('search') }}" placeholder="Nama barang...">
            </div>
            
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">-- Semua Status --</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                </select>
            </div>
            
            <div class="col-md-2">
                <label for="date_from" class="form-label">Dari Tanggal</label>
                <input type="date" class="form-control" id="date_from" name="date_from" 
                       value="{{ request('date_from') }}">
            </div>
            
            <div class="col-md-2">
                <label for="date_to" class="form-label">Hingga Tanggal</label>
                <input type="date" class="form-control" id="date_to" name="date_to" 
                       value="{{ request('date_to') }}">
            </div>
            
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>
```

### B. STAFF DASHBOARD - Advanced Search

```php
// app/Http/Controllers/StaffDashboardController.php

public function dashboard(Request $request)
{
    abort_unless(auth()->user()->isStaff() || auth()->user()->isAdmin(), 403);
    
    $query = Peminjaman::with(['mahasiswa', 'barang']);
    
    // SEARCH BY MAHASISWA NPM/NAMA
    if ($request->filled('search_mahasiswa')) {
        $search = $request->get('search_mahasiswa');
        $query->whereHas('mahasiswa', function ($q) use ($search) {
            $q->where('npm', 'LIKE', "%{$search}%")
              ->orWhere('nama', 'LIKE', "%{$search}%");
        });
    }
    
    // SEARCH BY BARANG
    if ($request->filled('search_barang')) {
        $search = $request->get('search_barang');
        $query->whereHas('barang', function ($q) use ($search) {
            $q->where('nama_barang', 'LIKE', "%{$search}%");
        });
    }
    
    // FILTER BY DATE RANGE
    if ($request->filled('date_from') && $request->filled('date_to')) {
        $query->whereBetween('tanggal_pinjam', [
            $request->get('date_from'),
            $request->get('date_to')
        ]);
    }
    
    // SORT BY COLUMN
    $sortBy = $request->get('sort_by', 'created_at');
    $sortOrder = $request->get('sort_order', 'desc');
    $query->orderBy($sortBy, $sortOrder);
    
    $peminjamanList = $query->get();
    
    // ... rest of stats calculation
    
    return view('dashboard.staff', compact(
        'peminjamanList',
        // ... other data
    ));
}
```

---

## 2️⃣ STOK MANAGEMENT (Priority 1)

### Masalah: Stok tidak ter-update otomatis saat peminjaman approved

#### Step 1: Update Migration
```php
// database/migrations/YYYY_MM_DD_add_stok_tracking.php

Schema::table('peminjaman', function (Blueprint $table) {
    $table->integer('stok_sebelum')->nullable()->after('jumlah');
    $table->integer('stok_sesudah')->nullable()->after('stok_sebelum');
    $table->string('kondisi_kembali')->nullable()->after('tanggal_kembali_aktual');
});
```

#### Step 2: Update PeminjamanApprovalController
```php
// app/Http/Controllers/PeminjamanApprovalController.php

public function approve(Request $request, $id)
{
    abort_unless(auth()->user()->isStaff() || auth()->user()->isAdmin(), 403);
    $peminjaman = Peminjaman::with('barang')->findOrFail($id);
    
    // CEK STOK TERSEDIA
    if ($peminjaman->barang->stok < $peminjaman->jumlah) {
        return back()->with('error', 'Stok tidak mencukupi untuk peminjaman ini');
    }
    
    // RECORD STOK SEBELUM
    $peminjaman->stok_sebelum = $peminjaman->barang->stok;
    
    // UPDATE STOK BARANG
    $peminjaman->barang->decrement('stok', $peminjaman->jumlah);
    $peminjaman->stok_sesudah = $peminjaman->barang->fresh()->stok;
    
    // UPDATE STATUS PEMINJAMAN
    $peminjaman->update([
        'status' => 'approved',
        'catatan' => $request->input('catatan') ?? $peminjaman->catatan,
        'stok_sebelum' => $peminjaman->stok_sebelum,
        'stok_sesudah' => $peminjaman->stok_sesudah,
    ]);
    
    // SEND NOTIFICATION
    $peminjaman->mahasiswa->notify(new PeminjamanApproved($peminjaman));
    
    return redirect()->route('staff.dashboard')
                    ->with('success', 'Peminjaman disetujui! Stok barang telah diupdate.');
}

public function markAsReturned(Request $request, $id)
{
    abort_unless(auth()->user()->isStaff() || auth()->user()->isAdmin(), 403);
    $peminjaman = Peminjaman::with('barang')->findOrFail($id);
    
    // UPDATE STOK BARANG (KEMBALIKAN)
    $peminjaman->barang->increment('stok', $peminjaman->jumlah);
    
    // UPDATE STATUS PEMINJAMAN
    $peminjaman->update([
        'status' => 'returned',
        'tanggal_kembali_aktual' => now()->toDateString(),
        'catatan' => $request->input('catatan') ?? $peminjaman->catatan,
        'kondisi_kembali' => $request->input('kondisi_kembali') ?? 'baik',
    ]);
    
    return redirect()->route('staff.dashboard')
                    ->with('success', 'Barang berhasil dicatat pengembaliannya! Stok telah dikembalikan.');
}
```

#### Step 3: Add Stok Alert untuk Admin
```php
// app/Http/Controllers/AdminDashboardController.php

public function dashboard()
{
    $barangList = Barang::paginate(10);
    
    // GET LOW STOCK ITEMS (stok < 2)
    $lowStockItems = Barang::where('stok', '<', 2)->get();
    $outOfStockItems = Barang::where('stok', 0)->get();
    
    return view('dashboard.admin', compact(
        'barangList',
        'lowStockItems',
        'outOfStockItems',
        // ... other data
    ));
}
```

#### Step 4: Update Admin Dashboard View
```blade
<!-- resources/views/dashboard/admin.blade.php -->

<!-- ADD ALERT SECTION -->
@if($outOfStockItems->count() > 0)
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="fas fa-exclamation-triangle"></i>
        <strong>Barang Habis ({{ $outOfStockItems->count() }}):</strong>
        {{ implode(', ', $outOfStockItems->pluck('nama_barang')->toArray()) }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($lowStockItems->count() > 0)
    <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
        <i class="fas fa-info-circle"></i>
        <strong>Stok Rendah ({{ $lowStockItems->count() }}):</strong>
        {{ implode(', ', $lowStockItems->pluck('nama_barang')->toArray()) }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
```

---

## 3️⃣ ACTIVITY LOG SYSTEM (Priority 1)

### Step 1: Create Migration
```php
// database/migrations/2026_02_22_create_activity_logs_table.php

Schema::create('activity_logs', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('user_id')->nullable();
    $table->string('action'); // 'created', 'updated', 'deleted', 'approved', etc
    $table->string('model_type'); // 'Peminjaman', 'Barang', etc
    $table->unsignedBigInteger('model_id');
    $table->json('old_values')->nullable();
    $table->json('new_values')->nullable();
    $table->text('description')->nullable();
    $table->string('ip_address')->nullable();
    $table->timestamps();
    
    $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
    $table->index(['model_type', 'model_id']);
    $table->index('created_at');
});
```

### Step 2: Create Model
```php
// app/Models/ActivityLog.php

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';
    
    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'old_values',
        'new_values',
        'description',
        'ip_address',
    ];
    
    protected $casts = [
        'old_values' => 'json',
        'new_values' => 'json',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
```

### Step 3: Create Trait for Logging
```php
// app/Traits/LogsActivity.php

<?php

namespace App\Traits;

use App\Models\ActivityLog;

trait LogsActivity
{
    public static function bootLogsActivity()
    {
        static::created(function ($model) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'created',
                'model_type' => get_class($model),
                'model_id' => $model->id,
                'new_values' => $model->toArray(),
                'ip_address' => request()->ip(),
                'description' => class_basename($model) . ' baru dibuat',
            ]);
        });
        
        static::updated(function ($model) {
            $oldValues = $model->getOriginal();
            $newValues = $model->getAttributes();
            $changes = array_diff_assoc($newValues, $oldValues);
            
            if (!empty($changes)) {
                ActivityLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'updated',
                    'model_type' => get_class($model),
                    'model_id' => $model->id,
                    'old_values' => $oldValues,
                    'new_values' => $newValues,
                    'ip_address' => request()->ip(),
                    'description' => class_basename($model) . ' diupdate',
                ]);
            }
        });
        
        static::deleted(function ($model) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'deleted',
                'model_type' => get_class($model),
                'model_id' => $model->id,
                'old_values' => $model->toArray(),
                'ip_address' => request()->ip(),
                'description' => class_basename($model) . ' dihapus',
            ]);
        });
    }
}
```

### Step 4: Use Trait in Models
```php
// app/Models/Peminjaman.php
use App\Traits\LogsActivity;

class Peminjaman extends Model
{
    use LogsActivity; // ADD THIS
    // ... rest of code
}

// app/Models/Barang.php
use App\Traits\LogsActivity;

class Barang extends Model
{
    use LogsActivity; // ADD THIS
    // ... rest of code
}
```

### Step 5: Add Manual Logging untuk Actions
```php
// app/Http/Controllers/PeminjamanApprovalController.php

use App\Models\ActivityLog;

public function approve(Request $request, $id)
{
    // ... existing code ...
    
    // TAMBAHKAN MANUAL LOG
    ActivityLog::create([
        'user_id' => auth()->id(),
        'action' => 'approved',
        'model_type' => 'Peminjaman',
        'model_id' => $peminjaman->id,
        'new_values' => ['status' => 'approved'],
        'ip_address' => request()->ip(),
        'description' => auth()->user()->name . ' menyetujui peminjaman',
    ]);
    
    // ... rest of code
}
```

### Step 6: Create Admin Page untuk View Logs
```php
// app/Http/Controllers/AdminDashboardController.php

public function activityLogs(Request $request)
{
    abort_unless(auth()->user()->isAdmin(), 403);
    
    $query = ActivityLog::with('user');
    
    if ($request->filled('user_id')) {
        $query->where('user_id', $request->get('user_id'));
    }
    
    if ($request->filled('action')) {
        $query->where('action', $request->get('action'));
    }
    
    if ($request->filled('model_type')) {
        $query->where('model_type', $request->get('model_type'));
    }
    
    $logs = $query->orderBy('created_at', 'desc')->paginate(50);
    $users = User::all();
    
    return view('admin.activity-logs', compact('logs', 'users'));
}
```

---

## 4️⃣ EXPORT KE EXCEL (Priority 1)

### Step 1: Install Package
```bash
composer require maatwebsite/excel
php artisan vendor:publish --provider="Maatwebsite\Excel\ExcelServiceProvider"
```

### Step 2: Create Export Class
```php
// app/Exports/PeminjamanExport.php

<?php

namespace App\Exports;

use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PeminjamanExport implements FromCollection, WithHeadings, WithStyles
{
    protected $peminjamen;
    
    public function __construct($peminjaman)
    {
        $this->peminjaman = $peminjaman;
    }
    
    public function headings(): array
    {
        return [
            'No',
            'Nama Mahasiswa',
            'NPM',
            'Email',
            'Nama Barang',
            'Jumlah',
            'Tanggal Pinjam',
            'Tanggal Estimasi Kembali',
            'Tanggal Kembali Aktual',
            'Status',
            'Alasan Penolakan',
            'Catatan',
            'Dibuat Pada',
        ];
    }
    
    public function collection()
    {
        return $this->peminjaman->map(function ($item, $key) {
            return [
                $key + 1,
                $item->mahasiswa->nama,
                $item->mahasiswa->npm,
                $item->mahasiswa->email,
                $item->barang->nama_barang,
                $item->jumlah,
                $item->tanggal_pinjam?->format('d-m-Y'),
                $item->tanggal_kembali_estimasi?->format('d-m-Y'),
                $item->tanggal_kembali_aktual?->format('d-m-Y'),
                ucfirst($item->status),
                $item->alasan_penolakan,
                $item->catatan,
                $item->created_at->format('d-m-Y H:i'),
            ];
        });
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF4472C4']]],
        ];
    }
}
```

### Step 3: Add Export Route & Controller Method
```php
// routes/web.php

Route::prefix('mahasiswa')->name('mahasiswa.')->middleware('auth')->group(function () {
    // ... existing routes
    Route::get('peminjaman/export', [PeminjamanController::class, 'export'])->name('peminjaman.export');
});

Route::prefix('staff')->name('staff.')->middleware('auth')->group(function () {
    // ... existing routes
    Route::get('peminjaman/export', [PeminjamanApprovalController::class, 'export'])->name('peminjaman.export');
});
```

```php
// app/Http/Controllers/PeminjamanController.php

use App\Exports\PeminjamanExport;
use Maatwebsite\Excel\Facades\Excel;

public function export()
{
    $user = auth()->user();
    $mahasiswa = Mahasiswa::where('email', $user->email)->first();
    
    if (!$mahasiswa) {
        return back()->with('error', 'Data mahasiswa tidak ditemukan');
    }
    
    $peminjaman = Peminjaman::where('mahasiswa_id', $mahasiswa->id)->get();
    
    return Excel::download(
        new PeminjamanExport($peminjaman),
        'Riwayat-Peminjaman-' . now()->format('d-m-Y') . '.xlsx'
    );
}
```

### Step 4: Add Export Button di View
```blade
<!-- resources/views/dashboard/mahasiswa.blade.php -->

<a href="{{ route('mahasiswa.peminjaman.export') }}" class="btn btn-success">
    <i class="fas fa-file-excel"></i> Export Excel
</a>
```

---

## 📝 TIPS IMPLEMENTASI

### Urutan Implementasi:
1. **Search & Filter** - Implementasikan di semua dashboard (1-2 hari)
2. **Stok Management** - Update stok otomatis (1 hari)
3. **Activity Log** - Create trait & implement (1-2 hari)
4. **Export Excel** - Setup & implement (1 hari)
5. **Testing** - Test semua feature (1 hari)

### Testing Checklist:
- [ ] Search filtering works correctly
- [ ] Stock updates correctly when approved
- [ ] Stock restored when returned
- [ ] Activity logs recorded for all actions
- [ ] Export file generated correctly
- [ ] All role permissions working

### Database Commands:
```bash
# Run migrations
php artisan migrate

# Rollback jika ada error
php artisan migrate:rollback

# Create model + migration
php artisan make:model ActivityLog -m
```

Semoga bermanfaat! 🚀
