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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InformasiOperasionalTest extends TestCase
{
    protected Akun $admin;
    protected Akun $user;
    protected Customer $customer;
    protected Gudang $gudang;
    protected Barang $barang;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Akun::where('role', 'admin')->first();
        $this->user = Akun::where('role', 'user')->first();
        $this->customer = Customer::first();
        $this->gudang = Gudang::first();
        $this->barang = Barang::first();
    }

    /**
     * Test 1: Tamu (Guest) harus diarahkan ke login jika mengakses modul operasional
     */
    public function test_guest_is_redirected_to_login_from_operational_routes(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('riwayat.index'))->assertRedirect(route('login'));
        $this->get(route('estimasi.index'))->assertRedirect(route('login'));
    }

    /**
     * Test 2: Admin dan User dapat mengakses Dashboard dan melihat ringkasan statistik
     */
    public function test_admin_and_user_can_access_dashboard(): void
    {
        // Admin
        $resAdmin = $this->actingAs($this->admin)->get(route('dashboard'));
        $resAdmin->assertStatus(200);
        $resAdmin->assertSee('Dashboard');
        $resAdmin->assertSee('Total Barang Tersimpan');
        $resAdmin->assertSee('Stok Barang per Gudang');
        $resAdmin->assertSee('Transaksi Terbaru');
        $resAdmin->assertSee('toggleMobileSidebar', false);

        // User
        $resUser = $this->actingAs($this->user)->get(route('dashboard'));
        $resUser->assertStatus(200);
        $resUser->assertSee('Dashboard');
        $resUser->assertSee('Total Barang Tersimpan');
        $resUser->assertSee('Transaksi Terbaru');
    }

    /**
     * Test 3: Admin dan User dapat mengakses Riwayat Transaksi dan filter berfungsi
     */
    public function test_admin_and_user_can_access_riwayat_transaksi(): void
    {
        // Akses halaman riwayat sebagai User
        $response = $this->actingAs($this->user)->get(route('riwayat.index'));
        $response->assertStatus(200);
        $response->assertSee('Riwayat Transaksi');
        $response->assertSee('Barang Masuk (Bongkar)');
        $response->assertSee('Barang Keluar (Muat)');

        // Akses dengan filter tab masuk
        $responseMasuk = $this->actingAs($this->user)->get(route('riwayat.index', ['tab' => 'masuk']));
        $responseMasuk->assertStatus(200);
        $responseMasuk->assertSee('Riwayat Transaksi Masuk');

        // Akses dengan filter tab keluar
        $responseKeluar = $this->actingAs($this->user)->get(route('riwayat.index', ['tab' => 'keluar']));
        $responseKeluar->assertStatus(200);
        $responseKeluar->assertSee('Riwayat Transaksi Keluar');

        // Akses sebagai Admin
        $resAdmin = $this->actingAs($this->admin)->get(route('riwayat.index'));
        $resAdmin->assertStatus(200);
    }

    /**
     * Test 4: Admin dan User dapat mengakses Estimasi Biaya dan memuat tarif aktif
     */
    public function test_admin_and_user_can_access_estimasi_biaya(): void
    {
        // Akses sebagai User
        $response = $this->actingAs($this->user)->get(route('estimasi.index'));
        $response->assertStatus(200);
        $response->assertSee('Estimasi Biaya');
        $response->assertSee('Parameter Simulasi Penyimpanan');
        $response->assertSee('Rincian Estimasi Biaya');
        $response->assertSee('Grand Total Estimasi Biaya');
        $response->assertSee('Daftar Referensi Tarif Aktif');

        // Akses sebagai Admin
        $resAdmin = $this->actingAs($this->admin)->get(route('estimasi.index'));
        $resAdmin->assertStatus(200);
        $resAdmin->assertSee('Estimasi Biaya');
    }

    /**
     * Test 5: Admin dan User dapat melihat daftar transaksi terbaru di Dashboard
     */
    public function test_admin_and_user_can_view_recent_transactions_on_dashboard(): void
    {
        $response = $this->actingAs($this->user)->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Transaksi Terbaru');
        $response->assertSee('No. Transaksi');
        $response->assertSee('Total Colly');
    }
}
