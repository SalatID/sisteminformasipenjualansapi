<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminCotroller;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\PermisionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PesilatController;
use App\Http\Controllers\KandangController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\SapiController;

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

Route::get('/', [WebController::class, 'index']);
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'procLogin'])->name('proc.login');
Route::post('/register/newpassword', [UserManagementController::class, 'newPassword'])->name('newpassword');
Route::post('/forgot/password', [UserManagementController::class, 'procForgotPassword'])->name('proc.forgot.password');
Route::get('/forgot/password', [UserManagementController::class, 'forgotPassword'])->name('forgot.password');

Route::group(['middleware' => ['auth']], function () {
    Route::get('/dashboard', [AdminCotroller::class, 'dashboard'])->name('dashboard');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('roles', RoleController::class);
    
    Route::resource('peserta', PesilatController::class);
    Route::post('/peserta/filter', [PesilatController::class, 'applyFilter'])->name('peserta.filter');
    Route::get('/peserta/filter/reset', [PesilatController::class, 'applyFilter'])->name('peserta.filter.reset');

    Route::resource('kontingen', PesilatController::class);
    Route::post('/kontingen/filter', [PesilatController::class, 'applyFilter'])->name('kontingen.filter');
    Route::get('/kontingen/filter/reset', [PesilatController::class, 'applyFilter'])->name('kontingen.filter.reset');

    Route::resource('kategori_usia', PesilatController::class);
    Route::post('/kategori_usia/filter', [PesilatController::class, 'applyFilter'])->name('kategori_usia.filter');
    Route::get('/kategori_usia/filter/reset', [PesilatController::class, 'applyFilter'])->name('kategori_usia.filter.reset');

    Route::resource('kategori_tanding', PesilatController::class);
    Route::post('/kategori_tanding/filter', [PesilatController::class, 'applyFilter'])->name('kategori_tanding.filter');
    Route::get('/kategori_tanding/filter/reset', [PesilatController::class, 'applyFilter'])->name('kategori_tanding.filter.reset');

    Route::resource('kategori_berat_badan', PesilatController::class);
    Route::post('/kategori_berat_badan/filter', [PesilatController::class, 'applyFilter'])->name('kategori_berat_badan.filter');
    Route::get('/kategori_berat_badan/filter/reset', [PesilatController::class, 'applyFilter'])->name('kategori_berat_badan.filter.reset');


    Route::resource('users', UserManagementController::class);
    Route::resource('permissions', PermisionController::class);
    Route::get('/register/resend/link/{token}', [UserManagementController::class, 'resendActivationLink'])->name('users.resend.activation.link');
    
    // Kandang Management
    Route::resource('kandang', KandangController::class);
    
    // Pelanggan Management
    Route::resource('pelanggan', PelangganController::class);
    
    // Pembayaran Management
    Route::resource('pembayaran', PembayaranController::class);
    
    // Penjualan Management
    Route::resource('penjualan', PenjualanController::class);
    
    // Sapi Management
    Route::resource('sapi', SapiController::class);
    
    // Laporan
    Route::get('/laporan/penjualan', [LaporanController::class, 'penjualan'])->name('laporan.penjualan');
    Route::get('/laporan/pembayaran', [LaporanController::class, 'pembayaran'])->name('laporan.pembayaran');
    Route::get('/laporan/belum-lunas', [LaporanController::class, 'belumLunas'])->name('laporan.belum-lunas');
    
    /*
        GET           /users                      index   users.index
        GET           /users/create               create  users.create
        POST          /users                      store   users.store
        GET           /users/{user}               show    users.show
        GET           /users/{user}/edit          edit    users.edit
        PUT|PATCH     /users/{user}               update  users.update
        DELETE        /users/{user}               destroy users.destroy
     */
    
});
