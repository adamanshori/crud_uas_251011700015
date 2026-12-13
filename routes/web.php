<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JadwalKeretaController;
use Illuminate\Support\Facades\Route;

// Halaman depan publik (tanpa login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'sendContact'])->name('contact.send');
Route::get('/jadwal/{jadwal}', [JadwalKeretaController::class, 'show'])->name('jadwal.show');

// Autentikasi (login username + password)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Area admin (wajib login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.jadwal.index'));
    Route::get('/jadwal/export-pdf', [JadwalKeretaController::class, 'exportPdf'])->name('jadwal.export-pdf');
    Route::resource('jadwal', JadwalKeretaController::class)->except(['show']);
});
