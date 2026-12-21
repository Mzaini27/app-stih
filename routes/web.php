<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'beranda')->name('home');
Route::view('/profil-akademik', 'profil-akademik')->name('profile');
Route::view('/berita-pengumuman', 'berita-pengumuman')->name('news');
Route::view('/layanan-bantuan-hukum', 'layanan-bantuan-hukum')->name('legal-services');
Route::view('/login', 'login-admin-editor')->name('login');
Route::view('/panel-admin', 'panel-admin')->name('admin.dashboard');
