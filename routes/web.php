<?php

use Illuminate\Support\Facades\Route;

// ====== HALAMAN UTAMA ======
Route::view('/', 'home')->name('home');

// ====== PROFIL ======
Route::view('/profil/sejarah', 'profil.sejarah')->name('profil.sejarah');
Route::view('/profil/keunggulan', 'profil.keunggulan')->name('profil.keunggulan');
Route::view('/profil/tatatertib', 'profil.tatatertib')->name('profil.tatatertib');
Route::view('/profil/visimisi', 'profil.visimisi')->name('profil.visimisi');
Route::view('/profil/fasilitas', 'profil.fasilitas')->name('profil.fasilitas');

// ====== GALERI ======
Route::view('/galeri', 'galeri.index')->name('galeri.index');

// ====== BERITA ======
Route::view('/berita', 'berita')->name('berita');

// ====== PSB (PENERIMAAN SANTRI BARU) ======
Route::get('/psb', function () {
    return view('psb.index');
});

Route::get('/psb/syarat', function () {
    return view('psb.syarat');
});

Route::get('/psb/jadwal', function () {
    return view('psb.jadwal');
});

Route::get('/psb/materi', function () {
    return view('psb.materi');
});

Route::get('/psb/kontak', function () {
    return view('psb.kontak');
});

// ====== TAMBAHAN MENU LAIN (JIKA ADA) ======
// Misal: Route::view('/pendidikan', 'pendidikan.index')->name('pendidikan.index');
