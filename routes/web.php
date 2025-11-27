<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\Admin\KategoriController; // Digunakan untuk Manajemen Kategori

// Halaman utama (Guest)
Route::get('/', [GuestController::class, 'homepage'])->name('homepage');

// Halaman detail kategori (guest)
Route::get('/categories/{slug}', [GuestController::class, 'categoryDetail'])->name('categories.show');

// Halaman detail berita (guest)
Route::get('/berita/{post}', [GuestController::class, 'postDetail'])->name('guest.post.show');

// --- 🔐 Autentikasi ---
// Rute untuk login/logout admin
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute untuk registrasi admin (Jika diperlukan)
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// --- 👤 Autentikasi User (Guest yang ingin like & comment) ---
Route::get('/user/login', [UserAuthController::class, 'showLoginForm'])->name('user.login');
Route::post('/user/login', [UserAuthController::class, 'login'])->name('user.login.submit');
Route::get('/user/register', [UserAuthController::class, 'showRegisterForm'])->name('user.register');
Route::post('/user/register', [UserAuthController::class, 'register'])->name('user.register.submit');
Route::post('/user/logout', [UserAuthController::class, 'logout'])->name('user.logout');

// --- ❤️ Interaksi Foto (Like & Comment, butuh login user) ---
Route::middleware('auth:user')->group(function () {
    Route::post('/foto/{foto}/like', [\App\Http\Controllers\FotoInteractionController::class, 'like'])->name('foto.like');
    Route::post('/foto/{foto}/comment', [\App\Http\Controllers\FotoInteractionController::class, 'comment'])->name('foto.comment');
});

// --- 🛡️ Rute Admin (Membutuhkan Login Petugas) ---
Route::middleware(['auth:petugas'])->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // --- Manajemen Foto (Menggunakan AdminController) ---
    Route::get('/manajemen-foto', [AdminController::class, 'manajemenFoto'])->name('admin.manajemen-foto');

    // --- Manajemen Berita (Menggunakan PostController) ---
    Route::get('/manajemen-post', [PostController::class, 'index'])->name('admin.manajemen-post');
    Route::post('/post', [PostController::class, 'store'])->name('admin.post.store');
    Route::put('/post/{post}', [PostController::class, 'update'])->name('admin.post.update');
    Route::delete('/post/{post}', [PostController::class, 'destroy'])->name('admin.post.destroy');

    // PERBAIKAN UTAMA: Mengubah nama rute dari 'admin.foto.simpan' menjadi 'admin.foto.store'
    // URI juga disederhanakan dari '/foto/simpan' menjadi '/foto'
    Route::post('/foto', [AdminController::class, 'storeFoto'])->name('admin.foto.store');

    // Rute lainnya untuk Foto
    Route::put('/foto/{id}', [AdminController::class, 'updateFoto'])->name('admin.foto.update');
    // PERBAIKAN: Mengubah nama rute dari 'admin.foto.hapus' menjadi 'admin.foto.destroy' (standar Laravel)
    Route::delete('/foto/{foto}', [AdminController::class, 'hapusFoto'])->name('admin.foto.destroy');
    Route::put('/foto/status/{id}', [AdminController::class, 'updateStatus'])->name('admin.foto.update-status');


    // --- Manajemen Kategori (Menggunakan KategoriController) ---

    // 1. Index/Tampilan Daftar Kategori
    Route::get('/manajemen-kategori', [KategoriController::class, 'index'])->name('admin.manajemen-kategori');

    // 2. Simpan Kategori Baru
    // PERBAIKAN: Mengubah nama rute dari 'admin.kategori.simpan' menjadi 'admin.kategori.store'
    Route::post('/kategori', [KategoriController::class, 'store'])->name('admin.kategori.store');

    // 3. Update Kategori
    Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('admin.kategori.update');

    // 4. Hapus Kategori
    // PERBAIKAN: Mengubah nama rute dari 'admin.kategori.hapus' menjadi 'admin.kategori.destroy'
    Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('admin.kategori.destroy');


    // --- PENAMBAHAN ROUTE UNTUK PENGATURAN ---
    Route::get('/pengaturan', [AdminController::class, 'pengaturan'])->name('admin.pengaturan');
    Route::post('/pengaturan', [AdminController::class, 'updatePengaturan'])->name('admin.pengaturan.update');
});
