<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BarangController extends Controller
{
    /**
     * Menampilkan daftar data barang dengan pencarian dan paginasi
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $barang = Barang::when($search, function ($query, $search) {
            $query->where('nama_barang', 'like', "%{$search}%");
        })
        ->withCount('detailBarangMasuk')
        ->latest('barang_id')
        ->paginate(10)
        ->withQueryString();

        return view('barang.index', compact('barang', 'search'));
    }

    /**
     * Menyimpan data barang baru
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_barang' => ['required', 'string', 'max:150'],
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
        ]);

        $item = Barang::create($validated);

        return redirect()->route('barang.index')
            ->with('success', "Barang '{$item->nama_barang}' berhasil ditambahkan.");
    }

    /**
     * Memperbarui data barang
     */
    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $validated = $request->validate([
            'nama_barang' => ['required', 'string', 'max:150'],
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
        ]);

        $barang->update($validated);

        return redirect()->route('barang.index')
            ->with('success', "Data barang '{$barang->nama_barang}' berhasil diperbarui.");
    }

    /**
     * Menghapus data barang jika belum pernah ditransaksikan
     */
    public function destroy(Barang $barang): RedirectResponse
    {
        if ($barang->detailBarangMasuk()->exists()) {
            return redirect()->route('barang.index')
                ->with('error', "Barang '{$barang->nama_barang}' tidak dapat dihapus karena sudah tercatat dalam transaksi penyimpanan.");
        }

        $nama = $barang->nama_barang;
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', "Barang '{$nama}' berhasil dihapus.");
    }
}
