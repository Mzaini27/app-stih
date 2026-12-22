<?php

use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\LegalServiceController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\ProdiController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/profil-akademik', [PublicPageController::class, 'profile'])->name('profile');
Route::get('/berita-pengumuman', [PublicPageController::class, 'news'])->name('news');
Route::get('/layanan-bantuan-hukum', [PublicPageController::class, 'legalServices'])->name('legal-services');
Route::get('/berita/{slug}', [PublicPageController::class, 'beritaDetail'])->name('berita.show');
Route::get('/pengumuman/{slug}', [PublicPageController::class, 'pengumumanDetail'])->name('pengumuman.show');
Route::get('/layanan-hukum/{slug}', [PublicPageController::class, 'legalDetail'])->name('legal-service.show');

Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->name('login.store')->middleware('throttle:10,1');
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'role:admin,editor'])->prefix('admin')->group(function () {
    Route::get('/panel', DashboardController::class)->name('admin.dashboard');

    Route::resource('beritas', BeritaController::class)->parameters(['beritas' => 'item'])->names('admin.beritas');
    Route::resource('pengumumans', PengumumanController::class)->parameters(['pengumumans' => 'item'])->names('admin.pengumumans');
    Route::resource('legal-services', LegalServiceController::class)->parameters(['legal-services' => 'item'])->names('admin.legal-services');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::resource('prodis', ProdiController::class)->parameters(['prodis' => 'item'])->names('admin.prodis');
    Route::resource('fasilitas', FasilitasController::class)->parameters(['fasilitas' => 'item'])->names('admin.fasilitas');
    Route::resource('users', UserController::class)->parameters(['users' => 'item'])->names('admin.users');
});
