<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Customer;
use App\Models\DetailBarangMasuk;
use App\Models\Gudang;
use App\Models\Tarif;
use App\Models\TransaksiMasuk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransaksiMasukController extends Controller
{
    /**
     * Menampilkan daftar transaksi barang masuk
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $gudangId = $request->query('gudang_id');
        $tglMulai = $request->query('tgl_mulai');
        $tglSelesai = $request->query('tgl_selesai');

        $transaksi = TransaksiMasuk::with([
                'customer',
                'gudang',
                'detailBarangMasuk.barang',
                'detailBarangMasuk.detailBarangKeluar',
                'transaksiKeluar',
                'pembayaran'
            ])
            ->when($search, function ($q, $search) {
                $q->where(function ($query) use ($search) {
                    $query->where('plat_nomor', 'like', "%{$search}%")
                          ->orWhere('no_container', 'like', "%{$search}%")
                          ->orWhereHas('customer', function ($cq) use ($search) {
                              $cq->where('nama_customer', 'like', "%{$search}%");
                          });
                });
            })
            ->when($gudangId, function ($q, $gudangId) {
                $q->where('gudang_id', $gudangId);
            })
            ->when($tglMulai, function ($q, $tglMulai) {
                $q->whereDate('tanggal_masuk', '>=', $tglMulai);
            })
            ->when($tglSelesai, function ($q, $tglSelesai) {
                $q->whereDate('tanggal_masuk', '<=', $tglSelesai);
            })
            ->latest('transaksi_masuk_id')
            ->paginate(10)
            ->withQueryString();

        $gudangList = Gudang::where('status', 'aktif')->get();

        return view('transaksi.masuk.index', compact('transaksi', 'gudangList', 'search', 'gudangId', 'tglMulai', 'tglSelesai'));
    }

    /**
     * Form pencatatan transaksi barang masuk baru
     */
    public function create(): View
    {
        $customers = Customer::orderBy('nama_customer')->get();
        $gudangList = Gudang::where('status', 'aktif')->orderBy('no_gudang')->get();
        $barangList = Barang::orderBy('nama_barang')->get();

        // Data tarif aktif untuk kalkulasi dinamis pada frontend
        $tarifPenyimpanan = Tarif::where('kategori_tarif', 'penyimpanan')->where('status', 'aktif')->get();
        $tarifKuli = Tarif::where('kategori_tarif', 'kuli')->where('status', 'aktif')->get();
        $tarifForklift = Tarif::where('kategori_tarif', 'forklift')->where('status', 'aktif')->first();
        $tarifLembur = Tarif::where('kategori_tarif', 'lembur')->where('status', 'aktif')->get();

        return view('transaksi.masuk.create', compact(
            'customers',
            'gudangList',
            'barangList',
            'tarifPenyimpanan',
            'tarifKuli',
            'tarifForklift',
            'tarifLembur'
        ));
    }

    /**
     * Menyimpan transaksi barang masuk dan detail rincian barang
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customer,customer_id'],
            'gudang_id' => ['required', 'exists:gudang,gudang_id'],
            'tanggal_masuk' => ['required', 'date'],
            'jenis_kendaraan' => ['required', 'string'],
            'plat_nomor' => ['required', 'string', 'max:20'],
            'no_container' => ['nullable', 'string', 'max:50'],
            'jumlah_kuli' => ['required', 'integer', 'min:0'],
            'menggunakan_forklift' => ['nullable'],
            'jenis_lembur' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.barang_id' => ['required', 'exists:barang,barang_id'],
            'items.*.jumlah_colly' => ['required', 'integer', 'min:1'],
        ], [
            'customer_id.required' => 'Customer wajib dipilih.',
            'gudang_id.required' => 'Gudang tujuan wajib dipilih.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'jenis_kendaraan.required' => 'Jenis kendaraan wajib dipilih.',
            'plat_nomor.required' => 'Plat nomor kendaraan wajib diisi.',
            'items.required' => 'Minimal harus memasukkan satu detail barang.',
            'items.*.barang_id.required' => 'Nama barang pada detail wajib dipilih.',
            'items.*.jumlah_colly.min' => 'Jumlah colly minimal 1.',
        ]);

        // Cek tarif snapshot dari database
        $tarifPenyimpanan = Tarif::where('kategori_tarif', 'penyimpanan')
            ->where('jenis_kendaraan', $request->jenis_kendaraan)
            ->where('status', 'aktif')
            ->first();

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

        if (!$tarifPenyimpanan || !$tarifKuli) {
            return back()->withInput()->with('error', "Tarif penyimpanan atau kuli untuk kendaraan '{$request->jenis_kendaraan}' belum tersedia di data master tarif.");
        }

        $biayaPenyimpanan = $tarifPenyimpanan->nilai_tarif;
        $biayaBongkar = $tarifKuli->nilai_tarif;
        $biayaForklift = $tarifForklift ? $tarifForklift->nilai_tarif : 0;
        $biayaLembur = $tarifLembur ? $tarifLembur->nilai_tarif : 0;
        $totalTarif = $biayaPenyimpanan + $biayaBongkar + $biayaForklift + $biayaLembur;

        DB::transaction(function () use ($request, $tarifPenyimpanan, $tarifKuli, $tarifForklift, $tarifLembur, $biayaPenyimpanan, $biayaBongkar, $biayaForklift, $biayaLembur, $totalTarif) {
            $tm = TransaksiMasuk::create([
                'akun_id' => Auth::id() ?? 1,
                'customer_id' => $request->customer_id,
                'gudang_id' => $request->gudang_id,
                'tarif_penyimpanan_id' => $tarifPenyimpanan->tarif_id,
                'tarif_kuli_id' => $tarifKuli->tarif_id,
                'tarif_forklift_id' => $tarifForklift ? $tarifForklift->tarif_id : null,
                'tarif_lembur_id' => $tarifLembur ? $tarifLembur->tarif_id : null,
                'tanggal_masuk' => $request->tanggal_masuk,
                'jenis_kendaraan' => $request->jenis_kendaraan,
                'plat_nomor' => $request->plat_nomor,
                'no_container' => $request->no_container,
                'jumlah_kuli' => (int) $request->jumlah_kuli,
                'menggunakan_forklift' => $request->boolean('menggunakan_forklift'),
                'jenis_lembur' => $request->jenis_lembur,
                'biaya_penyimpanan' => $biayaPenyimpanan,
                'biaya_bongkar' => $biayaBongkar,
                'biaya_forklift' => $biayaForklift,
                'biaya_lembur' => $biayaLembur,
                'total_tarif' => $totalTarif,
            ]);

            $totalColly = 0;
            foreach ($request->items as $item) {
                DetailBarangMasuk::create([
                    'transaksi_masuk_id' => $tm->transaksi_masuk_id,
                    'barang_id' => $item['barang_id'],
                    'jumlah_colly' => $item['jumlah_colly'],
                ]);
                $totalColly += (int) $item['jumlah_colly'];
            }
        });

        return redirect()->route('transaksi.masuk.index')
            ->with('success', 'Transaksi barang masuk berhasil dicatat.');
    }

    /**
     * Detail rincian transaksi masuk
     */
    public function show(TransaksiMasuk $masuk): View
    {
        $masuk->load([
            'customer',
            'gudang',
            'detailBarangMasuk.barang',
            'detailBarangMasuk.detailBarangKeluar',
            'transaksiKeluar.detailBarangKeluar.detailBarangMasuk.barang',
            'pembayaran',
            'akun'
        ]);

        return view('transaksi.masuk.show', compact('masuk'));
    }
}
