<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;  // ← TAMBAH BARIS INI kalau belum ada
// =========================================
// HALAMAN PUBLIK (sementara welcome default)
// =========================================
Route::get('/', function () {
    return view('welcome');
})->name('home');

// =========================================
// AUTH (Tailwind + Breeze)
// =========================================
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Logout route untuk layout Blade tradisional (admin)
Route::post('/logout', function () {
    Auth::guard('web')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->middleware('auth')->name('logout');

// =========================================
// ADMIN ROUTES (Tailwind + Livewire)
// =========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // ✅ DITAMBAHKAN: Route Kategori (Livewire full-page component)
    Route::get('/kategori', \App\Livewire\Admin\Kategori\ListKategori::class)->name('kategori.index');

    // Master Data Routes (akan diisi di Step 7.B)
    // Route::resource('layanan', LayananController::class);
    // dst...
});

// =========================================
// ROUTE TEST UNTUK MIDDLEWARE ROLE
// =========================================
Route::middleware(['auth', 'staff'])->group(function () {
    Route::get('/staff/test', function () {
        return '✅ Halo Staff! Middleware staff BEKERJA.';
    })->name('staff.test');
});

Route::middleware(['auth', 'pelanggan'])->group(function () {
    Route::get('/pelanggan/test', function () {
        return '✅ Halo Pelanggan! Middleware pelanggan BEKERJA.';
    })->name('pelanggan.test');
});

require __DIR__.'/auth.php';
