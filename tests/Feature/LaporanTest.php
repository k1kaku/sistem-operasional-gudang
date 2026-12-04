<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Customer;
use App\Models\Gudang;
use App\Models\Tarif;
use App\Models\Barang;
use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;
use App\Models\DetailBarangMasuk;
use App\Models\DetailBarangKeluar;
use App\Models\Pembayaran;
use Carbon\Carbon;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    protected Akun $admin;
    protected Akun $user;
    protected Customer $customer;
    protected Gudang $gudang;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Akun::where('role', 'admin')->first();
        $this->user = Akun::where('role', 'user')->first();
        $this->customer = Customer::first();
        $this->gudang = Gudang::first();
    }

    /**
     * Test 1: Tamu (Guest) harus dialihkan ke login
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('laporan.index'))->assertRedirect(route('login'));
        $this->get(route('laporan.masuk'))->assertRedirect(route('login'));
        $this->get(route('laporan.keluar'))->assertRedirect(route('login'));
        $this->get(route('laporan.transaksi'))->assertRedirect(route('login'));
        $this->get(route('laporan.stok'))->assertRedirect(route('login'));
        $this->get(route('laporan.keuangan'))->assertRedirect(route('login'));
        $this->get(route('laporan.masuk.pdf'))->assertRedirect(route('login'));
        $this->get(route('laporan.keluar.pdf'))->assertRedirect(route('login'));
        $this->get(route('laporan.transaksi.pdf'))->assertRedirect(route('login'));
        $this->get(route('laporan.stok.pdf'))->assertRedirect(route('login'));
        $this->get(route('laporan.keuangan.pdf'))->assertRedirect(route('login'));
    }

    /**
     * Test 2: Admin dan User dapat mengakses Laporan Barang Masuk dan Barang Keluar secara terpisah
     */
    public function test_admin_and_user_can_access_laporan_masuk_dan_keluar_terpisah(): void
    {
        // Laporan Barang Masuk sebagai User
        $resMasuk = $this->actingAs($this->user)->get(route('laporan.masuk'));
        $resMasuk->assertStatus(200);
        $resMasuk->assertSee('Laporan Barang Masuk');
        $resMasuk->assertSee('Daftar Transaksi Barang Masuk');
        $resMasuk->assertSee('Total Aktivitas Bongkar');
        $resMasuk->assertDontSee('Daftar Transaksi Barang Keluar');
        $resMasuk->assertSee('Ekspor PDF');
        $resMasuk->assertDontSee('Ekspor PDF Formal');
        $resMasuk->assertDontSee('target="_blank"', false);
        $resMasuk->assertSee('cetakPdfLangsung', false);

        // Laporan Barang Keluar sebagai Admin
        $resKeluar = $this->actingAs($this->admin)->get(route('laporan.keluar'));
        $resKeluar->assertStatus(200);
        $resKeluar->assertSee('Laporan Barang Keluar');
        $resKeluar->assertSee('Daftar Transaksi Barang Keluar');
        $resKeluar->assertSee('Total Aktivitas Muat');
        $resKeluar->assertDontSee('Daftar Transaksi Barang Masuk');
        $resKeluar->assertSee('Ekspor PDF');
        $resKeluar->assertDontSee('Ekspor PDF Formal');
        $resKeluar->assertDontSee('target="_blank"', false);
        $resKeluar->assertSee('cetakPdfLangsung', false);
    }

    /**
     * Test 3: Admin dan User dapat mengakses Laporan Stok Barang
     */
    public function test_admin_and_user_can_access_laporan_stok(): void
    {
        // Akses sebagai User
        $response = $this->actingAs($this->user)->get(route('laporan.stok'));
        $response->assertStatus(200);
        $response->assertSee('Laporan Stok Barang');
        $response->assertSee('Posisi Stok per Gudang');
        $response->assertSee('Rincian Stok Fisik per Komoditas Barang');
        $response->assertSee('Total Sisa Stok Tersimpan');
        $response->assertSee('Ekspor PDF');
        $response->assertDontSee('Ekspor PDF Formal');
        $response->assertDontSee('target="_blank"', false);
        $response->assertSee('cetakPdfLangsung', false);

        // Filter pencarian barang
        $resFilter = $this->actingAs($this->admin)->get(route('laporan.stok', ['search' => 'Pipa']));
        $resFilter->assertStatus(200);
    }

    /**
     * Test 4: Admin dan User dapat mengakses Laporan Keuangan Operasional
     */
    public function test_admin_and_user_can_access_laporan_keuangan(): void
    {
        // Akses sebagai User
        $response = $this->actingAs($this->user)->get(route('laporan.keuangan'));
        $response->assertStatus(200);
        $response->assertSee('Laporan Tagihan Operasional');
        $response->assertSee('Total Tagihan Akumulasi');
        $response->assertSee('Total Pembayaran Lunas');
        $response->assertSee('Total Tagihan Belum Lunas');
        $response->assertSee('Rincian Komponen Tagihan per Transaksi');
        $response->assertSee('Ekspor PDF');
        $response->assertDontSee('Ekspor PDF Formal');
        $response->assertDontSee('target="_blank"', false);
        $response->assertSee('cetakPdfLangsung', false);

        // Filter status lunas
        $responseLunas = $this->actingAs($this->admin)->get(route('laporan.keuangan', ['status_bayar' => 'lunas']));
        $responseLunas->assertStatus(200);

        // Filter status belum lunas
        $responseBelumLunas = $this->actingAs($this->admin)->get(route('laporan.keuangan', ['status_bayar' => 'belum_lunas']));
        $responseBelumLunas->assertStatus(200);
    }

    /**
     * Test 5: Admin dan User dapat mengakses Fitur Ekspor Laporan PDF Formal
     */
    public function test_admin_and_user_can_access_laporan_formal_pdf_exports(): void
    {
        // 1A. Ekspor PDF Barang Masuk
        $resMasukPdf = $this->actingAs($this->user)->get(route('laporan.masuk.pdf'));
        $resMasukPdf->assertStatus(200);
        $resMasukPdf->assertSee('Laporan Operasional Barang Masuk', false);
        $resMasukPdf->assertDontSee('Rekapitulasi Transaksi Barang Keluar');
        $resMasukPdf->assertSee('Cetak / Simpan PDF');
        $resMasukPdf->assertSee('Tanggal Cetak');
        $resMasukPdf->assertSee('Petugas Administrasi Gudang');

        // 1B. Ekspor PDF Barang Keluar
        $resKeluarPdf = $this->actingAs($this->admin)->get(route('laporan.keluar.pdf'));
        $resKeluarPdf->assertStatus(200);
        $resKeluarPdf->assertSee('Laporan Operasional Barang Keluar', false);
        $resKeluarPdf->assertDontSee('Rekapitulasi Transaksi Barang Masuk');
        $resKeluarPdf->assertSee('Cetak / Simpan PDF');
        $resKeluarPdf->assertSee('Tanggal Cetak');
        $resKeluarPdf->assertSee('Petugas Administrasi Gudang');

        // 2. Ekspor PDF Stok Barang (Real-Time)
        $resStkPdf = $this->actingAs($this->admin)->get(route('laporan.stok.pdf'));
        $resStkPdf->assertStatus(200);
        $resStkPdf->assertSee('Laporan Posisi Stok Barang Gudang (Real-Time)');
        $resStkPdf->assertSee('Total Stok Aktif Tersimpan di Gudang');
        $resStkPdf->assertSee('Tanggal Cetak');
        $resStkPdf->assertSee('Petugas Administrasi Gudang');

        // 3. Ekspor PDF Keuangan & Tagihan Operasional (Landscape)
        $resKeuPdf = $this->actingAs($this->user)->get(route('laporan.keuangan.pdf'));
        $resKeuPdf->assertStatus(200);
        $resKeuPdf->assertSee('Laporan Pendapatan & Tagihan Operasional Gudang', false);
        $resKeuPdf->assertSee('Grand Total Tagihan Terbit');
        $resKeuPdf->assertSee('Tanggal Cetak');
        $resKeuPdf->assertSee('Petugas Administrasi Gudang');
    }
}
