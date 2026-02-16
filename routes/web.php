<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;

use App\Http\Controllers\{
    DashboardController,
    PasienController,
    KunjunganController,
    OrderController,
    PembayaranController,
    AnalisController,
    DokterController,
    LaporanController,
    WilayahController
};

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::view('/', 'welcome');

/*
|--------------------------------------------------------------------------
| Wilayah AJAX
|--------------------------------------------------------------------------
*/

Route::prefix('wilayah')->group(function () {
    Route::get('/cities/{province_id}', [WilayahController::class, 'cities']);
    Route::get('/districts/{city_id}', [WilayahController::class, 'districts']);
    Route::get('/villages/{district_id}', [WilayahController::class, 'villages']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);

    /*
    |--------------------------------------------------------------------------
    | Pasien
    |--------------------------------------------------------------------------
    */

    Route::middleware(RoleMiddleware::class . ':admin,analis')->group(function () {
        Route::resource('pasien', PasienController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | Laporan
    |--------------------------------------------------------------------------
    */

    Route::middleware(RoleMiddleware::class . ':admin,analis,dokter')->group(function () {
        Route::get('laporan/hasil/{hasil}', [LaporanController::class, 'hasil']);
    });

});
