<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\DownloadController;
use Illuminate\Support\Facades\Route;

// Beranda
Route::get('/', [HomeController::class, 'index'])->name('home');

// Profil Madrasah
Route::prefix('profil')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/guru-staf', [ProfileController::class, 'teachers'])->name('profile.teachers');
    Route::get('/prestasi', [ProfileController::class, 'achievements'])->name('profile.achievements');
    Route::get('/fasilitas', [ProfileController::class, 'facilities'])->name('profile.facilities');
    Route::get('/pesantren-boarding', [ProfileController::class, 'boarding'])->name('profile.boarding');
});

// Berita, Artikel & Agenda
Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('posts.show');

// Galeri Dokumentasi
Route::get('/galeri', [\App\Http\Controllers\GalleryController::class, 'index'])->name('gallery.index');
Route::get('/galeri/{slug}', [\App\Http\Controllers\GalleryController::class, 'show'])->name('gallery.show');

// Pusat Unduhan
Route::get('/unduhan', [DownloadController::class, 'index'])->name('downloads.index');
Route::get('/unduhan/{id}/download', [DownloadController::class, 'download'])->name('downloads.download');

// PPDB Online
Route::prefix('ppdb')->group(function () {
    Route::get('/', [PpdbController::class, 'index'])->name('ppdb.index');
    Route::get('/daftar', [PpdbController::class, 'register'])->name('ppdb.register');
    Route::post('/daftar', [PpdbController::class, 'store'])->name('ppdb.store');
    Route::get('/sukses/{number}', [PpdbController::class, 'success'])->name('ppdb.success');
    Route::get('/cek-status', [PpdbController::class, 'check'])->name('ppdb.check');
    Route::get('/cetak/{number}', [PpdbController::class, 'printProof'])->name('ppdb.print');
});
