<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\Gudang;
use App\Models\Tarif;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Default
        $admin = Akun::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $user = Akun::create([
            'username' => 'user',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);

        // 2. Data Master Gudang (Gudang 8, 9, 10)
        Gudang::create(['no_gudang' => 'Gudang 8', 'status' => 'aktif']);
        Gudang::create(['no_gudang' => 'Gudang 9', 'status' => 'aktif']);
        Gudang::create(['no_gudang' => 'Gudang 10', 'status' => 'aktif']);

        // 3. Data Master Tarif Sesuai Aturan Bisnis
        // A. Tarif Penyimpanan (per bulan)
        Tarif::create([
            'kategori_tarif' => 'penyimpanan',
            'jenis_kendaraan' => 'Mobil Box',
            'jenis_lembur' => null,
            'nilai_tarif' => 1000000,
            'satuan' => 'per bulan',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => null,
            'status' => 'aktif',
        ]);
        Tarif::create([
            'kategori_tarif' => 'penyimpanan',
            'jenis_kendaraan' => 'Container 20 ft',
            'jenis_lembur' => null,
            'nilai_tarif' => 2500000,
            'satuan' => 'per bulan',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => null,
            'status' => 'aktif',
        ]);
        Tarif::create([
            'kategori_tarif' => 'penyimpanan',
            'jenis_kendaraan' => 'Container 40 ft',
            'jenis_lembur' => null,
            'nilai_tarif' => 4000000,
            'satuan' => 'per bulan',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => null,
            'status' => 'aktif',
        ]);
        Tarif::create([
            'kategori_tarif' => 'penyimpanan',
            'jenis_kendaraan' => 'Container 45 ft',
            'jenis_lembur' => null,
            'nilai_tarif' => 5000000,
            'satuan' => 'per bulan',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => null,
            'status' => 'aktif',
        ]);

        // B. Tarif Kuli / Tenaga Kerja (per aktivitas bongkar/muat)
        Tarif::create([
            'kategori_tarif' => 'kuli',
            'jenis_kendaraan' => 'Mobil Box',
            'jenis_lembur' => null,
            'nilai_tarif' => 25000,
            'satuan' => 'per aktivitas',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => null,
            'status' => 'aktif',
        ]);
        Tarif::create([
            'kategori_tarif' => 'kuli',
            'jenis_kendaraan' => 'Container 20 ft',
            'jenis_lembur' => null,
            'nilai_tarif' => 200000,
            'satuan' => 'per aktivitas',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => null,
            'status' => 'aktif',
        ]);
        Tarif::create([
            'kategori_tarif' => 'kuli',
            'jenis_kendaraan' => 'Container 40 ft',
            'jenis_lembur' => null,
            'nilai_tarif' => 400000,
            'satuan' => 'per aktivitas',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => null,
            'status' => 'aktif',
        ]);
        Tarif::create([
            'kategori_tarif' => 'kuli',
            'jenis_kendaraan' => 'Container 45 ft',
            'jenis_lembur' => null,
            'nilai_tarif' => 450000,
            'satuan' => 'per aktivitas',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => null,
            'status' => 'aktif',
        ]);

        // C. Tarif Forklift (per penggunaan)
        Tarif::create([
            'kategori_tarif' => 'forklift',
            'jenis_kendaraan' => null,
            'jenis_lembur' => null,
            'nilai_tarif' => 1500000,
            'satuan' => 'per penggunaan',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => null,
            'status' => 'aktif',
        ]);

        // D. Tarif Lembur
        Tarif::create([
            'kategori_tarif' => 'lembur',
            'jenis_kendaraan' => null,
            'jenis_lembur' => 'Hari Kerja (>17.00) / Akhir Pekan (>15.00)',
            'nilai_tarif' => 500000,
            'satuan' => 'per kejadian',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => null,
            'status' => 'aktif',
        ]);
        Tarif::create([
            'kategori_tarif' => 'lembur',
            'jenis_kendaraan' => null,
            'jenis_lembur' => 'Hari Libur Nasional',
            'nilai_tarif' => 750000,
            'satuan' => 'per kejadian',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => null,
            'status' => 'aktif',
        ]);
    }
}
