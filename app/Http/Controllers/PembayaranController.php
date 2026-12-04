<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\TransaksiMasuk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    /**
     * Menampilkan daftar tagihan transaksi dan riwayat pembayaran
     */
    public function index(Request $request): View
    {
        $status = $request->query('status'); // 'semua', 'lunas', 'belum'
        $search = $request->query('search');

        $query = TransaksiMasuk::with([
                'customer',
                'gudang',
                'pembayaran',
                'transaksiKeluar',
                'detailBarangMasuk.detailBarangKeluar'
            ])
            ->when($search, function ($q, $search) {
                $q->where(function ($query) use ($search) {
                    $query->where('transaksi_masuk_id', 'like', "%{$search}%")
                          ->orWhere('no_container', 'like', "%{$search}%")
                          ->orWhere('plat_nomor', 'like', "%{$search}%")
                          ->orWhereHas('customer', function ($cq) use ($search) {
                              $cq->where('nama_customer', 'like', "%{$search}%");
                          });
                });
            })
            ->latest('transaksi_masuk_id');

        $allTrans = $query->get();

        // Hitung status Lunas vs Belum Lunas (memperhitungkan Kurang Bayar jika ada transaksi keluar susulan)
        if ($status === 'lunas') {
            $filtered = $allTrans->filter(function ($tm) {
                return $tm->pembayaran && (float) $tm->pembayaran->jumlah_pembayaran >= (float) $tm->grand_total_tagihan;
            });
        } elseif ($status === 'belum') {
            $filtered = $allTrans->filter(function ($tm) {
                return !$tm->pembayaran || (float) $tm->pembayaran->jumlah_pembayaran < (float) $tm->grand_total_tagihan;
            });
        } else {
            $filtered = $allTrans;
        }

        // Paginator dari filtered collection
        $page = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;
        $transaksi = new LengthAwarePaginator(
            $filtered->forPage($page, $perPage)->values(),
            $filtered->count(),
            $perPage,
            $page,
            ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        // Statistik global seluruh transaksi
        $allTM = TransaksiMasuk::with(['pembayaran', 'transaksiKeluar', 'detailBarangMasuk.detailBarangKeluar'])->get();
        $totalTagihanTransaksi = $allTM->count();
        $totalLunas = $allTM->filter(function ($tm) {
            return $tm->pembayaran && (float) $tm->pembayaran->jumlah_pembayaran >= (float) $tm->grand_total_tagihan;
        })->count();
        $totalBelumLunas = $totalTagihanTransaksi - $totalLunas;
        $nominalTerbayar = (float) Pembayaran::sum('jumlah_pembayaran');

        return view('pembayaran.index', compact(
            'transaksi',
            'status',
            'search',
            'totalTagihanTransaksi',
            'totalLunas',
            'totalBelumLunas',
            'nominalTerbayar'
        ));
    }

    /**
     * Mencatat pembayaran customer
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'transaksi_masuk_id' => [
                'required',
                'exists:transaksi_masuk,transaksi_masuk_id',
                'unique:pembayaran,transaksi_masuk_id',
            ],
            'tanggal_pembayaran' => ['required', 'date'],
            'jumlah_pembayaran' => ['required', 'numeric', 'min:0'],
        ], [
            'transaksi_masuk_id.required' => 'Referensi transaksi masuk wajib dipilih.',
            'transaksi_masuk_id.unique' => 'Transaksi masuk ini sudah tercatat lunas sebelumnya (tidak dapat dicatat ganda).',
            'tanggal_pembayaran.required' => 'Tanggal pembayaran wajib diisi.',
            'jumlah_pembayaran.required' => 'Nominal pembayaran wajib diisi.',
            'jumlah_pembayaran.numeric' => 'Nominal pembayaran harus berupa angka.',
        ]);

        $pembayaran = Pembayaran::create($validated);
        $tm = TransaksiMasuk::with('customer')->find($request->transaksi_masuk_id);

        return redirect()->route('pembayaran.index')
            ->with('success', "Pembayaran untuk Transaksi TM-{$tm->transaksi_masuk_id} berhasil dicatat.");
    }

    /**
     * Memperbarui / melunasi sisa tagihan pembayaran customer
     */
    public function update(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_pembayaran' => ['required', 'date'],
            'jumlah_pembayaran' => ['required', 'numeric', 'min:0'],
        ], [
            'tanggal_pembayaran.required' => 'Tanggal pembayaran wajib diisi.',
            'jumlah_pembayaran.required' => 'Nominal pembayaran wajib diisi.',
            'jumlah_pembayaran.numeric' => 'Nominal pembayaran harus berupa angka.',
        ]);

        $tm = $pembayaran->transaksiMasuk()->with('customer')->first();
        $grandTotal = (float) $tm->grand_total_tagihan;
        $sudahBayar = (float) $pembayaran->jumlah_pembayaran;
        $inputNominal = (float) $validated['jumlah_pembayaran'];

        // Jika user memasukkan nominal sisa pelunasan (misal Rp 3.395.000), akumulasikan ke pembayaran sebelumnya
        // Jika user memasukkan nominal grand total akhir (misal Rp 8.845.000), set langsung ke angka tersebut
        if ($inputNominal < $grandTotal && ($sudahBayar + $inputNominal) <= ($grandTotal + 1000)) {
            $totalBaru = $sudahBayar + $inputNominal;
        } else {
            $totalBaru = $inputNominal;
        }

        $pembayaran->update([
            'tanggal_pembayaran' => $validated['tanggal_pembayaran'],
            'jumlah_pembayaran' => $totalBaru,
        ]);

        return redirect()->route('pembayaran.index')
            ->with('success', "Pelunasan sisa pembayaran untuk Transaksi TM-{$tm->transaksi_masuk_id} berhasil disimpan.");
    }
}
