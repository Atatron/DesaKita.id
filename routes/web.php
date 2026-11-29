<?php

use App\Http\Controllers\Admin\CrudController;
use App\Http\Controllers\Admin\OperationsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

/* ===== Halaman publik (8 halaman: beranda, profil, infografis, pemerintahan, berita, galpot, pelayanan (login warga ada di sini), kontak) ===== */
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/infografis', [PageController::class, 'infografis'])->name('infografis');
Route::get('/pemerintahan', [PageController::class, 'pemerintahan'])->name('pemerintahan');
Route::get('/berita/{slug?}', [PageController::class, 'berita'])->name('berita');
Route::get('/galpot', [PageController::class, 'galpot'])->name('galpot');
Route::get('/pelayanan', [PageController::class, 'pelayanan'])->name('pelayanan');
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [PageController::class, 'kontakKirim'])->name('kontak.kirim')->middleware('throttle:10,1');
Route::get('/verifikasi/{code}', [PageController::class, 'verifikasi'])->name('verifikasi');
Route::post('/deka', [ServiceController::class, 'deka'])->name('deka')->middleware('throttle:30,1');

/* ===== Akun warga ===== */
Route::redirect('/masuk', '/pelayanan')->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
Route::post('/aktivasi', [AuthController::class, 'activate'])->middleware('auth')->name('aktivasi');
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:warga'])->prefix('pelayanan')->group(function () {
    Route::post('/pengaduan', [ServiceController::class, 'complaint'])->name('pengaduan.kirim');
    Route::post('/surat', [ServiceController::class, 'letter'])->name('surat.kirim');
    Route::post('/surat/{letter}/ajukan-ulang', [ServiceController::class, 'letterResubmit'])->name('surat.ulang');
    Route::post('/voting/{poll}', [ServiceController::class, 'vote'])->name('voting.kirim');
});

/* ===== CMS / Admin ===== */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showAdminLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'adminLogin'])->middleware('throttle:10,1');

    Route::middleware(['auth', 'role:admin,super_admin'])->group(function () {
        Route::get('/', [OperationsController::class, 'dashboard'])->name('dashboard');

        Route::get('/surat', [OperationsController::class, 'letters'])->name('letters');
        Route::post('/surat/{letter}', [OperationsController::class, 'letterAction'])->name('letters.action');
        Route::get('/pengaduan', [OperationsController::class, 'complaints'])->name('complaints');
        Route::post('/pengaduan/{complaint}', [OperationsController::class, 'complaintUpdate'])->name('complaints.update');
        Route::get('/pesan', [OperationsController::class, 'messages'])->name('messages');
        Route::post('/pesan/{message}/baca', [OperationsController::class, 'messageRead'])->name('messages.read');
        Route::delete('/pesan/{message}', [OperationsController::class, 'messageDelete'])->name('messages.delete');

        Route::middleware('role:super_admin')->group(function () {
            Route::get('/pengaturan', [OperationsController::class, 'settings'])->name('settings');
            Route::post('/pengaturan', [OperationsController::class, 'saveSettings'])->name('settings.save');
            Route::get('/voting/{poll}/hasil', [OperationsController::class, 'pollResults'])->name('poll.results');
        });

        Route::get('/r/{resource}', [CrudController::class, 'index'])->name('crud.index');
        Route::get('/r/{resource}/tambah', [CrudController::class, 'create'])->name('crud.create');
        Route::post('/r/{resource}', [CrudController::class, 'store'])->name('crud.store');
        Route::get('/r/{resource}/{id}/ubah', [CrudController::class, 'edit'])->name('crud.edit');
        Route::put('/r/{resource}/{id}', [CrudController::class, 'update'])->name('crud.update');
        Route::delete('/r/{resource}/{id}', [CrudController::class, 'destroy'])->name('crud.destroy');
    });
});
