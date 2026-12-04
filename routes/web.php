<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\TransaksiMasukController;
use App\Http\Controllers\TransaksiKeluarController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\RiwayatTransaksiController;
use App\Http\Controllers\EstimasiBiayaController;
use App\Http\Controllers\LaporanController;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Halaman awal langsung diarahkan ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route Tamu (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Route Terautentikasi (Auth) - Dapat diakses oleh Admin & User
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Modul Informasi Stok Barang (Admin & User)
    Route::get('/stok', [StokController::class, 'index'])->name('stok.index');

    // Modul Riwayat Transaksi (Admin & User)
    Route::get('/riwayat-transaksi', [RiwayatTransaksiController::class, 'index'])->name('riwayat.index');

    // Modul Estimasi Biaya (Admin & User)
    Route::get('/estimasi-biaya', [EstimasiBiayaController::class, 'index'])->name('estimasi.index');

    // Modul Laporan (Admin & User)
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/barang-masuk', [LaporanController::class, 'masuk'])->name('masuk');
        Route::get('/barang-masuk/export-pdf', [LaporanController::class, 'exportMasukPdf'])->name('masuk.pdf');
        Route::get('/barang-keluar', [LaporanController::class, 'keluar'])->name('keluar');
        Route::get('/barang-keluar/export-pdf', [LaporanController::class, 'exportKeluarPdf'])->name('keluar.pdf');
        Route::get('/transaksi', [LaporanController::class, 'transaksi'])->name('transaksi');
        Route::get('/transaksi/export-pdf', [LaporanController::class, 'exportTransaksiPdf'])->name('transaksi.pdf');
        Route::get('/stok', [LaporanController::class, 'stok'])->name('stok');
        Route::get('/stok/export-pdf', [LaporanController::class, 'exportStokPdf'])->name('stok.pdf');
        Route::get('/keuangan', [LaporanController::class, 'keuangan'])->name('keuangan');
        Route::get('/keuangan/export-pdf', [LaporanController::class, 'exportKeuanganPdf'])->name('keuangan.pdf');
    });

    // Route Khusus Admin (Pengelolaan Data Master, Transaksi & Pembayaran)
    Route::middleware('role:admin')->group(function () {
        // Modul Data Master
        Route::resource('customer', CustomerController::class)->except(['create', 'show', 'edit']);
        Route::resource('barang', BarangController::class)->except(['create', 'show', 'edit']);
        Route::resource('gudang', GudangController::class)->except(['create', 'show', 'edit']);
        Route::resource('tarif', TarifController::class)->except(['create', 'show', 'edit']);

        // Quick Store Barang via Form Transaksi (AJAX / Cepat)
        Route::post('/barang/quick-store', function (Request $request) {
            $validated = $request->validate([
                'nama_barang' => ['required', 'string', 'max:150', 'unique:barang,nama_barang'],
            ]);
            $barang = Barang::create($validated);
            return response()->json(['success' => true, 'barang' => $barang]);
        })->name('barang.quick');

        // Modul Transaksi Barang Masuk (Bongkar)
        Route::prefix('transaksi/masuk')->name('transaksi.masuk.')->group(function () {
            Route::get('/', [TransaksiMasukController::class, 'index'])->name('index');
            Route::get('/create', [TransaksiMasukController::class, 'create'])->name('create');
            Route::post('/', [TransaksiMasukController::class, 'store'])->name('store');
            Route::get('/{masuk}', [TransaksiMasukController::class, 'show'])->name('show');
        });

        // Modul Transaksi Barang Keluar (Muat)
        Route::prefix('transaksi/keluar')->name('transaksi.keluar.')->group(function () {
            Route::get('/', [TransaksiKeluarController::class, 'index'])->name('index');
            Route::get('/create', [TransaksiKeluarController::class, 'create'])->name('create');
            Route::post('/', [TransaksiKeluarController::class, 'store'])->name('store');
            Route::get('/api/detail-masuk/{masuk}', [TransaksiKeluarController::class, 'getDetailMasuk'])->name('detail.masuk');
            Route::get('/{keluar}', [TransaksiKeluarController::class, 'show'])->name('show');
        });

        // Modul Pembayaran
        Route::prefix('pembayaran')->name('pembayaran.')->group(function () {
            Route::get('/', [PembayaranController::class, 'index'])->name('index');
            Route::post('/', [PembayaranController::class, 'store'])->name('store');
            Route::put('/{pembayaran}', [PembayaranController::class, 'update'])->name('update');
        });

        // Route uji coba proteksi Role
        Route::get('/test-admin-access', function () {
            return response()->json([
                'status' => 'success',
                'message' => 'Anda memiliki akses Admin.',
                'user' => auth()->user()->username,
                'role' => auth()->user()->role,
            ]);
        })->name('test.admin');
    });
});
