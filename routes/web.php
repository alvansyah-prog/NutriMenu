<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodRecallController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PerencanaanController;
use App\Http\Controllers\TemplatePorsiController;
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

    Route::resource('pasien', PasienController::class)->except(['show', 'edit', 'create']);

    Route::prefix('perencanaan')->name('perencanaan.')->group(function () {
        Route::get('/buat', [PerencanaanController::class, 'create'])->name('create');
        Route::post('/', [PerencanaanController::class, 'store'])->name('store');
        Route::get('/{perencanaan}', [PerencanaanController::class, 'show'])->name('show');
        Route::patch('/{perencanaan}', [PerencanaanController::class, 'update'])->name('update');
        Route::get('/{perencanaan}/cetak', [PerencanaanController::class, 'cetak'])->name('cetak');
        Route::delete('/{perencanaan}', [PerencanaanController::class, 'destroy'])->name('destroy');
    });

    Route::get('/riwayat', [PerencanaanController::class, 'riwayat'])->name('riwayat.index');

    Route::prefix('food-recall')->name('food-recall.')->group(function () {
        Route::get('/', [FoodRecallController::class, 'index'])->name('index');
        Route::get('/buat', [FoodRecallController::class, 'create'])->name('create');
        Route::post('/', [FoodRecallController::class, 'store'])->name('store');
        Route::get('/{foodRecall}', [FoodRecallController::class, 'show'])->name('show');
        Route::delete('/{foodRecall}', [FoodRecallController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('template-porsi')->name('template-porsi.')->group(function () {
        Route::get('/', [TemplatePorsiController::class, 'index'])->name('index');
        Route::post('/', [TemplatePorsiController::class, 'store'])->name('store');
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

    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::post('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
    Route::post('/pengaturan/lokasi', [PengaturanController::class, 'storeLokasi'])->name('pengaturan.lokasi.store');
    Route::patch('/pengaturan/lokasi/{lokasi}', [PengaturanController::class, 'updateLokasi'])->name('pengaturan.lokasi.update');
    Route::delete('/pengaturan/lokasi/{lokasi}', [PengaturanController::class, 'destroyLokasi'])->name('pengaturan.lokasi.destroy');
});
