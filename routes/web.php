<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodRecallController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PerencanaanController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TemplatePorsiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/akun-saya', [AccountController::class, 'edit'])->name('akun.edit');
    Route::patch('/akun-saya', [AccountController::class, 'update'])->name('akun.update');

    Route::middleware('permission:pasien')->group(function () {
        Route::resource('pasien', PasienController::class)->except(['show', 'edit', 'create']);
    });

    Route::middleware('permission:perencanaan')->group(function () {
        Route::prefix('perencanaan')->name('perencanaan.')->group(function () {
            Route::get('/buat', [PerencanaanController::class, 'create'])->name('create');
            Route::post('/', [PerencanaanController::class, 'store'])->name('store');
            Route::get('/{perencanaan}', [PerencanaanController::class, 'show'])->name('show');
            Route::patch('/{perencanaan}', [PerencanaanController::class, 'update'])->name('update');
            Route::get('/{perencanaan}/ubah', [PerencanaanController::class, 'edit'])->name('edit');
            Route::patch('/{perencanaan}/kebutuhan', [PerencanaanController::class, 'updateKebutuhan'])->name('update-kebutuhan');
            Route::post('/{perencanaan}/tambah-bahan-lain', [PerencanaanController::class, 'tambahBahanLain'])->name('tambah-bahan-lain');
            Route::get('/{perencanaan}/cetak', [PerencanaanController::class, 'cetak'])->name('cetak');
            Route::patch('/{perencanaan}/teks-override', [PerencanaanController::class, 'updateTeksOverride'])->name('teks-override');
            Route::delete('/{perencanaan}', [PerencanaanController::class, 'destroy'])->name('destroy');
        });

        Route::get('/riwayat', [PerencanaanController::class, 'riwayat'])->name('riwayat.index');
    });

    Route::middleware('permission:food-recall')->group(function () {
        Route::prefix('food-recall')->name('food-recall.')->group(function () {
            Route::get('/', [FoodRecallController::class, 'index'])->name('index');
            Route::get('/buat', [FoodRecallController::class, 'create'])->name('create');
            Route::post('/', [FoodRecallController::class, 'store'])->name('store');
            Route::get('/{foodRecall}', [FoodRecallController::class, 'show'])->name('show');
            Route::delete('/{foodRecall}', [FoodRecallController::class, 'destroy'])->name('destroy');
        });
    });

    Route::middleware('permission:master-data')->group(function () {
        Route::prefix('template-porsi')->name('template-porsi.')->group(function () {
            Route::get('/', [TemplatePorsiController::class, 'index'])->name('index');
            Route::post('/', [TemplatePorsiController::class, 'store'])->name('store');
            Route::post('/bulk', [TemplatePorsiController::class, 'bulkStore'])->name('bulk-store');
            Route::patch('/{templatePorsi}', [TemplatePorsiController::class, 'update'])->name('update');
            Route::delete('/{templatePorsi}', [TemplatePorsiController::class, 'destroy'])->name('destroy');
            Route::patch('/{templatePorsi}/toggle', [TemplatePorsiController::class, 'toggle'])->name('toggle');
        });

        Route::prefix('master/{slug}')->name('master.')->group(function () {
            Route::get('/', [MasterController::class, 'index'])->name('index');
            Route::post('/', [MasterController::class, 'store'])->name('store');
            Route::patch('/{id}', [MasterController::class, 'update'])->name('update');
            Route::delete('/{id}', [MasterController::class, 'destroy'])->name('destroy');
            Route::patch('/{id}/toggle', [MasterController::class, 'toggle'])->name('toggle');
            Route::post('/reorder', [MasterController::class, 'reorder'])->name('reorder');
        });
    });

    Route::middleware('permission:pengaturan')->group(function () {
        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::post('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
        Route::post('/pengaturan/lokasi', [PengaturanController::class, 'storeLokasi'])->name('pengaturan.lokasi.store');
        Route::patch('/pengaturan/lokasi/{lokasi}', [PengaturanController::class, 'updateLokasi'])->name('pengaturan.lokasi.update');
        Route::delete('/pengaturan/lokasi/{lokasi}', [PengaturanController::class, 'destroyLokasi'])->name('pengaturan.lokasi.destroy');
        Route::post('/pengaturan/bmi-kategori', [PengaturanController::class, 'storeBmiKategori'])->name('pengaturan.bmi-kategori.store');
        Route::patch('/pengaturan/bmi-kategori/{bmiKategori}', [PengaturanController::class, 'updateBmiKategori'])->name('pengaturan.bmi-kategori.update');
        Route::delete('/pengaturan/bmi-kategori/{bmiKategori}', [PengaturanController::class, 'destroyBmiKategori'])->name('pengaturan.bmi-kategori.destroy');
    });

    // Khusus Admin bawaan — tidak bisa diberikan ke role custom apa pun.
    Route::middleware('admin')->group(function () {
        Route::prefix('pengguna')->name('pengguna.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::patch('/{user}', [UserController::class, 'update'])->name('update');
            Route::patch('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('reset-password');
            Route::patch('/{user}/toggle', [UserController::class, 'toggle'])->name('toggle');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('role')->name('role.')->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('index');
            Route::post('/', [RoleController::class, 'store'])->name('store');
            Route::patch('/{role}', [RoleController::class, 'update'])->name('update');
            Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy');
        });
    });
});

// /home (bawaan Laravel / bookmark lama) -> dashboard.
Route::redirect('/home', '/dashboard');

// URL yang tidak dikenal: kalau belum login, wajib login dulu (middleware
// auth mengarahkan ke /login); kalau sudah login, baru tampil 404.
// Harus tetap paling bawah.
Route::fallback(function () {
    abort(404);
})->middleware('auth');
