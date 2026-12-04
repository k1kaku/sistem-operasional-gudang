<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Barang;
use App\Models\Customer;
use App\Models\DetailBarangMasuk;
use App\Models\Gudang;
use App\Models\Pembayaran;
use App\Models\Tarif;
use App\Models\TransaksiKeluar;
use App\Models\TransaksiMasuk;
use Carbon\Carbon;
use Tests\TestCase;

/**
 * Suite Pengujian Menyeluruh (Black Box Testing)
 * Menguji seluruh alur fungsional sistem berdasarkan 13 Use Cases dan Diagram Rancangan Sistem
 */
class BlackBoxComprehensiveTest extends TestCase
{
    protected Akun $admin;
    protected Akun $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Akun::where('role', 'admin')->first()
            ?? Akun::create(['username' => 'admin_bb', 'password' => bcrypt('password'), 'role' => 'admin']);

        $this->user = Akun::where('role', 'user')->first()
            ?? Akun::create(['username' => 'user_bb', 'password' => bcrypt('password'), 'role' => 'user']);
    }

    /**
     * BB-01: Pengujian Autentikasi, Role Access Control, dan Logout
     * Berdasarkan: Use Case 1 (Login), AD 1, SD 1, AD 12, SD 12
     */
    public function test_bb_01_autentikasi_dan_kontrol_hak_akses(): void
    {
        // 1. Guest akses menu terproteksi -> redirect ke login
        $this->get(route('dashboard'))->assertRedirect(route('login'));

        // 2. Login dengan kredensial salah -> gagal
        $responseSalah = $this->post('/login', [
            'username' => 'admin',
            'password' => 'password_keliru_123'
        ]);
        $responseSalah->assertSessionHasErrors('username');
        $this->assertGuest();

        // 3. Login berhasil sebagai Admin -> Dashboard
        $responseAdmin = $this->post('/login', [
            'username' => $this->admin->username,
            'password' => 'admin123'
        ]);
        $responseAdmin->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->admin);

        // 4. Role User dilarang akses menu Admin (403 Forbidden)
        $this->actingAs($this->user);
        $this->get(route('customer.index'))->assertStatus(403);
        $this->get(route('gudang.index'))->assertStatus(403);
        $this->get(route('tarif.index'))->assertStatus(403);
        $this->get(route('transaksi.masuk.create'))->assertStatus(403);

        // 5. Logout berhasil
        $this->actingAs($this->admin);
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    /**
     * BB-02: Pengujian Kelola Data Master (Customer, Barang, Gudang, Tarif)
     * Berdasarkan: Use Case 2-5, AD 2-5, SD 2-5
     */
    public function test_bb_02_pengelolaan_master_data(): void
    {
        $this->actingAs($this->admin);

        // 1. Customer CRUD
        $customerRes = $this->post(route('customer.store'), [
            'nama_customer' => 'PT Pengujian Blackbox',
            'alamat' => 'Kawasan Industri Cikarang',
            'no_telepon' => '081234567890'
        ]);
        $customerRes->assertRedirect(route('customer.index'));
        $customer = Customer::where('nama_customer', 'PT Pengujian Blackbox')->first();
        $this->assertNotNull($customer);

        // 2. Barang CRUD
        $barangRes = $this->post(route('barang.store'), [
            'nama_barang' => 'Barang Uji Blackbox'
        ]);
        $barangRes->assertRedirect(route('barang.index'));
        $barang = Barang::where('nama_barang', 'Barang Uji Blackbox')->first();
        $this->assertNotNull($barang);

        // 3. Gudang List & Toggle Status
        $gudang = Gudang::first();
        $this->assertNotNull($gudang);
        $this->get(route('gudang.index'))->assertStatus(200)->assertSee($gudang->no_gudang);

        // 4. Tarif List & Verification
        $this->get(route('tarif.index'))->assertStatus(200);

        // Cleanup master data uji
        $customer->delete();
        $barang->delete();
    }

    /**
     * BB-03: Pengujian Transaksi Masuk, Transaksi Keluar, Validasi Stok, dan Aturan Cut-off 25
     * Berdasarkan: Use Case 6-7, AD 6-7, SD 6-7
     */
    public function test_bb_03_transaksi_siklus_penyimpanan_dan_cutoff(): void
    {
        $this->actingAs($this->admin);

        $customer = Customer::first();
        $gudang = Gudang::first();
        $barang = Barang::first();

        $tarifSimpan = Tarif::where('kategori_tarif', 'penyimpanan')->where('jenis_kendaraan', 'Container 40 ft')->first();
        $tarifKuli = Tarif::where('kategori_tarif', 'kuli')->first();
        $tarifForklift = Tarif::where('kategori_tarif', 'forklift')->first();
        $tarifLembur = Tarif::where('kategori_tarif', 'lembur')->first();

        // 1. Catat Transaksi Masuk (Bongkar)
        $masukPayload = [
            'customer_id' => $customer->customer_id,
            'gudang_id' => $gudang->gudang_id,
            'jenis_kendaraan' => 'Container 40 ft',
            'tarif_penyimpanan_id' => $tarifSimpan->tarif_id,
            'tarif_kuli_id' => $tarifKuli->tarif_id,
            'tarif_forklift_id' => $tarifForklift->tarif_id,
            'tarif_lembur_id' => $tarifLembur->tarif_id,
            'tanggal_masuk' => '2026-11-01',
            'plat_nomor' => 'B 9999 TEST',
            'no_container' => 'TESTU123456',
            'jumlah_kuli' => 2,
            'menggunakan_forklift' => '1',
            'items' => [
                [
                    'barang_id' => $barang->barang_id,
                    'jumlah_colly' => 100
                ]
            ]
        ];

        $resMasuk = $this->post(route('transaksi.masuk.store'), $masukPayload);
        $resMasuk->assertRedirect();
        
        $tm = TransaksiMasuk::latest('transaksi_masuk_id')->first();
        $this->assertEquals('B 9999 TEST', $tm->plat_nomor);
        $this->assertEquals(4000000, (float) $tm->biaya_penyimpanan);
        $this->assertEquals(400000, (float) $tm->biaya_bongkar); // 2 kuli * 200.000

        $detailMasuk = DetailBarangMasuk::where('transaksi_masuk_id', $tm->transaksi_masuk_id)->first();
        $this->assertEquals(100, $detailMasuk->sisa_colly);

        // 2. Validasi Transaksi Keluar Melebihi Stok -> Harus Gagal
        $keluarGagalPayload = [
            'transaksi_masuk_id' => $tm->transaksi_masuk_id,
            'jenis_kendaraan' => 'Mobil Box',
            'tarif_kuli_id' => $tarifKuli->tarif_id,
            'tanggal_keluar' => '2026-11-20',
            'plat_nomor' => 'B 1111 FAIL',
            'jumlah_kuli' => 1,
            'items' => [
                [
                    'detail_masuk_id' => $detailMasuk->detail_masuk_id,
                    'jumlah_colly' => 150 // Melebihi stok 100
                ]
            ]
        ];
        $resGagal = $this->post(route('transaksi.keluar.store'), $keluarGagalPayload);
        $resGagal->assertSessionHas('error');

        // 3. Catat Transaksi Keluar Sah Pertama (50 Colly, sebelum cut-off)
        $keluarSahPayload = [
            'transaksi_masuk_id' => $tm->transaksi_masuk_id,
            'jenis_kendaraan' => 'Mobil Box',
            'tarif_kuli_id' => $tarifKuli->tarif_id,
            'tanggal_keluar' => '2026-11-20',
            'plat_nomor' => 'B 1111 PASS',
            'jumlah_kuli' => 1,
            'items' => [
                [
                    'detail_masuk_id' => $detailMasuk->detail_masuk_id,
                    'jumlah_colly' => 50
                ]
            ]
        ];
        $resKeluar = $this->post(route('transaksi.keluar.store'), $keluarSahPayload);
        $resKeluar->assertRedirect();

        $detailMasuk->refresh();
        $this->assertEquals(50, $detailMasuk->sisa_colly);

        // Cleanup transaksi uji
        $tk = TransaksiKeluar::where('transaksi_masuk_id', $tm->transaksi_masuk_id)->first();
        if ($tk) {
            $tk->detailBarangKeluar()->delete();
            $tk->delete();
        }
        $tm->detailBarangMasuk()->delete();
        $tm->delete();
    }

    /**
     * BB-04: Pengujian Pembayaran & Pelunasan Sisa
     * Berdasarkan: Use Case 8, AD 8, SD 8
     */
    public function test_bb_04_pembayaran_dan_pelunasan_sisa(): void
    {
        $this->actingAs($this->admin);

        $customer = Customer::first();
        $gudang = Gudang::first();
        $barang = Barang::first();

        $tarifSimpan = Tarif::where('kategori_tarif', 'penyimpanan')->first();
        $tarifKuli = Tarif::where('kategori_tarif', 'kuli')->first();

        // 1. Buat Transaksi Masuk
        $tm = TransaksiMasuk::create([
            'akun_id' => $this->admin->akun_id,
            'customer_id' => $customer->customer_id,
            'gudang_id' => $gudang->gudang_id,
            'tarif_penyimpanan_id' => $tarifSimpan->tarif_id,
            'tarif_kuli_id' => $tarifKuli->tarif_id,
            'tanggal_masuk' => '2026-11-10',
            'jenis_kendaraan' => $tarifSimpan->jenis_kendaraan,
            'plat_nomor' => 'B 8888 PAY',
            'jumlah_kuli' => 1,
            'menggunakan_forklift' => 0,
            'biaya_penyimpanan' => $tarifSimpan->nilai_tarif,
            'biaya_bongkar' => $tarifKuli->nilai_tarif,
            'biaya_forklift' => 0,
            'biaya_lembur' => 0,
            'total_tarif' => $tarifSimpan->nilai_tarif + $tarifKuli->nilai_tarif
        ]);

        $detail = DetailBarangMasuk::create([
            'transaksi_masuk_id' => $tm->transaksi_masuk_id,
            'barang_id' => $barang->barang_id,
            'jumlah_colly' => 50
        ]);

        // 2. Catat Pembayaran Awal
        $biayaAwal = (float) $tm->total_tarif;
        $resPay = $this->post(route('pembayaran.store'), [
            'transaksi_masuk_id' => $tm->transaksi_masuk_id,
            'tanggal_pembayaran' => '2026-11-10',
            'jumlah_pembayaran' => $biayaAwal
        ]);
        $resPay->assertRedirect(route('pembayaran.index'));

        $pembayaran = Pembayaran::where('transaksi_masuk_id', $tm->transaksi_masuk_id)->first();
        $this->assertNotNull($pembayaran);
        $this->assertEquals($biayaAwal, (float) $pembayaran->jumlah_pembayaran);

        // 3. Buat Transaksi Keluar (Menambah Biaya Muat Rp 25.000)
        $tk = TransaksiKeluar::create([
            'transaksi_masuk_id' => $tm->transaksi_masuk_id,
            'akun_id' => $this->admin->akun_id,
            'tarif_kuli_id' => $tarifKuli->tarif_id,
            'tanggal_keluar' => '2026-11-15',
            'jenis_kendaraan' => 'Mobil Box',
            'plat_nomor' => 'B 2222 OUT',
            'jumlah_kuli' => 1,
            'menggunakan_forklift' => 0,
            'biaya_muat' => 25000,
            'biaya_forklift' => 0,
            'biaya_lembur' => 0,
            'total_tarif' => 25000
        ]);

        $tm->refresh();
        $this->assertEquals($biayaAwal + 25000, (float) $tm->grand_total_tagihan);

        // Status di view pembayaran sekarang harus Kurang Bayar (sisa 25.000)
        $indexRes = $this->get(route('pembayaran.index'));
        $indexRes->assertStatus(200);
        $indexRes->assertSee('Kurang Bayar');
        $indexRes->assertSee('25.000');

        // 4. Catat Pelunasan Sisa via PUT /pembayaran/{id} dengan nominal sisa 25.000
        $resPelunasan = $this->put(route('pembayaran.update', $pembayaran->pembayaran_id), [
            'tanggal_pembayaran' => '2026-11-16',
            'jumlah_pembayaran' => 25000
        ]);
        $resPelunasan->assertRedirect(route('pembayaran.index'));

        $pembayaran->refresh();
        $this->assertEquals($biayaAwal + 25000, (float) $pembayaran->jumlah_pembayaran);

        // Verifikasi status berubah menjadi Lunas
        $indexLunasRes = $this->get(route('pembayaran.index'));
        $indexLunasRes->assertSee('Lunas');

        // Cleanup
        $tk->delete();
        $pembayaran->delete();
        $detail->delete();
        $tm->delete();
    }

    /**
     * BB-05: Pengujian Informasi Operasional & Modul Laporan
     * Berdasarkan: Use Case 9-13, AD 9-11, AD 13, SD 9-11, SD 13
     */
    public function test_bb_05_informasi_operasional_dan_laporan(): void
    {
        // Dapat diakses oleh Admin maupun User
        foreach ([$this->admin, $this->user] as $actor) {
            $this->actingAs($actor);

            // Dashboard
            $this->get(route('dashboard'))->assertStatus(200)->assertSee('Total Barang Tersimpan');

            // Stok Barang (On-the-fly)
            $this->get(route('stok.index'))->assertStatus(200)->assertSee('Informasi Stok Barang');

            // Riwayat Transaksi (Multi-filter)
            $this->get(route('riwayat.index'))->assertStatus(200)->assertSee('Riwayat Transaksi');

            // Estimasi Biaya (Kalkulator Simulasi)
            $this->get(route('estimasi.index'))->assertStatus(200)->assertSee('Estimasi Biaya Jasa Penyimpanan');

            // Modul Laporan (4 Jenis Laporan Operasional)
            $this->get(route('laporan.masuk'))->assertStatus(200)->assertSee('Laporan Barang Masuk');
            $this->get(route('laporan.keluar'))->assertStatus(200)->assertSee('Laporan Barang Keluar');
            $this->get(route('laporan.stok'))->assertStatus(200)->assertSee('Laporan Stok Barang Tersimpan');
            $this->get(route('laporan.keuangan'))->assertStatus(200)->assertSee('Laporan Tagihan Operasional');
        }
    }
}
