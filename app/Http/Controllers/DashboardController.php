<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Gudang;
use App\Models\Barang;
use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;
use App\Models\DetailBarangMasuk;
use App\Models\DetailBarangKeluar;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard operasional sesuai UI/UX mockup
     */
    public function index(): View
    {
        $now = Carbon::now();

        // 1. Total Barang Tersimpan (Total Masuk - Total Keluar)
        $totalCollyMasuk = (int) DetailBarangMasuk::sum('jumlah_colly');
        $totalCollyKeluar = (int) DetailBarangKeluar::sum('jumlah_colly');
        $totalStok = max(0, $totalCollyMasuk - $totalCollyKeluar);

        // 2. Transaksi Masuk Bulan Ini
        $transaksiMasukBulanIni = TransaksiMasuk::whereYear('tanggal_masuk', $now->year)
            ->whereMonth('tanggal_masuk', $now->month)
            ->count();

        // 3. Transaksi Keluar Bulan Ini
        $transaksiKeluarBulanIni = TransaksiKeluar::whereYear('tanggal_keluar', $now->year)
            ->whereMonth('tanggal_keluar', $now->month)
            ->count();

        // 4. Tagihan Belum Lunas (Transaksi Masuk yang belum ada pembayaran)
        $tagihanBelumLunas = TransaksiMasuk::doesntHave('pembayaran')->count();

        // 5. Stok Barang per Gudang
        $gudangList = Gudang::all();
        $stokPerGudang = $gudangList->map(function ($gudang) {
            $collyMasuk = DetailBarangMasuk::whereHas('transaksiMasuk', function ($q) use ($gudang) {
                $q->where('gudang_id', $gudang->gudang_id);
            })->sum('jumlah_colly');

            $collyKeluar = DetailBarangKeluar::whereHas('detailBarangMasuk.transaksiMasuk', function ($q) use ($gudang) {
                $q->where('gudang_id', $gudang->gudang_id);
            })->sum('jumlah_colly');

            $sisa = max(0, $collyMasuk - $collyKeluar);

            return [
                'gudang_id' => $gudang->gudang_id,
                'no_gudang' => $gudang->no_gudang,
                'status' => $gudang->status,
                'jumlah_colly' => $sisa,
            ];
        });

        // 6. Transaksi Terbaru (kombinasi 6 transaksi Masuk & Keluar terbaru)
        $recentMasuk = TransaksiMasuk::with(['customer', 'gudang'])
            ->latest('tanggal_masuk')
            ->take(6)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'kode' => 'TM-' . str_pad($item->transaksi_masuk_id, 3, '0', STR_PAD_LEFT),
                    'jenis' => 'Barang Masuk',
                    'badge' => 'badge-masuk',
                    'tanggal' => Carbon::parse($item->tanggal_masuk),
                    'customer' => $item->customer->nama_customer ?? '-',
                    'gudang' => $item->gudang->no_gudang ?? '-',
                    'total_colly' => $item->total_colly,
                    'link' => route('transaksi.masuk.show', $item->transaksi_masuk_id),
                ];
            });

        $recentKeluar = TransaksiKeluar::with(['transaksiMasuk.customer', 'transaksiMasuk.gudang'])
            ->latest('tanggal_keluar')
            ->take(6)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'kode' => 'TK-' . str_pad($item->transaksi_keluar_id, 3, '0', STR_PAD_LEFT),
                    'jenis' => 'Barang Keluar',
                    'badge' => 'badge-keluar',
                    'tanggal' => Carbon::parse($item->tanggal_keluar),
                    'customer' => $item->transaksiMasuk->customer->nama_customer ?? '-',
                    'gudang' => $item->transaksiMasuk->gudang->no_gudang ?? '-',
                    'total_colly' => $item->total_colly_keluar,
                    'link' => route('transaksi.keluar.show', $item->transaksi_keluar_id),
                ];
            });

        $recentTransactions = $recentMasuk->concat($recentKeluar)
            ->sortByDesc('tanggal')
            ->take(6);

        return view('dashboard', compact(
            'totalStok',
            'transaksiMasukBulanIni',
            'transaksiKeluarBulanIni',
            'tagihanBelumLunas',
            'stokPerGudang',
            'recentTransactions'
        ));
    }
}
