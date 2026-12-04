<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Menampilkan daftar customer dengan fitur pencarian dan paginasi
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $customers = Customer::when($search, function ($query, $search) {
            $query->where('nama_customer', 'like', "%{$search}%")
                  ->orWhere('no_telepon', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
        })
        ->withCount('transaksiMasuk')
        ->latest('customer_id')
        ->paginate(10)
        ->withQueryString();

        return view('customer.index', compact('customers', 'search'));
    }

    /**
     * Menyimpan data customer baru
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_customer' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
            'no_telepon' => ['required', 'string', 'max:20'],
        ], [
            'nama_customer.required' => 'Nama customer wajib diisi.',
            'alamat.required' => 'Alamat customer wajib diisi.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
        ]);

        $customer = Customer::create($validated);

        return redirect()->route('customer.index')
            ->with('success', "Customer '{$customer->nama_customer}' berhasil ditambahkan.");
    }

    /**
     * Memperbarui data customer
     */
    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'nama_customer' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
            'no_telepon' => ['required', 'string', 'max:20'],
        ], [
            'nama_customer.required' => 'Nama customer wajib diisi.',
            'alamat.required' => 'Alamat customer wajib diisi.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
        ]);

        $customer->update($validated);

        return redirect()->route('customer.index')
            ->with('success', "Data customer '{$customer->nama_customer}' berhasil diperbarui.");
    }

    /**
     * Menghapus data customer (jika tidak memiliki relasi transaksi)
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        if ($customer->transaksiMasuk()->exists()) {
            return redirect()->route('customer.index')
                ->with('error', "Customer '{$customer->nama_customer}' tidak dapat dihapus karena memiliki riwayat transaksi penyimpanan.");
        }

        $nama = $customer->nama_customer;
        $customer->delete();

        return redirect()->route('customer.index')
            ->with('success', "Customer '{$nama}' berhasil dihapus.");
    }
}
