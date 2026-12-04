<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Customer;
use App\Models\Barang;
use App\Models\Gudang;
use App\Models\Tarif;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    protected Akun $admin;
    protected Akun $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = Akun::where('username', 'admin')->first();
        $this->user = Akun::where('username', 'user')->first();
    }

    /* =========================================================================
     * CUSTOMER TESTS
     * ========================================================================= */
    public function test_admin_can_view_customer_list(): void
    {
        $response = $this->actingAs($this->admin)->get(route('customer.index'));
        $response->assertStatus(200);
        $response->assertSee('Data Customer');
    }

    public function test_admin_can_create_customer(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customer.store'), [
            'nama_customer' => 'PT Mitra Baru',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Industri No. 12 Jakarta',
        ]);

        $response->assertRedirect(route('customer.index'));
        $this->assertDatabaseHas('customer', ['nama_customer' => 'PT Mitra Baru']);
    }

    public function test_admin_can_update_customer(): void
    {
        $customer = Customer::create([
            'nama_customer' => 'PT Awal',
            'no_telepon' => '08111111',
            'alamat' => 'Alamat Awal',
        ]);

        $response = $this->actingAs($this->admin)->put(route('customer.update', $customer->customer_id), [
            'nama_customer' => 'PT Awal Update',
            'no_telepon' => '08222222',
            'alamat' => 'Alamat Baru',
        ]);

        $response->assertRedirect(route('customer.index'));
        $this->assertDatabaseHas('customer', ['nama_customer' => 'PT Awal Update']);
    }

    public function test_admin_can_delete_customer_without_transactions(): void
    {
        $customer = Customer::create([
            'nama_customer' => 'PT Hapus',
            'no_telepon' => '08111111',
            'alamat' => 'Alamat',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('customer.destroy', $customer->customer_id));
        $response->assertRedirect(route('customer.index'));
        $this->assertDatabaseMissing('customer', ['nama_customer' => 'PT Hapus']);
    }

    /* =========================================================================
     * BARANG TESTS
     * ========================================================================= */
    public function test_admin_can_view_barang_list(): void
    {
        $response = $this->actingAs($this->admin)->get(route('barang.index'));
        $response->assertStatus(200);
        $response->assertSee('Data Barang');
    }

    public function test_admin_can_create_barang(): void
    {
        $response = $this->actingAs($this->admin)->post(route('barang.store'), [
            'nama_barang' => 'Pipa PVC Rucika 4 Inch',
        ]);

        $response->assertRedirect(route('barang.index'));
        $this->assertDatabaseHas('barang', ['nama_barang' => 'Pipa PVC Rucika 4 Inch']);
    }

    public function test_admin_can_update_barang(): void
    {
        $item = Barang::create(['nama_barang' => 'Semen']);

        $response = $this->actingAs($this->admin)->put(route('barang.update', $item->barang_id), [
            'nama_barang' => 'Semen Gresik 50kg',
        ]);

        $response->assertRedirect(route('barang.index'));
        $this->assertDatabaseHas('barang', ['nama_barang' => 'Semen Gresik 50kg']);
    }

    public function test_admin_can_delete_barang_without_transactions(): void
    {
        $item = Barang::create(['nama_barang' => 'Barang Dihapus']);

        $response = $this->actingAs($this->admin)->delete(route('barang.destroy', $item->barang_id));
        $response->assertRedirect(route('barang.index'));
        $this->assertDatabaseMissing('barang', ['nama_barang' => 'Barang Dihapus']);
    }

    /* =========================================================================
     * GUDANG TESTS
     * ========================================================================= */
    public function test_admin_can_view_gudang_list(): void
    {
        $response = $this->actingAs($this->admin)->get(route('gudang.index'));
        $response->assertStatus(200);
        $response->assertSee('Gudang 8');
        $response->assertSee('Gudang 9');
        $response->assertSee('Gudang 10');
    }

    public function test_admin_can_create_gudang(): void
    {
        $uniqueName = 'Gudang Test ' . rand(100, 999);
        $response = $this->actingAs($this->admin)->post(route('gudang.store'), [
            'no_gudang' => $uniqueName,
            'status' => 'aktif',
        ]);

        $response->assertRedirect(route('gudang.index'));
        $this->assertDatabaseHas('gudang', ['no_gudang' => $uniqueName]);
    }

    public function test_admin_can_update_gudang(): void
    {
        $gudang = Gudang::create([
            'no_gudang' => 'Gudang Edit ' . rand(100, 999),
            'status' => 'aktif',
        ]);

        $updatedName = 'Gudang Updated ' . rand(100, 999);
        $response = $this->actingAs($this->admin)->put(route('gudang.update', $gudang->gudang_id), [
            'no_gudang' => $updatedName,
            'status' => 'nonaktif',
        ]);

        $response->assertRedirect(route('gudang.index'));
        $this->assertDatabaseHas('gudang', ['no_gudang' => $updatedName, 'status' => 'nonaktif']);
    }

    /* =========================================================================
     * TARIF TESTS
     * ========================================================================= */
    public function test_admin_can_view_tarif_list(): void
    {
        $response = $this->actingAs($this->admin)->get(route('tarif.index'));
        $response->assertStatus(200);
        $response->assertSee('Data Tarif Operasional');
    }

    public function test_admin_can_create_tarif(): void
    {
        $testKendaraan = 'Kendaraan Test ' . rand(100, 999);
        $response = $this->actingAs($this->admin)->post(route('tarif.store'), [
            'kategori_tarif' => 'penyimpanan',
            'jenis_kendaraan' => $testKendaraan,
            'nilai_tarif' => 3500000,
            'satuan' => 'per bulan',
            'tanggal_mulai' => '2026-01-01',
            'status' => 'aktif',
        ]);

        $response->assertRedirect(route('tarif.index'));
        $this->assertDatabaseHas('tarif', ['jenis_kendaraan' => $testKendaraan]);

        // Hapus data test agar database tetap bersih
        Tarif::where('jenis_kendaraan', $testKendaraan)->delete();
    }

    /* =========================================================================
     * ROLE RESTRICTION TEST (User cannot access Master Data)
     * ========================================================================= */
    public function test_regular_user_cannot_access_master_data(): void
    {
        $this->actingAs($this->user)->get(route('customer.index'))->assertStatus(403);
        $this->actingAs($this->user)->get(route('barang.index'))->assertStatus(403);
        $this->actingAs($this->user)->get(route('gudang.index'))->assertStatus(403);
        $this->actingAs($this->user)->get(route('tarif.index'))->assertStatus(403);
    }
}
