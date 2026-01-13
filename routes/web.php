<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda');
});

Route::get('/profil', fn () => view('profil'));

Route::get('/berita', fn () => view('berita'));

Route::get('/kontak', fn () => view('kontak'));

// Detail berita Class Meeting
Route::get('/berita/class-meeting', function () {
    return view('berita.show');
})->name('berita.class-meeting');

// Detail berita CILUKBA
Route::get('/berita/cilukba', function () {
    return view('berita.view');
})->name('berita.cilukba');




