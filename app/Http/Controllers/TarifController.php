<?php

namespace App\Http\Controllers;

use App\Models\Tarif;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TarifController extends Controller
{
    /**
     * Menampilkan daftar tarif operasional gudang
     */
    public function index(Request $request): View
    {
        $kategori = $request->query('kategori');

        $tarifs = Tarif::when($kategori, function ($query, $kategori) {
            $query->where('kategori_tarif', $kategori);
        })
        ->orderByRaw("FIELD(kategori_tarif, 'penyimpanan', 'kuli', 'forklift', 'lembur')")
        ->orderBy('jenis_kendaraan')
        ->paginate(15)
        ->withQueryString();

        return view('tarif.index', compact('tarifs', 'kategori'));
    }

    /**
     * Menyimpan data tarif baru
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_tarif' => ['required', Rule::in(['penyimpanan', 'kuli', 'forklift', 'lembur'])],
            'jenis_kendaraan' => ['nullable', 'string', 'max:50'],
            'jenis_lembur' => ['nullable', 'string', 'max:100'],
            'nilai_tarif' => ['required', 'numeric', 'min:0'],
            'satuan' => ['required', 'string', 'max:50'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ], [
            'kategori_tarif.required' => 'Kategori tarif wajib dipilih.',
            'nilai_tarif.required' => 'Nilai tarif wajib diisi.',
            'nilai_tarif.numeric' => 'Nilai tarif harus berupa angka.',
            'satuan.required' => 'Satuan tarif wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai berlaku tarif wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
        ]);

        $tarif = Tarif::create($validated);

        $deskripsi = ucfirst($tarif->kategori_tarif) . ' - ' . ($tarif->jenis_kendaraan ?? $tarif->jenis_lembur ?? $tarif->satuan);

        return redirect()->route('tarif.index')
            ->with('success', "Tarif '{$deskripsi}' berhasil ditambahkan.");
    }

    /**
     * Memperbarui data tarif
     */
    public function update(Request $request, Tarif $tarif): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_tarif' => ['required', Rule::in(['penyimpanan', 'kuli', 'forklift', 'lembur'])],
            'jenis_kendaraan' => ['nullable', 'string', 'max:50'],
            'jenis_lembur' => ['nullable', 'string', 'max:100'],
            'nilai_tarif' => ['required', 'numeric', 'min:0'],
            'satuan' => ['required', 'string', 'max:50'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ], [
            'kategori_tarif.required' => 'Kategori tarif wajib dipilih.',
            'nilai_tarif.required' => 'Nilai tarif wajib diisi.',
            'nilai_tarif.numeric' => 'Nilai tarif harus berupa angka.',
            'satuan.required' => 'Satuan tarif wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai berlaku tarif wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
        ]);

        $tarif->update($validated);

        $deskripsi = ucfirst($tarif->kategori_tarif) . ' - ' . ($tarif->jenis_kendaraan ?? $tarif->jenis_lembur ?? $tarif->satuan);

        return redirect()->route('tarif.index')
            ->with('success', "Data tarif '{$deskripsi}' berhasil diperbarui.");
    }

    /**
     * Menghapus data tarif jika belum digunakan dalam transaksi
     */
    public function destroy(Tarif $tarif): RedirectResponse
    {
        $digunakanDiMasuk = $tarif->transaksiMasukPenyimpanan()->exists() || $tarif->transaksiMasukKuli()->exists();
        $digunakanDiKeluar = $tarif->transaksiKeluarKuli()->exists();

        if ($digunakanDiMasuk || $digunakanDiKeluar) {
            return redirect()->route('tarif.index')
                ->with('error', "Tarif tidak dapat dihapus karena sudah tercatat dalam riwayat transaksi. Ubah status menjadi 'Nonaktif' jika tarif sudah tidak berlaku.");
        }

        $deskripsi = ucfirst($tarif->kategori_tarif) . ' - ' . ($tarif->jenis_kendaraan ?? $tarif->jenis_lembur ?? $tarif->satuan);
        $tarif->delete();

        return redirect()->route('tarif.index')
            ->with('success', "Tarif '{$deskripsi}' berhasil dihapus.");
    }
}
