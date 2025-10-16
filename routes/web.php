<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ekstrakulikulercontroller;
use App\Http\Controllers\galericontroller;

Route::get('/', function () {
    return view('index');
});
Route::get('/profil', function () {
    return view('profil');
});
Route::get('/programkeahlian', function () {
    return view('programkeahlian');
});
Route::get('/ekstrakulikuler', function () {
    return view('ekstrakulikuler');
});
Route::get('/galeri', function () {
    return view('galeri');
});
Route::get('/berita', function () {
    return view('berita');
});


// Route::get('/berita', [beritacontroller::class, 'index']);

//Rute ekskul
//Route::resource('ekskul', ekstrakulikulercontroller::class);
//Route get::('/ekstrakulikuler', [ekstrakulikulercontroller::class, 'ekstrakulikuler'])->name('ekstrakulikuler');

//Route::get('/ekstrakulikuler', [ekstrakulikulercontroller::class, 'eskul'])->name('ekstrakulikuler');
//Route::get('/galeri', [galericontroller::class, 'index']);