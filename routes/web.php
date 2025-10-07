<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Beranda');
});
Route::get('/profil', function () {
    return view('Profil');
});
Route::get('/eskul', function () {
    return view('eskul');
});
Route::get('/Berita', function () {
    return view('Berita');
});
Route::get('/Galeri', function () {
    return view('Galeri');
});
