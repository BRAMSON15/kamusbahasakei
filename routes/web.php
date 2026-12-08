<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KataController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\FavoritController;
use App\Http\Controllers\Admin\KataController as AdminKataController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\PenggunaController as AdminPenggunaController;
use App\Http\Controllers\Admin\KomentarController as AdminKomentarController;
use App\Http\Controllers\Admin\PengaturanController as AdminPengaturanController;

// Authentication Routes
Auth::routes();

// Public Routes
Route::get('/', [HomeController::class, 'beranda'])->name('beranda');
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Kamus Routes
Route::prefix('kamus')->name('kamus.')->group(function () {
    Route::get('/', [KataController::class, 'index'])->name('index');
    Route::get('/search', [KataController::class, 'search'])->name('search');
    Route::get('/{kata}', [KataController::class, 'show'])->name('show');
    Route::post('/{kata}/komentar', [KataController::class, 'storeKomentar'])->name('komentar.store');
});

// Kategori Routes
Route::prefix('kategori')->name('kategori.')->group(function () {
    Route::get('/', [KategoriController::class, 'index'])->name('index');
    Route::get('/{kategori}', [KategoriController::class, 'show'])->name('show');
});

// Favorit Routes (Authenticated)
Route::middleware('auth')->prefix('favorit')->name('favorit.')->group(function () {
    Route::get('/', [FavoritController::class, 'index'])->name('index');
    Route::post('/{kata}/toggle', [FavoritController::class, 'toggle'])->name('toggle');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Admin Login Routes (accessible without authentication)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminController::class, 'login']);
    });
    
    // Protected Admin Routes (require admin authentication)
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
        
        // Admin Kata Management
        Route::resource('kata', AdminKataController::class)->parameters(['kata' => 'kata:id']);
        Route::post('/kata/{kata:id}/toggle-status', [AdminKataController::class, 'toggleStatus'])->name('kata.toggle-status');
        Route::post('/kata/{kata:id}/duplicate', [AdminKataController::class, 'duplicate'])->name('kata.duplicate');
        
        // Admin Kategori Management
        Route::resource('kategori', AdminKategoriController::class)->parameters(['kategori' => 'kategori:id']);
        
        // Admin Pengguna Management
        Route::resource('pengguna', AdminPenggunaController::class)->parameters(['pengguna' => 'pengguna:id']);
        
        // Admin Komentar Management
        Route::resource('komentar', AdminKomentarController::class)->except(['show'])->parameters(['komentar' => 'komentar:id']);
        Route::post('/komentar/{komentar:id}/approve', [AdminKomentarController::class, 'approve'])->name('komentar.approve');
        Route::post('/komentar/{komentar:id}/reject', [AdminKomentarController::class, 'reject'])->name('komentar.reject');
        
        // Admin Pengaturan
        Route::get('/pengaturan', [AdminPengaturanController::class, 'index'])->name('pengaturan.index');
        Route::put('/pengaturan', [AdminPengaturanController::class, 'update'])->name('pengaturan.update');
        Route::put('/pengaturan/profil', [AdminPengaturanController::class, 'updateProfile'])->name('pengaturan.profile');
        
        // Admin Statistik
        Route::get('/statistik', [AdminController::class, 'statistik'])->name('statistik.index');
    });
});
