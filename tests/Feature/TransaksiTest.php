<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Barang;
use App\Models\Customer;
use App\Models\DetailBarangKeluar;
use App\Models\DetailBarangMasuk;
use App\Models\Gudang;
use App\Models\Pembayaran;
use App\Models\Tarif;
use App\Models\TransaksiKeluar;
use App\Models\TransaksiMasuk;
use Carbon\Carbon;
use PHPUnit\Framework\Attributes\Depends;
use Tests\TestCase;

class TransaksiTest extends TestCase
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
     * Test admin dapat melihat halaman transaksi masuk dan form create
     */
    public function test_admin_can_view_transaksi_masuk_pages(): void
    {
        $response = $this->actingAs($this->admin)->get(route('transaksi.masuk.index'));
        $response->assertStatus(200);
        $response->assertSee('Transaksi Barang Masuk');

        $response = $this->actingAs($this->admin)->get(route('transaksi.masuk.create'));
        $response->assertStatus(200);
        $response->assertSee('Simpan Transaksi');
    }

    /**
     * Test admin mencatat transaksi barang masuk (Study Case 2: 1.338 colly dalam Kontainer 45 feet)
     */
    public function test_admin_can_create_transaksi_masuk_with_items(): TransaksiMasuk
    {
        $uniq = rand(1000, 9999);
        $barangA = Barang::create(['nama_barang' => 'Barang A ' . $uniq]);
        $barangB = Barang::create(['nama_barang' => 'Barang B ' . $uniq]);
        $barangC = Barang::create(['nama_barang' => 'Barang C ' . $uniq]);

        $containerNo = 'WHSU.' . rand(1000000, 9999999);

        $payload = [
            'customer_id' => $this->customer->customer_id,
            'gudang_id' => $this->gudang->gudang_id,
            'tanggal_masuk' => '2025-05-17',
            'jenis_kendaraan' => 'Container 45 ft',
            'plat_nomor' => 'B 9017 WHS',
            'no_container' => $containerNo,
            'jumlah_kuli' => 20,
            'menggunakan_forklift' => false,
            'jenis_lembur' => 'Normal',
            'items' => [
                ['barang_id' => $barangA->barang_id, 'jumlah_colly' => 387],
                ['barang_id' => $barangB->barang_id, 'jumlah_colly' => 407],
                ['barang_id' => $barangC->barang_id, 'jumlah_colly' => 544],
            ]
        ];

        $response = $this->actingAs($this->admin)->post(route('transaksi.masuk.store'), $payload);
        $response->assertRedirect(route('transaksi.masuk.index'));
        $response->assertSessionHas('success');

        $masuk = TransaksiMasuk::with('detailBarangMasuk.barang')->where('no_container', $containerNo)->first();
        $this->assertNotNull($masuk);
        $this->assertEquals(5000000, (float) $masuk->biaya_penyimpanan); // Container 45 ft = Rp 5.000.000
        $this->assertEquals(3, $masuk->detailBarangMasuk()->count());

        return $masuk;
    }

    /**
     * Test validasi stok: pengeluaran barang melebihi stok yang tersedia harus ditolak
     */
    #[Depends('test_admin_can_create_transaksi_masuk_with_items')]
    public function test_transaksi_keluar_validates_stock_exceeded(TransaksiMasuk $masuk): void
    {
        $masuk->load('detailBarangMasuk.barang');
        $detailA = $masuk->detailBarangMasuk[0];

        // Coba keluarkan 500 colly padahal masuknya cuma 387 colly
        $payload = [
            'transaksi_masuk_id' => $masuk->transaksi_masuk_id,
            'tanggal_keluar' => '2025-05-28',
            'jenis_kendaraan' => 'Container 45 ft',
            'plat_nomor' => 'B 9999 OVR',
            'jumlah_kuli' => 25,
            'items' => [
                ['detail_masuk_id' => $detailA->detail_masuk_id, 'jumlah_colly' => 500],
            ]
        ];

        $response = $this->actingAs($this->admin)->post(route('transaksi.keluar.store'), $payload);
        $response->assertSessionHas('error');
    }

    /**
     * Test admin mencatat transaksi barang keluar dan verifikasi cut-off & sisa tagihan (Study Case 2)
     */
    #[Depends('test_admin_can_create_transaksi_masuk_with_items')]
    public function test_admin_can_create_transaksi_keluar_and_verify_calculations(TransaksiMasuk $masuk): TransaksiKeluar
    {
        $masuk->load('detailBarangMasuk.barang');
        $detailA = $masuk->detailBarangMasuk[0];
        $detailB = $masuk->detailBarangMasuk[1];
        $detailC = $masuk->detailBarangMasuk[2];

        // Study Case 2: Barang A keluar 198, Barang B keluar 395, Barang C keluar 507
        $payload = [
            'transaksi_masuk_id' => $masuk->transaksi_masuk_id,
            'tanggal_keluar' => '2025-05-28', // Melewati cut-off 25 Mei
            'jenis_kendaraan' => 'Container 45 ft',
            'plat_nomor' => 'B 9017 OUT',
            'jumlah_kuli' => 25,
            'menggunakan_forklift' => false,
            'jenis_lembur' => 'Normal',
            'items' => [
                ['detail_masuk_id' => $detailA->detail_masuk_id, 'jumlah_colly' => 198],
                ['detail_masuk_id' => $detailB->detail_masuk_id, 'jumlah_colly' => 395],
                ['detail_masuk_id' => $detailC->detail_masuk_id, 'jumlah_colly' => 507],
            ]
        ];

        $response = $this->actingAs($this->admin)->post(route('transaksi.keluar.store'), $payload);
        $response->assertRedirect(route('transaksi.keluar.index'));
        $response->assertSessionHas('success');

        $keluar = TransaksiKeluar::where('transaksi_masuk_id', $masuk->transaksi_masuk_id)->first();
        $this->assertNotNull($keluar);

        // Verifikasi sisa stok pada detail barang masuk
        $detailA->refresh();
        $detailB->refresh();
        $detailC->refresh();

        $this->assertEquals(189, $detailA->sisa_colly); // 387 - 198 = 189
        $this->assertEquals(12, $detailB->sisa_colly);  // 407 - 395 = 12
        $this->assertEquals(37, $detailC->sisa_colly);  // 544 - 507 = 37

        // Verifikasi halaman rincian show keluar menampilkan perhitungan study case
        $showResponse = $this->actingAs($this->admin)->get(route('transaksi.keluar.show', $keluar->transaksi_keluar_id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('TK-' . str_pad($keluar->transaksi_keluar_id, 3, '0', STR_PAD_LEFT));
        // Periksa angka-angka hasil kalkulasi study case:
        // Tarif A: ceil(5.000.000 / 387 / 100) * 100 = 13.000 -> Sisa tagihan A: 189 * 13.000 = 2.457.000
        $showResponse->assertSee('2.457.000');
        // Total sisa tagihan: 2.945.000
        $showResponse->assertSee('2.945.000');

        return $keluar;
    }

    /**
     * Test monitoring stok real-time (on-the-fly)
     */
    #[Depends('test_admin_can_create_transaksi_masuk_with_items')]
    public function test_stok_monitoring_screen(TransaksiMasuk $masuk): void
    {
        $masuk->load('detailBarangMasuk.barang');
        $detailA = $masuk->detailBarangMasuk[0];

        $response = $this->actingAs($this->admin)->get(route('stok.index'));
        $response->assertStatus(200);
        $response->assertSee('Informasi Stok Barang');
        $response->assertSee($detailA->barang->nama_barang);
        $response->assertSee($detailA->sisa_colly . ' Colly');
    }

    /**
     * Test pencatatan pembayaran (lunas) dan verifikasi akumulasi tagihan terpadu (Masuk + Muat + Perpanjangan)
     */
    #[Depends('test_admin_can_create_transaksi_masuk_with_items')]
    public function test_admin_can_record_payment_and_prevent_duplicate(TransaksiMasuk $masuk): void
    {
        $masuk->refresh();
        $masuk->load(['transaksiKeluar', 'detailBarangMasuk.detailBarangKeluar']);

        // Verifikasi akumulasi tagihan terpadu:
        // Masuk: 5.450.000 + Muat Keluar: 450.000 + Perpanjangan Cut-Off: 2.945.000 = 8.845.000
        $this->assertEquals(8845000, (float) $masuk->grand_total_tagihan);

        // 1. Catat pembayaran lunas
        $payload = [
            'transaksi_masuk_id' => $masuk->transaksi_masuk_id,
            'tanggal_pembayaran' => '2025-05-30',
            'jumlah_pembayaran' => (float) $masuk->grand_total_tagihan,
        ];

        $response = $this->actingAs($this->admin)->post(route('pembayaran.store'), $payload);
        $response->assertRedirect(route('pembayaran.index'));
        $response->assertSessionHas('success');

        $pembayaran = Pembayaran::where('transaksi_masuk_id', $masuk->transaksi_masuk_id)->first();
        $this->assertNotNull($pembayaran);
        $this->assertEquals(8845000, (float) $pembayaran->jumlah_pembayaran);

        // Verifikasi menu pembayaran menampilkan grand total dan rincian
        $indexResponse = $this->actingAs($this->admin)->get(route('pembayaran.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('8.845.000');

        // 2. Coba catat pembayaran kedua untuk transaksi yang sama (harus ditolak karena unique)
        $responseDuplicate = $this->actingAs($this->admin)->post(route('pembayaran.store'), $payload);
        $responseDuplicate->assertSessionHasErrors('transaksi_masuk_id');
    }

    /**
     * Test hak akses role user: User hanya read-only, tidak dapat menyimpan transaksi
     */
    public function test_user_role_cannot_create_transactions(): void
    {
        $barang = Barang::first();

        $payload = [
            'customer_id' => $this->customer->customer_id,
            'gudang_id' => $this->gudang->gudang_id,
            'tanggal_masuk' => '2025-05-17',
            'jenis_kendaraan' => 'Mobil Box',
            'plat_nomor' => 'B 1234 HAK',
            'jumlah_kuli' => 5,
            'items' => [
                ['barang_id' => $barang->barang_id, 'jumlah_colly' => 10],
            ]
        ];

        // User mencoba akses POST route transaksi masuk -> harus 403 Forbidden
        $response = $this->actingAs($this->user)->post(route('transaksi.masuk.store'), $payload);
        $response->assertStatus(403);
    }
}
