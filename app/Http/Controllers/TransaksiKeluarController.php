<?php

namespace App\Http\Controllers;

use App\Models\DetailBarangKeluar;
use App\Models\DetailBarangMasuk;
use App\Models\Tarif;
use App\Models\TransaksiKeluar;
use App\Models\TransaksiMasuk;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransaksiKeluarController extends Controller
{
    /**
     * Menampilkan daftar riwayat transaksi barang keluar
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $tglMulai = $request->query('tgl_mulai');
        $tglSelesai = $request->query('tgl_selesai');

        $transaksi = TransaksiKeluar::with([
                'transaksiMasuk.customer',
                'transaksiMasuk.gudang',
                'detailBarangKeluar.detailBarangMasuk.barang'
            ])
            ->when($search, function ($q, $search) {
                $q->where(function ($query) use ($search) {
                    $query->where('plat_nomor', 'like', "%{$search}%")
                          ->orWhere('no_container', 'like', "%{$search}%")
                          ->orWhereHas('transaksiMasuk.customer', function ($cq) use ($search) {
                              $cq->where('nama_customer', 'like', "%{$search}%");
                          });
                });
            })
            ->when($tglMulai, function ($q, $tglMulai) {
                $q->whereDate('tanggal_keluar', '>=', $tglMulai);
            })
            ->when($tglSelesai, function ($q, $tglSelesai) {
                $q->whereDate('tanggal_keluar', '<=', $tglSelesai);
            })
            ->latest('transaksi_keluar_id')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.keluar.index', compact('transaksi', 'search', 'tglMulai', 'tglSelesai'));
    }

    /**
     * Form pencatatan transaksi barang keluar baru
     */
    public function create(Request $request): View
    {
        // Ambil transaksi masuk yang masih memiliki sisa stok barang
        $transaksiMasukList = TransaksiMasuk::with(['customer', 'gudang', 'detailBarangMasuk.barang', 'detailBarangMasuk.detailBarangKeluar'])
            ->get()
            ->filter(function ($tm) {
                return $tm->detailBarangMasuk->sum(function ($detail) {
                    return $detail->sisa_colly;
                }) > 0;
            });

        $selectedMasukId = $request->query('masuk_id');
        $selectedMasuk = null;
        if ($selectedMasukId) {
            $selectedMasuk = TransaksiMasuk::with(['customer', 'gudang', 'detailBarangMasuk.barang', 'detailBarangMasuk.detailBarangKeluar'])
                ->find($selectedMasukId);
        }

        // Data tarif operasional muat
        $tarifKuli = Tarif::where('kategori_tarif', 'kuli')->where('status', 'aktif')->get();
        $tarifForklift = Tarif::where('kategori_tarif', 'forklift')->where('status', 'aktif')->first();
        $tarifLembur = Tarif::where('kategori_tarif', 'lembur')->where('status', 'aktif')->get();

        return view('transaksi.keluar.create', compact(
            'transaksiMasukList',
            'selectedMasuk',
            'tarifKuli',
            'tarifForklift',
            'tarifLembur'
        ));
    }

    /**
     * API helper untuk mengambil detail barang dan sisa stok dari Transaksi Masuk
     */
    public function getDetailMasuk(TransaksiMasuk $masuk): JsonResponse
    {
        $masuk->load(['customer', 'gudang', 'detailBarangMasuk.barang', 'detailBarangMasuk.detailBarangKeluar']);

        $items = $masuk->detailBarangMasuk->map(function ($detail) use ($masuk) {
            $totalAwal = $detail->jumlah_colly;
            $sisa = $detail->sisa_colly;

            // Hitung tarif per colly dibulatkan ke ratusan terdekat
            $rawTarif = $totalAwal > 0 ? ($masuk->biaya_penyimpanan / $totalAwal) : 0;
            $tarifPerColly = ceil($rawTarif / 100) * 100;

            return [
                'detail_masuk_id' => $detail->detail_masuk_id,
                'barang_id' => $detail->barang_id,
                'nama_barang' => $detail->barang->nama_barang,
                'jumlah_masuk_awal' => $totalAwal,
                'sisa_colly_tersedia' => $sisa,
                'tarif_per_colly' => $tarifPerColly,
            ];
        });

        // Hitung batas cut-off tanggal 25
        $tglMasuk = Carbon::parse($masuk->tanggal_masuk);
        if ($tglMasuk->day <= 25) {
            $cutOff = $tglMasuk->copy()->day(25);
        } else {
            $cutOff = $tglMasuk->copy()->addMonth()->day(25);
        }

        return response()->json([
            'transaksi_masuk_id' => $masuk->transaksi_masuk_id,
            'customer_nama' => $masuk->customer->nama_customer,
            'gudang_nama' => $masuk->gudang->no_gudang,
            'tanggal_masuk' => $tglMasuk->format('Y-m-d'),
            'tanggal_masuk_formatted' => $tglMasuk->format('d/m/Y'),
            'cut_off_date' => $cutOff->format('Y-m-d'),
            'cut_off_formatted' => $cutOff->format('d/m/Y'),
            'biaya_penyimpanan_awal' => (float) $masuk->biaya_penyimpanan,
            'items' => $items,
        ]);
    }

    /**
     * Menyimpan transaksi barang keluar
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'transaksi_masuk_id' => ['required', 'exists:transaksi_masuk,transaksi_masuk_id'],
            'tanggal_keluar' => ['required', 'date'],
            'jenis_kendaraan' => ['required', 'string'],
            'plat_nomor' => ['required', 'string', 'max:20'],
            'no_container' => ['nullable', 'string', 'max:50'],
            'jumlah_kuli' => ['required', 'integer', 'min:0'],
            'menggunakan_forklift' => ['nullable'],
            'jenis_lembur' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.detail_masuk_id' => ['required', 'exists:detail_barang_masuk,detail_masuk_id'],
            'items.*.jumlah_colly' => ['required', 'integer', 'min:1'],
        ], [
            'transaksi_masuk_id.required' => 'Referensi transaksi masuk wajib dipilih.',
            'tanggal_keluar.required' => 'Tanggal keluar wajib diisi.',
            'jenis_kendaraan.required' => 'Jenis kendaraan muat wajib dipilih.',
            'plat_nomor.required' => 'Plat nomor wajib diisi.',
            'items.required' => 'Minimal harus ada satu barang yang dikeluarkan.',
        ]);

        $transaksiMasuk = TransaksiMasuk::findOrFail($request->transaksi_masuk_id);

        // Validasi tanggal keluar tidak boleh mendahului tanggal masuk
        if ($request->tanggal_keluar < $transaksiMasuk->tanggal_masuk->format('Y-m-d')) {
            return back()->withInput()->with('error', 'Tanggal barang keluar tidak boleh mendahului tanggal barang masuk.');
        }

        // VALIDASI STOK: Pastikan jumlah keluar tiap barang tidak melebihi sisa colly tersedia
        foreach ($request->items as $item) {
            $detailMasuk = DetailBarangMasuk::find($item['detail_masuk_id']);
            if (!$detailMasuk || $item['jumlah_colly'] > $detailMasuk->sisa_colly) {
                $namaBarang = $detailMasuk ? $detailMasuk->barang->nama_barang : 'Barang';
                $sisaAda = $detailMasuk ? $detailMasuk->sisa_colly : 0;
                return back()->withInput()->with('error', "Jumlah pengeluaran untuk {$namaBarang} ({$item['jumlah_colly']} colly) melebihi sisa stok yang tersedia ({$sisaAda} colly).");
            }
        }

        // Snapshot tarif muat dari master tarif
        $tarifKuli = Tarif::where('kategori_tarif', 'kuli')
            ->where('jenis_kendaraan', $request->jenis_kendaraan)
            ->where('status', 'aktif')
            ->first();

        $pakaiForklift = $request->boolean('menggunakan_forklift');
        $tarifForklift = null;
        if ($pakaiForklift) {
            $tarifForklift = Tarif::where('kategori_tarif', 'forklift')
                ->where('status', 'aktif')
                ->first();
        }

        $tarifLembur = null;
        if ($request->filled('jenis_lembur') && $request->jenis_lembur !== 'Normal') {
            $tarifLembur = Tarif::where('kategori_tarif', 'lembur')
                ->where('jenis_lembur', $request->jenis_lembur)
                ->where('status', 'aktif')
                ->first();
        }

        if (!$tarifKuli) {
            return back()->withInput()->with('error', "Tarif kuli untuk kendaraan '{$request->jenis_kendaraan}' belum tersedia di data master tarif.");
        }

        $biayaMuat = $tarifKuli->nilai_tarif;
        $biayaForklift = $tarifForklift ? $tarifForklift->nilai_tarif : 0;
        $biayaLembur = $tarifLembur ? $tarifLembur->nilai_tarif : 0;
        $totalTarif = $biayaMuat + $biayaForklift + $biayaLembur;

        DB::transaction(function () use ($request, $transaksiMasuk, $tarifKuli, $tarifForklift, $tarifLembur, $biayaMuat, $biayaForklift, $biayaLembur, $totalTarif) {
            $tk = TransaksiKeluar::create([
                'transaksi_masuk_id' => $transaksiMasuk->transaksi_masuk_id,
                'akun_id' => Auth::id() ?? 1,
                'tarif_kuli_id' => $tarifKuli->tarif_id,
                'tarif_forklift_id' => $tarifForklift ? $tarifForklift->tarif_id : null,
                'tarif_lembur_id' => $tarifLembur ? $tarifLembur->tarif_id : null,
                'tanggal_keluar' => $request->tanggal_keluar,
                'jenis_kendaraan' => $request->jenis_kendaraan,
                'plat_nomor' => $request->plat_nomor,
                'no_container' => $request->no_container,
                'jumlah_kuli' => (int) $request->jumlah_kuli,
                'menggunakan_forklift' => $request->boolean('menggunakan_forklift'),
                'jenis_lembur' => $request->jenis_lembur,
                'biaya_muat' => $biayaMuat,
                'biaya_forklift' => $biayaForklift,
                'biaya_lembur' => $biayaLembur,
                'total_tarif' => $totalTarif,
            ]);

            $totalCollyKeluar = 0;
            foreach ($request->items as $item) {
                DetailBarangKeluar::create([
                    'transaksi_keluar_id' => $tk->transaksi_keluar_id,
                    'detail_masuk_id' => $item['detail_masuk_id'],
                    'jumlah_colly' => $item['jumlah_colly'],
                ]);
                $totalCollyKeluar += (int) $item['jumlah_colly'];
            }
        });

        return redirect()->route('transaksi.keluar.index')
            ->with('success', 'Transaksi barang keluar berhasil dicatat.');
    }

    /**
     * Detail rincian transaksi keluar beserta sisa barang & estimasi sisa tagihan
     */
    public function show(TransaksiKeluar $keluar): View
    {
        $keluar->load([
            'transaksiMasuk.customer',
            'transaksiMasuk.gudang',
            'transaksiMasuk.detailBarangMasuk.barang',
            'detailBarangKeluar.detailBarangMasuk.barang'
        ]);

        $masuk = $keluar->transaksiMasuk;

        // Hitung cut-off tanggal 25
        $tglMasuk = Carbon::parse($masuk->tanggal_masuk);
        $tglKeluar = Carbon::parse($keluar->tanggal_keluar);

        if ($tglMasuk->day <= 25) {
            $cutOff = $tglMasuk->copy()->day(25);
        } else {
            $cutOff = $tglMasuk->copy()->addMonth()->day(25);
        }

        $isLewatCutOff = $tglKeluar->gt($cutOff);

        // Hitung rincian sisa dan estimasi tagihan per jenis barang
        $rincianSisa = $masuk->detailBarangMasuk->map(function ($detail) use ($masuk, $isLewatCutOff) {
            $sisa = $detail->sisa_colly;
            $totalAwal = $detail->jumlah_colly;

            $rawTarif = $totalAwal > 0 ? ($masuk->biaya_penyimpanan / $totalAwal) : 0;
            $tarifPerColly = ceil($rawTarif / 100) * 100;

            $sisaTagihan = ($isLewatCutOff && $sisa > 0) ? ($sisa * $tarifPerColly) : 0;

            return [
                'nama_barang' => $detail->barang->nama_barang,
                'total_masuk' => $totalAwal,
                'sisa_colly' => $sisa,
                'tarif_per_colly' => $tarifPerColly,
                'sisa_tagihan' => $sisaTagihan,
            ];
        });

        $totalSisaTagihan = $rincianSisa->sum('sisa_tagihan');

        return view('transaksi.keluar.show', compact('keluar', 'masuk', 'cutOff', 'isLewatCutOff', 'rincianSisa', 'totalSisaTagihan'));
    }
}
