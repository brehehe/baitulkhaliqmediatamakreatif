<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['namespace' => 'App\Http\Livewire\Auth'], function(){

    // Daftar
    // Route::get('/register', \Register::class);

    // Login
    Route::get('/login', \Login::class)->name('login');

});

Route::group(['middleware' => 'auth', 'namespace' => 'App\Http\Livewire\Admin'], function () {

    // Halaman Dashboard
    Route::get('/admin', \Dashboard\Dashboard::class);

    // Halaman Tentang
    Route::get('/admin/about/{type}', \Tentang\Tentang::class);
    Route::get('/admin/about/{type}/edit', \Tentang\Edit::class);

    // Halaman Agenda
    Route::get('/admin/agenda', \Agenda\Agenda::class);

    // Halaman Jum'at
    Route::get('/admin/jumat', \Jumat\Jumat::class);

    // Halaman Berita
    Route::get('/admin/berita/{type}', \Berita\Berita::class);

    // Halaman Galeri
    Route::get('/admin/galeri/{type}', \Galeri\Galeri::class);

    // Halaman Laporan
    Route::get('/admin/laporan/infaq', \Laporan\Infaq::class);
    // Route::get('/admin/laporan/donatur', \Laporan\Donatur::class);

    // Halaman Pengumuman
    Route::get('/admin/pengumuman/{type}', \Pengumuman\Pengumuman::class);

    // Halaman Progress
    Route::get('/admin/progress/{type}', \Progress\Progress::class);

    // Halaman Konfigurasi
    Route::get('/admin/konfigurasi', \Konfigurasi\Konfigurasi::class);

});

Route::group(['namespace' => 'App\Http\Livewire\Main'], function () {

    // Halaman Utama
    Route::get('/', \Main\Index::class);

    // Halaman Tentang
    Route::get('/tentang/profil', \Tentang\Profil::class);
    Route::get('/tentang/logo', \Tentang\Logo::class);

    // Halaman Progress
    Route::get('/progress-pembangunan', \Progress\Progress::class);

    // Halaman Bidang
    Route::get('/bidang/dewan-pengurus', \Bidang\DewanPengurus::class);
    Route::get('/bidang/sekretariat', \Bidang\Sekretariat::class);

    // Halaman Agenda Kegiatan
    Route::get('/agenda-kegiatan', \Agenda\Agenda::class);

    // Halaman Jum'at
    Route::get('/jumat', \Jumat\Jumat::class);

    // Halaman Jadwal Sholat
    Route::get('/jadwal-sholat', \Sholat\Sholat::class);

    // Halaman Berita
    Route::get('/berita', \Berita\Berita::class);
    Route::get('/berita/{slug}', \Berita\Detail::class);

    // Halaman Galeri
    Route::get('/galeri', \Galeri\Galeri::class);
    Route::get('/galeri/{slug}', \Galeri\Detail::class);

    // Halaman Laporan
    Route::get('/laporan/infaq', \Laporan\Infaq::class);
    Route::get('/laporan/donatur', \Laporan\Donatur::class);

    // Halaman Laporan
    Route::get('/pengumuman', \Pengumuman\Pengumuman::class);
    Route::get('/pengumuman/{slug}', \Pengumuman\Detail::class);

});