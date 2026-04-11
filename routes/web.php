<?php

use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    return view('home');
});

Route::get('/pesanan', function () {
    return view('halaman_pesanan');
});

Route::redirect('/','home');

Route::get('/produk', function () {
    return view('produk');
});

// Route::get('/home', function () {
//     return view('home');
// });