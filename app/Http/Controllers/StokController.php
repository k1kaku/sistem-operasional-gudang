<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Customer;
use App\Models\DetailBarangMasuk;
use App\Models\Gudang;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StokController extends Controller
{
    /**
     * Menampilkan informasi stok barang terhitung secara real-time
     */
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'barang'); // 'barang', 'customer', 'gudang'
        $search = $request->query('search');
        $gudangFilter = $request->query('gudang_id');
        $customerFilter = $request->query('customer_id');

        $gudangList = Gudang::where('status', 'aktif')->get();
        $customerList = Customer::orderBy('nama_customer')->get();

        // 1. Data Stok per Barang
        $stokPerBarang = Barang::with(['detailBarangMasuk' => function ($q) use ($gudangFilter, $customerFilter) {
            $q->when($gudangFilter, function ($query, $gudangFilter) {
                $query->whereHas('transaksiMasuk', function ($tq) use ($gudangFilter) {
                    $tq->where('gudang_id', $gudangFilter);
                });
            })->when($customerFilter, function ($query, $customerFilter) {
                $query->whereHas('transaksiMasuk', function ($tq) use ($customerFilter) {
                    $tq->where('customer_id', $customerFilter);
                });
            });
        }, 'detailBarangMasuk.detailBarangKeluar'])
        ->when($search, function ($q, $search) {
            $q->where('nama_barang', 'like', "%{$search}%");
        })
        ->get()
        ->map(function ($item) {
            $totalMasuk = $item->detailBarangMasuk->sum('jumlah_colly');
            $totalKeluar = $item->detailBarangMasuk->sum(function ($detail) {
                return $detail->detailBarangKeluar->sum('jumlah_colly');
            });
            $sisaStok = max(0, $totalMasuk - $totalKeluar);

            return [
                'barang_id' => $item->barang_id,
                'nama_barang' => $item->nama_barang,
                'total_masuk' => $totalMasuk,
                'total_keluar' => $totalKeluar,
                'sisa_stok' => $sisaStok,
            ];
        });

        // 2. Data Stok per Customer
        $stokPerCustomer = Customer::with(['transaksiMasuk.detailBarangMasuk.barang', 'transaksiMasuk.detailBarangMasuk.detailBarangKeluar', 'transaksiMasuk.gudang'])
            ->when($search, function ($q, $search) {
                $q->where('nama_customer', 'like', "%{$search}%");
            })
            ->when($customerFilter, function ($q, $customerFilter) {
                $q->where('customer_id', $customerFilter);
            })
            ->get()
            ->flatMap(function ($cust) use ($gudangFilter) {
                $rows = [];
                foreach ($cust->transaksiMasuk as $tm) {
                    if ($gudangFilter && $tm->gudang_id != $gudangFilter) {
                        continue;
                    }
                    foreach ($tm->detailBarangMasuk as $detail) {
                        $sisa = $detail->sisa_colly;
                        if ($sisa > 0) {
                            $rows[] = [
                                'customer_nama' => $cust->nama_customer,
                                'no_transaksi' => 'TM-' . $tm->transaksi_masuk_id,
                                'nama_barang' => $detail->barang->nama_barang,
                                'gudang' => $tm->gudang->no_gudang,
                                'total_masuk' => $detail->jumlah_colly,
                                'total_keluar' => $detail->jumlah_keluar,
                                'sisa_stok' => $sisa,
                            ];
                        }
                    }
                }
                return $rows;
            });

        // 3. Data Stok per Gudang
        $stokPerGudang = Gudang::with(['transaksiMasuk.detailBarangMasuk.barang', 'transaksiMasuk.detailBarangMasuk.detailBarangKeluar', 'transaksiMasuk.customer'])
            ->when($gudangFilter, function ($q, $gudangFilter) {
                $q->where('gudang_id', $gudangFilter);
            })
            ->get()
            ->flatMap(function ($gd) use ($customerFilter, $search) {
                $rows = [];
                foreach ($gd->transaksiMasuk as $tm) {
                    if ($customerFilter && $tm->customer_id != $customerFilter) {
                        continue;
                    }
                    foreach ($tm->detailBarangMasuk as $detail) {
                        if ($search && !str_contains(strtolower($detail->barang->nama_barang), strtolower($search))) {
                            continue;
                        }
                        $sisa = $detail->sisa_colly;
                        $rows[] = [
                            'gudang_nama' => $gd->no_gudang,
                            'nama_barang' => $detail->barang->nama_barang,
                            'customer_nama' => $tm->customer->nama_customer,
                            'no_transaksi' => 'TM-' . $tm->transaksi_masuk_id,
                            'total_masuk' => $detail->jumlah_colly,
                            'total_keluar' => $detail->jumlah_keluar,
                            'sisa_stok' => $sisa,
                        ];
                    }
                }
                return $rows;
            });

        // Total ringkasan
        $grandTotalMasuk = (int) DetailBarangMasuk::sum('jumlah_colly');
        $grandTotalKeluar = (int) \App\Models\DetailBarangKeluar::sum('jumlah_colly');
        $grandTotalStok = max(0, $grandTotalMasuk - $grandTotalKeluar);

        return view('stok.index', compact(
            'tab',
            'search',
            'gudangFilter',
            'customerFilter',
            'gudangList',
            'customerList',
            'stokPerBarang',
            'stokPerCustomer',
            'stokPerGudang',
            'grandTotalMasuk',
            'grandTotalKeluar',
            'grandTotalStok'
        ));
    }
}
