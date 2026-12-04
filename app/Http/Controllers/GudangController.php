<?php

namespace App\Http\Controllers;

use App\Models\Gudang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GudangController extends Controller
{
    /**
     * Menampilkan daftar gudang (Gudang 8, 9, 10, dll)
     */
    public function index(): View
    {
        $gudang = Gudang::withCount('transaksiMasuk')
            ->orderBy('no_gudang')
            ->get();

        return view('gudang.index', compact('gudang'));
    }

    /**
     * Menyimpan data gudang baru
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_gudang' => ['required', 'string', 'max:50', 'unique:gudang,no_gudang'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ], [
            'no_gudang.required' => 'Nomor / nama gudang wajib diisi.',
            'no_gudang.unique' => 'Gudang ini sudah terdaftar.',
            'status.required' => 'Status gudang wajib dipilih.',
        ]);

        $item = Gudang::create($validated);

        return redirect()->route('gudang.index')
            ->with('success', "Gudang '{$item->no_gudang}' berhasil ditambahkan.");
    }

    /**
     * Memperbarui data gudang
     */
    public function update(Request $request, Gudang $gudang): RedirectResponse
    {
        $validated = $request->validate([
            'no_gudang' => ['required', 'string', 'max:50', Rule::unique('gudang', 'no_gudang')->ignore($gudang->gudang_id, 'gudang_id')],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ], [
            'no_gudang.required' => 'Nomor / nama gudang wajib diisi.',
            'no_gudang.unique' => 'Nama gudang ini sudah digunakan.',
            'status.required' => 'Status gudang wajib dipilih.',
        ]);

        $gudang->update($validated);

        return redirect()->route('gudang.index')
            ->with('success', "Data gudang '{$gudang->no_gudang}' berhasil diperbarui.");
    }

    /**
     * Menghapus gudang jika belum memiliki transaksi
     */
    public function destroy(Gudang $gudang): RedirectResponse
    {
        if ($gudang->transaksiMasuk()->exists()) {
            return redirect()->route('gudang.index')
                ->with('error', "Gudang '{$gudang->no_gudang}' tidak dapat dihapus karena sudah memiliki data transaksi. Anda dapat mengubah statusnya menjadi 'Nonaktif'.");
        }

        $nama = $gudang->no_gudang;
        $gudang->delete();

        return redirect()->route('gudang.index')
            ->with('success', "Gudang '{$nama}' berhasil dihapus.");
    }
}
