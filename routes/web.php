<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Portal\PortalAuthController;
use App\Http\Controllers\Portal\PortalDashboardController;
use App\Http\Controllers\Portal\PortalProfileController;
use App\Http\Controllers\Portal\PortalTagihanController;




/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});




/*
|--------------------------------------------------------------------------
| GUEST
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [
        LoginController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        LoginController::class,
        'login'
    ])->name('login.process');
});


/*
|--------------------------------------------------------------------------
| AUTHENTICATED
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [
        DashboardController::class,
        'index'
    ])->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [
        LoginController::class,
        'logout'
    ])->name('logout');


    /*
    |--------------------------------------------------------------------------
    | PELANGGAN
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'pelanggan',
        PelangganController::class
    );


    /*
    |--------------------------------------------------------------------------
    | GENERATE INVOICE DARI PELANGGAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/pelanggan/{pelanggan}/generate-invoice',
        [InvoiceController::class, 'create']
    )->name('pelanggan.invoice.create');

    Route::post(
        '/pelanggan/{pelanggan}/generate-invoice',
        [InvoiceController::class, 'store']
    )->name('pelanggan.invoice.store');


    Route::post(
        '/pelanggan/{id}/reset-password',
        [PelangganController::class, 'resetPassword']
    )->name('pelanggan.reset-password');

    /*
    |--------------------------------------------------------------------------
    | INVOICE
    |--------------------------------------------------------------------------
    */

    // Daftar invoice
    Route::get(
        '/invoice',
        [InvoiceController::class, 'index']
    )->name('invoice.index');


    // Generate invoice seluruh pelanggan aktif untuk bulan berjalan
    Route::post(
        '/invoice/generate-bulan-ini',
        [InvoiceController::class, 'generateBulanIni']
    )->name('invoice.generate-bulan-ini');


    // Edit invoice / pembayaran
    Route::get(
        '/invoice/{id}/edit',
        [InvoiceController::class, 'edit']
    )->name('invoice.edit');

    Route::put(
        '/invoice/{id}',
        [InvoiceController::class, 'update']
    )->name('invoice.update');


    // Bayar invoice
    Route::get(
        '/invoice/{id}/bayar',
        [InvoiceController::class, 'bayar']
    )->name('invoice.bayar');


    // Batalkan pembayaran
    Route::get(
        '/invoice/{id}/batal',
        [InvoiceController::class, 'batal']
    )->name('invoice.batal');


    // Cetak invoice
    Route::get(
        '/invoice/{id}/cetak',
        [InvoiceController::class, 'cetak']
    )->name('invoice.cetak');


    // Hapus invoice
    Route::delete(
        '/invoice/{id}',
        [InvoiceController::class, 'destroy']
    )->name('invoice.destroy');


    /*
    |--------------------------------------------------------------------------
    | PENGELUARAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/pengeluaran',
        [PengeluaranController::class, 'index']
    )->name('pengeluaran.index');

    Route::get(
        '/pengeluaran/create',
        [PengeluaranController::class, 'create']
    )->name('pengeluaran.create');

    Route::post(
        '/pengeluaran',
        [PengeluaranController::class, 'store']
    )->name('pengeluaran.store');

    Route::get(
        '/pengeluaran/{id}/edit',
        [PengeluaranController::class, 'edit']
    )->name('pengeluaran.edit');

    Route::put(
        '/pengeluaran/{id}',
        [PengeluaranController::class, 'update']
    )->name('pengeluaran.update');

    Route::delete(
        '/pengeluaran/{id}',
        [PengeluaranController::class, 'destroy']
    )->name('pengeluaran.destroy');


    /*
    |--------------------------------------------------------------------------
    | LAPORAN KEUANGAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/laporan/keuangan',
        [LaporanController::class, 'keuangan']
    )->name('laporan.keuangan');
});



/*
|--------------------------------------------------------------------------
| PORTAL PELANGGAN DS.NET
|--------------------------------------------------------------------------
*/

Route::prefix('portal')->name('portal.')->group(function () {

    // Landing page portal
    Route::get('/', function () {
        return view('portal.landing');
    })->name('landing');

    // Login pelanggan
    Route::get('/login', [
        PortalAuthController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        PortalAuthController::class,
        'login'
    ])->name('login.process');

    // Logout pelanggan
    Route::post('/logout', [
        PortalAuthController::class,
        'logout'
    ])->name('logout');

    // Halaman yang hanya bisa diakses pelanggan yang sudah login
    Route::middleware('portal.auth')->group(function () {

        Route::get('/dashboard', [
            PortalDashboardController::class,
            'index'
        ])->name('dashboard');

        Route::get('/profile', [
            PortalProfileController::class,
            'index'
        ])->name('profile');

        Route::put('/profile', [
            PortalProfileController::class,
            'update'
        ])->name('profile.update');

        Route::get('/tagihan', [
            PortalTagihanController::class,
            'index'
        ])->name('tagihan');
    });
});
