<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/anggota', function () {
    return view('anggota.anggota');
});

Route::get('/album', function () {
    return view('album.album');
});

Route::get('/detail-album', function () {
    return view('album.detail');
});

Route::get('/kegiatan', function () {
    return view('kegiatan.kegiatan');
});
