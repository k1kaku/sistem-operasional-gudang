<?php

namespace App\Http\Controllers;

use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;
use App\Models\Customer;
use App\Models\Gudang;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatTransaksiController extends Controller
{
    /**
     * Menampilkan riwayat transaksi komprehensif (Masuk & Keluar)
     */
    public function index(Request $request): View
    {
        $tab = $request->input('tab', 'semua'); // 'semua', 'masuk', 'keluar'
        $search = $request->input('search', '');
        $filterGudang = $request->input('gudang_id', '');
        $tanggalMulai = $request->input('tanggal_mulai', '');
        $tanggalSelesai = $request->input('tanggal_selesai', '');

        // 1. Query Transaksi Masuk
        $queryMasuk = TransaksiMasuk::with([
            'customer',
            'gudang',
            'detailBarangMasuk.barang',
            'pembayaran',
            'transaksiKeluar.detailBarangKeluar'
        ])
        ->when($search, function ($q) use ($search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('no_container', 'LIKE', "%{$search}%")
                    ->orWhere('plat_nomor', 'LIKE', "%{$search}%")
                    ->orWhereHas('customer', function ($c) use ($search) {
                        $c->where('nama_customer', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('detailBarangMasuk.barang', function ($b) use ($search) {
                        $b->where('nama_barang', 'LIKE', "%{$search}%");
                    });
            });
        })
        ->when($filterGudang, function ($q) use ($filterGudang) {
            $q->where('gudang_id', $filterGudang);
        })
        ->when($tanggalMulai, function ($q) use ($tanggalMulai) {
            $q->whereDate('tanggal_masuk', '>=', $tanggalMulai);
        })
        ->when($tanggalSelesai, function ($q) use ($tanggalSelesai) {
            $q->whereDate('tanggal_masuk', '<=', $tanggalSelesai);
        })
        ->latest('tanggal_masuk');

        // 2. Query Transaksi Keluar
        $queryKeluar = TransaksiKeluar::with([
            'transaksiMasuk.customer',
            'transaksiMasuk.gudang',
            'detailBarangKeluar.detailBarangMasuk.barang',
            'akun'
        ])
        ->when($search, function ($q) use ($search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('plat_nomor', 'LIKE', "%{$search}%")
                    ->orWhereHas('transaksiMasuk', function ($tm) use ($search) {
                        $tm->where('no_container', 'LIKE', "%{$search}%")
                           ->orWhereHas('customer', function ($c) use ($search) {
                               $c->where('nama_customer', 'LIKE', "%{$search}%");
                           });
                    })
                    ->orWhereHas('detailBarangKeluar.detailBarangMasuk.barang', function ($b) use ($search) {
                        $b->where('nama_barang', 'LIKE', "%{$search}%");
                    });
            });
        })
        ->when($filterGudang, function ($q) use ($filterGudang) {
            $q->whereHas('transaksiMasuk', function ($tm) use ($filterGudang) {
                $tm->where('gudang_id', $filterGudang);
            });
        })
        ->when($tanggalMulai, function ($q) use ($tanggalMulai) {
            $q->whereDate('tanggal_keluar', '>=', $tanggalMulai);
        })
        ->when($tanggalSelesai, function ($q) use ($tanggalSelesai) {
            $q->whereDate('tanggal_keluar', '<=', $tanggalSelesai);
        })
        ->latest('tanggal_keluar');

        // Ringkasan Statistik Riwayat
        $totalMasukCount = (clone $queryMasuk)->count();
        $totalKeluarCount = (clone $queryKeluar)->count();
        
        $transaksiMasuk = $queryMasuk->paginate(10, ['*'], 'page_masuk')->withQueryString();
        $transaksiKeluar = $queryKeluar->paginate(10, ['*'], 'page_keluar')->withQueryString();

        $gudangList = Gudang::all();

        return view('riwayat.index', compact(
            'tab',
            'search',
            'filterGudang',
            'tanggalMulai',
            'tanggalSelesai',
            'transaksiMasuk',
            'transaksiKeluar',
            'totalMasukCount',
            'totalKeluarCount',
            'gudangList'
        ));
    }
}
