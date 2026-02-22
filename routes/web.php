<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\MahasiswaDashboardController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PeminjamanApprovalController;

// ========== PUBLIC ROUTES ==========
Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('auth.login');
    }
    
    // Redirect to dashboard based on user role
    $user = auth()->user();
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->isStaff()) {
        return redirect()->route('staff.dashboard');
    } else {
        return redirect()->route('mahasiswa.dashboard');
    }
})->name('home');

// Fallback route for default 'login' to redirect to 'auth.login'
Route::get('login', function () {
    return redirect()->route('auth.login');
})->name('login');

// ========== AUTH ROUTES ==========
Route::prefix('auth')->name('auth.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
    Route::post('login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
    Route::get('register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
    Route::post('register', [AuthController::class, 'register'])->name('register.post')->middleware('guest');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
});

// ========== NOTIFICATION ROUTES ==========
Route::middleware('auth')->group(function () {
    Route::post('notifications/{id}/mark-as-read', function ($id) {
        auth()->user()->notifications()->find($id)?->markAsRead();
        return back();
    })->name('notifications.mark-as-read');
});

// ========== MAHASISWA ROUTES ==========
Route::prefix('mahasiswa')->name('mahasiswa.')->middleware('auth')->group(function () {
    Route::get('dashboard', [MahasiswaDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('peminjaman/store', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('peminjaman/success', [PeminjamanController::class, 'success'])->name('peminjaman.success');
    Route::get('peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
    Route::get('peminjaman/{peminjaman}/print', [PeminjamanController::class, 'print'])->name('peminjaman.print');
});

// ========== STAFF ROUTES ==========
Route::prefix('staff')->name('staff.')->middleware('auth')->group(function () {
    Route::get('dashboard', [StaffDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('peminjaman/{peminjaman}', [PeminjamanApprovalController::class, 'show'])->name('peminjaman.show');
    Route::post('peminjaman/{peminjaman}/approve', [PeminjamanApprovalController::class, 'approve'])->name('peminjaman.approve');
    Route::post('peminjaman/{peminjaman}/reject', [PeminjamanApprovalController::class, 'reject'])->name('peminjaman.reject');
    Route::post('peminjaman/{peminjaman}/returned', [PeminjamanApprovalController::class, 'markAsReturned'])->name('peminjaman.returned');
});

// ========== ADMIN ROUTES ==========
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('barang', [AdminDashboardController::class, 'indexBarang'])->name('barang.index');
    Route::get('barang/create', [AdminDashboardController::class, 'createBarang'])->name('barang.create');
    Route::post('barang', [AdminDashboardController::class, 'storeBarang'])->name('barang.store');
    Route::get('barang/{barang}/edit', [AdminDashboardController::class, 'editBarang'])->name('barang.edit');
    Route::put('barang/{barang}', [AdminDashboardController::class, 'updateBarang'])->name('barang.update');
    Route::delete('barang/{barang}', [AdminDashboardController::class, 'destroyBarang'])->name('barang.destroy');
    // Admin juga bisa approve/reject
    Route::get('peminjaman/{peminjaman}', [PeminjamanApprovalController::class, 'show'])->name('peminjaman.show');
    Route::post('peminjaman/{peminjaman}/approve', [PeminjamanApprovalController::class, 'approve'])->name('peminjaman.approve');
    Route::post('peminjaman/{peminjaman}/reject', [PeminjamanApprovalController::class, 'reject'])->name('peminjaman.reject');
    Route::post('peminjaman/{peminjaman}/returned', [PeminjamanApprovalController::class, 'markAsReturned'])->name('peminjaman.returned');
});
