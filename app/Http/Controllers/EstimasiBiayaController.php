<?php

namespace App\Http\Controllers;

use App\Models\Tarif;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EstimasiBiayaController extends Controller
{
    /**
     * Menampilkan halaman kalkulator estimasi biaya sewa gudang & operasional
     */
    public function index(): View
    {
        // Ambil data tarif aktif dari master data
        $tarifPenyimpanan = Tarif::where('kategori_tarif', 'Penyimpanan')
            ->where('status', 'aktif')
            ->get();

        $tarifKuli = Tarif::where('kategori_tarif', 'Kuli')
            ->where('status', 'aktif')
            ->get();

        $tarifForklift = Tarif::where('kategori_tarif', 'Forklift')
            ->where('status', 'aktif')
            ->first();

        $tarifLembur = Tarif::where('kategori_tarif', 'Lembur')
            ->where('status', 'aktif')
            ->get();

        // Buat map tarif JSON untuk kalkulator interaktif client-side dengan konversi float
        $tarifMap = [
            'penyimpanan' => $tarifPenyimpanan->pluck('nilai_tarif', 'jenis_kendaraan')->map(fn($v) => (float) $v),
            'kuli' => $tarifKuli->pluck('nilai_tarif', 'jenis_kendaraan')->map(fn($v) => (float) $v),
            'forklift' => $tarifForklift ? (float) $tarifForklift->nilai_tarif : 1500000.0,
            'lembur' => $tarifLembur->pluck('nilai_tarif', 'jenis_lembur')->map(fn($v) => (float) $v),
        ];

        return view('estimasi.index', compact(
            'tarifPenyimpanan',
            'tarifKuli',
            'tarifForklift',
            'tarifLembur',
            'tarifMap'
        ));
    }
}
