<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\DaftarController;
use App\Http\Controllers\MasukController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\BayarController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\XenditWebhookController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminMemberController;
use App\Http\Controllers\AdminTransaksiController;
use App\Http\Controllers\AdminRewardController;
use App\Http\Controllers\AdminPenukaranController;
use App\Http\Controllers\AdminProdukController;
use App\Http\Controllers\AdminPosController;
use App\Http\Controllers\AdminPesananController;
use App\Http\Controllers\AdminMejaController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\AdminKasirController;
use App\Http\Controllers\AdminQrisController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
// QR di meja mengarah ke sini; nomor meja disimpan di sesi lalu diarahkan ke menu
Route::get('/meja/{kode}', [MejaController::class, 'show'])->name('meja');
Route::post('/meja/lepas', [MejaController::class, 'destroy'])->name('meja.lepas');

Route::middleware('guest:member')->group(function () {
    Route::get('/daftar', [DaftarController::class, 'index'])->name('daftar');
    Route::post('/daftar', [DaftarController::class, 'store'])->name('daftar.proses')->middleware('throttle:10,1');
    Route::get('/masuk', [MasukController::class, 'index'])->name('masuk');
    Route::post('/masuk', [MasukController::class, 'store'])->name('masuk.proses')->middleware('throttle:10,1');
});

Route::middleware('auth:member')->group(function () {
    Route::get('/akun', [AkunController::class, 'index'])->name('akun');
    Route::post('/pesan', [PesanController::class, 'store'])->name('pesan.store')->middleware('throttle:10,1');
    Route::post('/pesan/{pesanan}/bayar', [BayarController::class, 'store'])->name('bayar')->middleware('throttle:10,1');
    Route::post('/keluar', [MasukController::class, 'destroy'])->name('keluar');
});

Route::get('/admin-login', [AdminAuthController::class, 'index'])->name('admin-login')->middleware('guest:web');
Route::post('/admin-login', [AdminAuthController::class, 'login'])->name('admin-login.proses')->middleware('guest:web');
Route::post('/admin-logout', [AdminAuthController::class, 'logout'])->name('admin-logout')->middleware('auth:web');


// Admin dan kasir: pesanan dan pembayaran
Route::middleware(['auth:web', 'role:admin,kasir'])->group(function () {
    Route::get('/admin-dashboard', [AdminDashboardController::class, 'index'])->name('admin-dashboard');
    Route::resource('/admin-pos', AdminPosController::class)->only(['index', 'store']);
    Route::resource('/admin-pesanans', AdminPesananController::class)->only(['index', 'show', 'update']);
    Route::post('/admin-pesanans/{admin_pesanan}/qris', [AdminQrisController::class, 'store'])->name('admin-pesanans.qris')->middleware('throttle:20,1');
    Route::get('/admin-pesanans/{admin_pesanan}/qris', [AdminQrisController::class, 'show'])->name('admin-pesanans.qris.status');
    Route::post('/admin-pesanans/{admin_pesanan}/qris/simulasi', [AdminQrisController::class, 'simulasi'])->name('admin-pesanans.qris.simulasi')->middleware('throttle:20,1');
    Route::resource('/admin-transaksis', AdminTransaksiController::class)->only(['index', 'create', 'store']);
});

// Khusus admin: data master dan akun kasir
Route::middleware(['auth:web', 'role:admin'])->group(function () {
    Route::resource('/admin-produks', AdminProdukController::class)->except(['show']);
    Route::resource('/admin-mejas', AdminMejaController::class);
    Route::resource('/admin-members', AdminMemberController::class)->except(['show']);
    Route::resource('/admin-rewards', AdminRewardController::class)->except(['show']);
    Route::resource('/admin-penukarans', AdminPenukaranController::class)->only(['index', 'create', 'store']);
    Route::resource('/admin-kasirs', AdminKasirController::class)->except(['show']);
});

// Notifikasi pembayaran dari Xendit
Route::post('/xendit/webhook', [XenditWebhookController::class, 'store'])->name('xendit.webhook')->middleware('throttle:60,1');
