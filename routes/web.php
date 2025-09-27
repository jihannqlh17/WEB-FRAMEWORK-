<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return view('hello'); 
});

Route::get('/mahasiswa/{nama}', function ($nama) {
    return "Tampilkan data mahasiswa bernama $nama";
});

Route::get('/stok_barang/{jenis?}/{merek?}', function ($a = 'smartphone', $b = 'samsung') {
    return "Cek sisa stok untuk $a $b";
});

Route::prefix('/admin')->group(function () {
    Route::get('/mahasiswa', function () {
        return "<h1>Daftar Mahasiswa</h1>";
    });
    Route::get('/dosen', function () {
        return "<h1>Daftar Dosen</h1>";
    });
    Route::get('/karyawan', function () {
        return "<h1>Daftar Karyawan</h1>";
    });
}); 

Route::prefix('/')->group(function () {
    Route::get('/', function () {
        return "Selamat datang di Halaman Utama!";
    })->name('home');

    Route::get('/tentang', function () {
        return "Ini adalah halaman Tentang Kami.";
    })->name('about');

    Route::get('/program', function () {
        return "Program Kami: Belajar Laravel itu asik!";
    })->name('program');

    Route::get('/tim-kami', function () {
        return "Kenalan sama Tim Kami: Kami siap membantu kamu!";
    })->name('our-team');

    Route::get('/kontak', function () {
        return "Hubungi kami di: kontak@webapp.com";
    })->name('contact');
});

// Route dengan parameter ID untuk program
Route::get('/program/{id}', function ($id) {
    return "Detail Program dengan ID: " . $id;
})->whereNumber('id');

Route::redirect('/tim', '/tim-kami');
Route::fallback(function () {
    return "404 - Halaman tidak ditemukan!";
});