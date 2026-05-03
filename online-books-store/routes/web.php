<?php

use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\DashboardBukuPinjamanController;
use App\Http\Controllers\DashboardConfirmController;
use App\Http\Controllers\DashboardFavorite;
use App\Models\Category;

use App\Http\Controllers\DashboardPostController;
use App\Http\Controllers\DashboardProfilController;
use App\Http\Controllers\DashboardTambahPetugasController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PinjamController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UlasanAplikasiController;
use App\Models\ulasanAplikasi;
use Illuminate\Support\Facades\Route;
use Monolog\Handler\RotatingFileHandler;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index']);

// mengambil semua postingan
Route::get('/blog', [PostController::class, "index"]);

Route::resource('/posts', PostController::class)->middleware('custom.auth');
Route::post('/pinjam', [PostController::class, "pinjam"]);

Route::get('/categories', function () {
    return view('/categories', [ 
        "title" => "Post Categories",
        'active' => 'categories',
        "categories" => Category::all()
    ]);
});

Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout']);

Route::get('/register', [RegisterController::class, 'index'])->middleware('guest');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/register/admin', [RegisterController::class, 'indexAdmin'])->middleware('guest');
Route::post('/register/admin', [RegisterController::class, 'storeAdmin']);

Route::get('/dashboard', function() {
    return view('dashboard.index');
})->middleware('auth');

Route::get('/dashboard/posts/checkSlug', [DashboardPostController::class, 'checkSlug'])->middleware('auth');
Route::resource('/dashboard/posts', DashboardPostController::class)->middleware('auth');

Route::get('/dashboard/categories/checkSlug', [AdminCategoryController::class, 'checkSlug'])->middleware('auth');
Route::resource('/dashboard/categories', AdminCategoryController::class)->except('show')->middleware('adminDanPetugas');

Route::resource('/dashboard/tambahPetugas', DashboardTambahPetugasController::class)->middleware('admin');
Route::delete('/dashboard/hapusPetugas/{id}', [DashboardTambahPetugasController::class, 'destroy'])->middleware('admin');

Route::resource('/dashboard/confirm', DashboardConfirmController::class)->middleware('adminDanPetugas');
Route::put('/dashboard/confirm/{id}', [DashboardConfirmController::class, 'update'])->middleware('adminDanPetugas');

Route::resource('/dashboard/profil', DashboardProfilController::class)->middleware('auth');

Route::resource('/dashboard/bukuPinjaman', DashboardBukuPinjamanController::class)->middleware('auth');
Route::post('/dashboard/bukuPinjaman/{id}', [DashboardBukuPinjamanController::class, 'store']);
Route::delete('/dashboard/hapusFavorite/{id}', [DashboardBukuPinjamanController::class, 'hapusFavorite']);
Route::get('/dashboard/buktiPeminjaman/{id}', [DashboardBukuPinjamanController::class, 'buktiPeminjaman']);
Route::delete('/dashboard/hapusPinjaman/{id}', [DashboardBukuPinjamanController::class, 'destroy']);

Route::resource('/dashboard/favorite', DashboardFavorite::class)->middleware('auth');

Route::resource('/tambahUlasanAplikasi', UlasanAplikasiController::class)->middleware('auth');
Route::post('/tambahUlasanAplikasi', [UlasanAplikasiController::class, 'store']);

Route::get('/pesan', function () {
    return view('/pesanLogin');
});