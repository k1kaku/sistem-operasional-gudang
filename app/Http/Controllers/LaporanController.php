<?php

namespace App\Http\Controllers;

use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;
use App\Models\DetailBarangMasuk;
use App\Models\DetailBarangKeluar;
use App\Models\Barang;
use App\Models\Gudang;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Halaman index laporan (mengarahkan ke Laporan Barang Masuk)
     */
    public function index(): View
    {
        return $this->masuk(request());
    }

    /**
     * Membangun data filter dan query untuk Laporan Barang Masuk (Bongkar)
     */
    private function buildMasukReportData(Request $request): array
    {
        $gudangId = $request->input('gudang_id', '');
        $tanggalMulai = $request->input('tanggal_mulai', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $tanggalSelesai = $request->input('tanggal_selesai', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $dataMasuk = TransaksiMasuk::with([
            'customer',
            'gudang',
            'detailBarangMasuk.barang',
            'akun'
        ])
        ->when($gudangId, function ($q) use ($gudangId) {
            $q->where('gudang_id', $gudangId);
        })
        ->when($tanggalMulai, function ($q) use ($tanggalMulai) {
            $q->whereDate('tanggal_masuk', '>=', $tanggalMulai);
        })
        ->when($tanggalSelesai, function ($q) use ($tanggalSelesai) {
            $q->whereDate('tanggal_masuk', '<=', $tanggalSelesai);
        })
        ->orderBy('tanggal_masuk', 'asc')
        ->get();

        $totalTransaksiMasuk = $dataMasuk->count();
        $totalCollyMasuk = $dataMasuk->sum(function ($tm) {
            return $tm->detailBarangMasuk->sum('jumlah_colly');
        });
        $totalCustomerMasuk = $dataMasuk->pluck('customer_id')->filter()->unique()->count();

        $gudangList = Gudang::all();
        $gudangAktif = $gudangId ? Gudang::find($gudangId) : null;

        return compact(
            'gudangId',
            'tanggalMulai',
            'tanggalSelesai',
            'dataMasuk',
            'totalTransaksiMasuk',
            'totalCollyMasuk',
            'totalCustomerMasuk',
            'gudangList',
            'gudangAktif'
        );
    }

    /**
     * Membangun data filter dan query untuk Laporan Barang Keluar (Muat)
     */
    private function buildKeluarReportData(Request $request): array
    {
        $gudangId = $request->input('gudang_id', '');
        $tanggalMulai = $request->input('tanggal_mulai', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $tanggalSelesai = $request->input('tanggal_selesai', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $dataKeluar = TransaksiKeluar::with([
            'transaksiMasuk.customer',
            'transaksiMasuk.gudang',
            'detailBarangKeluar.detailBarangMasuk.barang',
            'akun'
        ])
        ->when($gudangId, function ($q) use ($gudangId) {
            $q->whereHas('transaksiMasuk', function ($tm) use ($gudangId) {
                $tm->where('gudang_id', $gudangId);
            });
        })
        ->when($tanggalMulai, function ($q) use ($tanggalMulai) {
            $q->whereDate('tanggal_keluar', '>=', $tanggalMulai);
        })
        ->when($tanggalSelesai, function ($q) use ($tanggalSelesai) {
            $q->whereDate('tanggal_keluar', '<=', $tanggalSelesai);
        })
        ->orderBy('tanggal_keluar', 'asc')
        ->get();

        $totalTransaksiKeluar = $dataKeluar->count();
        $totalCollyKeluar = $dataKeluar->sum(function ($tk) {
            return $tk->detailBarangKeluar->sum('jumlah_colly');
        });
        $totalCustomerKeluar = $dataKeluar->map(function ($tk) {
            return $tk->transaksiMasuk?->customer_id;
        })->filter()->unique()->count();

        $gudangList = Gudang::all();
        $gudangAktif = $gudangId ? Gudang::find($gudangId) : null;

        return compact(
            'gudangId',
            'tanggalMulai',
            'tanggalSelesai',
            'dataKeluar',
            'totalTransaksiKeluar',
            'totalCollyKeluar',
            'totalCustomerKeluar',
            'gudangList',
            'gudangAktif'
        );
    }

    /**
     * Laporan 1A: Barang Masuk (Bongkar)
     */
    public function masuk(Request $request): View
    {
        return view('laporan.masuk', $this->buildMasukReportData($request));
    }

    /**
     * Laporan 1B: Barang Keluar (Muat)
     */
    public function keluar(Request $request): View
    {
        return view('laporan.keluar', $this->buildKeluarReportData($request));
    }

    /**
     * Laporan Gabungan: Barang Masuk dan Keluar (Bongkar & Muat)
     */
    public function transaksi(Request $request): View
    {
        $jenis = $request->input('jenis', 'semua'); // 'semua', 'masuk', 'keluar'
        $masukData = $this->buildMasukReportData($request);
        $keluarData = $this->buildKeluarReportData($request);

        return view('laporan.transaksi', array_merge($masukData, $keluarData, [
            'jenis' => $jenis,
        ]));
    }

    /**
     * Laporan 2: Stok Barang Tersimpan (Real-Time On-The-Fly)
     */
    public function stok(Request $request): View
    {
        $gudangId = $request->input('gudang_id', '');
        $search = $request->input('search', '');

        // Hitung stok per jenis barang
        $barangList = Barang::when($search, function ($q) use ($search) {
            $q->where('nama_barang', 'LIKE', "%{$search}%");
        })->get();

        $rekapStokBarang = $barangList->map(function ($item) use ($gudangId) {
            // Colly Masuk
            $masukQuery = DetailBarangMasuk::where('barang_id', $item->barang_id);
            if ($gudangId) {
                $masukQuery->whereHas('transaksiMasuk', function ($q) use ($gudangId) {
                    $q->where('gudang_id', $gudangId);
                });
            }
            $totalMasuk = (int) $masukQuery->sum('jumlah_colly');

            // Colly Keluar
            $keluarQuery = DetailBarangKeluar::whereHas('detailBarangMasuk', function ($q) use ($item, $gudangId) {
                $q->where('barang_id', $item->barang_id);
                if ($gudangId) {
                    $q->whereHas('transaksiMasuk', function ($tm) use ($gudangId) {
                        $tm->where('gudang_id', $gudangId);
                    });
                }
            });
            $totalKeluar = (int) $keluarQuery->sum('jumlah_colly');

            $sisaStok = max(0, $totalMasuk - $totalKeluar);

            return [
                'barang_id' => $item->barang_id,
                'nama_barang' => $item->nama_barang,
                'total_masuk' => $totalMasuk,
                'total_keluar' => $totalKeluar,
                'sisa_stok' => $sisaStok,
            ];
        })->filter(function ($item) {
            // Tampilkan barang yang pernah ada riwayat atau memiliki stok
            return $item['total_masuk'] > 0 || $item['total_keluar'] > 0;
        })->values();

        // Rekap stok per Gudang
        $gudangList = Gudang::all();
        $rekapPerGudang = $gudangList->map(function ($gudang) {
            $masuk = (int) DetailBarangMasuk::whereHas('transaksiMasuk', function ($q) use ($gudang) {
                $q->where('gudang_id', $gudang->gudang_id);
            })->sum('jumlah_colly');

            $keluar = (int) DetailBarangKeluar::whereHas('detailBarangMasuk.transaksiMasuk', function ($q) use ($gudang) {
                $q->where('gudang_id', $gudang->gudang_id);
            })->sum('jumlah_colly');

            $sisa = max(0, $masuk - $keluar);

            return [
                'no_gudang' => $gudang->no_gudang,
                'status' => $gudang->status,
                'total_masuk' => $masuk,
                'total_keluar' => $keluar,
                'sisa_stok' => $sisa,
            ];
        });

        $totalSemuaStok = $rekapStokBarang->sum('sisa_stok');
        $totalSemuaMasuk = $rekapStokBarang->sum('total_masuk');
        $totalSemuaKeluar = $rekapStokBarang->sum('total_keluar');
        $gudangAktif = $gudangId ? Gudang::find($gudangId) : null;

        return view('laporan.stok', compact(
            'gudangId',
            'search',
            'rekapStokBarang',
            'rekapPerGudang',
            'totalSemuaStok',
            'totalSemuaMasuk',
            'totalSemuaKeluar',
            'gudangList',
            'gudangAktif'
        ));
    }

    /**
     * Laporan 3: Keuangan Operasional (Pendapatan Sewa, Bongkar/Muat, Perpanjangan & Pembayaran)
     */
    public function keuangan(Request $request): View
    {
        $statusBayar = $request->input('status_bayar', 'semua'); // 'semua', 'lunas', 'belum_lunas'
        $gudangId = $request->input('gudang_id', '');
        $tanggalMulai = $request->input('tanggal_mulai', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $tanggalSelesai = $request->input('tanggal_selesai', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $query = TransaksiMasuk::with([
            'customer',
            'gudang',
            'pembayaran',
            'transaksiKeluar',
            'detailBarangMasuk.detailBarangKeluar'
        ])
        ->when($gudangId, function ($q) use ($gudangId) {
            $q->where('gudang_id', $gudangId);
        })
        ->when($tanggalMulai, function ($q) use ($tanggalMulai) {
            $q->whereDate('tanggal_masuk', '>=', $tanggalMulai);
        })
        ->when($tanggalSelesai, function ($q) use ($tanggalSelesai) {
            $q->whereDate('tanggal_masuk', '<=', $tanggalSelesai);
        })
        ->when($statusBayar === 'lunas', function ($q) {
            $q->has('pembayaran');
        })
        ->when($statusBayar === 'belum_lunas', function ($q) {
            $q->doesntHave('pembayaran');
        })
        ->orderBy('tanggal_masuk', 'asc');

        $transaksiList = $query->get();

        // Akumulasi Finansial
        $totalPenyimpanan = 0;
        $totalBongkar = 0;
        $totalMuat = 0;
        $totalForklift = 0;
        $totalLembur = 0;
        $totalPerpanjangan = 0;
        $grandTotalPendapatan = 0;
        $totalTerbayar = 0;
        $totalPiutang = 0;

        foreach ($transaksiList as $tm) {
            $totalPenyimpanan += $tm->biaya_penyimpanan;
            $totalBongkar += $tm->biaya_bongkar;
            $totalMuat += $tm->transaksiKeluar->sum('biaya_muat');
            $totalForklift += ($tm->biaya_forklift + $tm->transaksiKeluar->sum('biaya_forklift'));
            $totalLembur += ($tm->biaya_lembur + $tm->transaksiKeluar->sum('biaya_lembur'));
            $totalPerpanjangan += $tm->total_sisa_tagihan_perpanjangan;
            
            $tagihan = $tm->grand_total_tagihan;
            $grandTotalPendapatan += $tagihan;

            $bayar = $tm->pembayaran ? (float) $tm->pembayaran->jumlah_pembayaran : 0;
            $totalTerbayar += $bayar;

            if ($tagihan > $bayar) {
                $totalPiutang += ($tagihan - $bayar);
            }
        }

        $gudangList = Gudang::all();
        $gudangAktif = $gudangId ? Gudang::find($gudangId) : null;

        return view('laporan.keuangan', compact(
            'statusBayar',
            'gudangId',
            'tanggalMulai',
            'tanggalSelesai',
            'transaksiList',
            'totalPenyimpanan',
            'totalBongkar',
            'totalMuat',
            'totalForklift',
            'totalLembur',
            'totalPerpanjangan',
            'grandTotalPendapatan',
            'totalTerbayar',
            'totalPiutang',
            'gudangList',
            'gudangAktif'
        ));
    }

    /**
     * Ekspor Laporan Barang Masuk ke Format Dokumen PDF
     */
    public function exportMasukPdf(Request $request): View
    {
        return view('laporan.export-masuk-pdf', $this->buildMasukReportData($request));
    }

    /**
     * Ekspor Laporan Barang Keluar ke Format Dokumen PDF
     */
    public function exportKeluarPdf(Request $request): View
    {
        return view('laporan.export-keluar-pdf', $this->buildKeluarReportData($request));
    }

    /**
     * Ekspor Laporan Barang Masuk & Keluar ke Format Dokumen Formal PDF
     */
    public function exportTransaksiPdf(Request $request): View
    {
        $view = $this->transaksi($request);
        return view('laporan.export-transaksi-pdf', $view->getData());
    }

    /**
     * Ekspor Laporan Stok Barang Tersimpan ke Format Dokumen Formal PDF
     */
    public function exportStokPdf(Request $request): View
    {
        $view = $this->stok($request);
        return view('laporan.export-stok-pdf', $view->getData());
    }

    /**
     * Ekspor Laporan Keuangan & Tagihan Operasional ke Format Dokumen Formal PDF
     */
    public function exportKeuanganPdf(Request $request): View
    {
        $view = $this->keuangan($request);
        return view('laporan.export-keuangan-pdf', $view->getData());
    }
}
