@extends('layouts.app')

@section('title', 'Detail Transaksi Masuk TM-' . $masuk->transaksi_masuk_id)

@section('content')
<style>
    .breadcrumb-nav {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 16px;
    }

    .breadcrumb-nav a {
        color: var(--text-muted);
        text-decoration: none;
    }

    .header-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .grid-2 {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 24px;
        margin-bottom: 24px;
    }

    .card-detail {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 24px;
    }

    .card-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 16px;
        border-bottom: 1px solid var(--border);
        padding-bottom: 10px;
    }

    .info-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        font-size: 13px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
    }

    .info-label {
        color: #64748b;
    }

    .info-val {
        font-weight: 600;
        color: var(--text-dark);
        text-align: right;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .data-table th {
        background-color: #f8fafc;
        color: #64748b;
        font-weight: 600;
        text-align: left;
        padding: 10px 14px;
        border-bottom: 1px solid var(--border);
        font-size: 12px;
    }

    .data-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        color: var(--text-dark);
    }

    .badge-lunas {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        background-color: #ecfdf5;
        color: #047857;
    }

    .badge-belum {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        background-color: #fef2f2;
        color: #b91c1c;
    }

    .btn-action-primary {
        background-color: var(--primary);
        color: #ffffff;
        padding: 9px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-back {
        background-color: #ffffff;
        border: 1px solid var(--border);
        color: #475569;
        padding: 9px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    @media (max-width: 900px) {
        .grid-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Breadcrumbs -->
<div class="breadcrumb-nav">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span>&rsaquo;</span>
    <a href="{{ route('transaksi.masuk.index') }}">Transaksi Masuk</a>
    <span>&rsaquo;</span>
    <span style="color: var(--text-dark); font-weight: 600;">TM-{{ $masuk->transaksi_masuk_id }}</span>
</div>

<div class="header-actions">
    <div>
        <h1 class="page-title">Detail Transaksi Masuk #TM-{{ $masuk->transaksi_masuk_id }}</h1>
        <p style="font-size: 13px; color: #64748b; margin-top: 4px;">
            Tanggal: <strong>{{ $masuk->tanggal_masuk->format('d F Y') }}</strong> &bull; Dicatat oleh: {{ $masuk->akun->username ?? 'Admin' }}
        </p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('transaksi.masuk.index') }}" class="btn-back">Kembali</a>
        @if($masuk->detailBarangMasuk->sum('sisa_colly') > 0)
            <a href="{{ route('transaksi.keluar.create', ['masuk_id' => $masuk->transaksi_masuk_id]) }}" class="btn-action-primary">
                + Catat Muat / Barang Keluar
            </a>
        @endif
    </div>
</div>

<div class="grid-2">
    <!-- Informasi Transaksi -->
    <div class="card-detail">
        <h2 class="card-title">Informasi Operasional Bongkar</h2>
        <div class="info-list">
            <div class="info-row">
                <span class="info-label">Customer Pemilik Barang</span>
                <span class="info-val">{{ $masuk->customer->nama_customer }} (Telp: {{ $masuk->customer->no_telepon }})</span>
            </div>
            <div class="info-row">
                <span class="info-label">Gudang Penyimpanan</span>
                <span class="info-val">{{ $masuk->gudang->no_gudang }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Jenis Kendaraan</span>
                <span class="info-val">{{ $masuk->jenis_kendaraan }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Nomor Plat Polisi</span>
                <span class="info-val">{{ $masuk->plat_nomor }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Nomor Kontainer</span>
                <span class="info-val">{{ $masuk->no_container ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tenaga Bongkar (Kuli)</span>
                <span class="info-val">{{ $masuk->jumlah_kuli }} Orang</span>
            </div>
            <div class="info-row">
                <span class="info-label">Penggunaan Forklift</span>
                <span class="info-val">{{ $masuk->menggunakan_forklift ? 'Ya' : 'Tidak' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Kondisi Lembur</span>
                <span class="info-val">{{ $masuk->jenis_lembur ?? 'Normal' }}</span>
            </div>
        </div>
    </div>

    <!-- Rincian Biaya & Status Pembayaran -->
    <div class="card-detail">
        <h2 class="card-title">Rincian Akumulasi Tagihan & Pembayaran</h2>
        <div class="info-list">
            <div class="info-row">
                <span class="info-label">Biaya Penyimpanan (Bulan 1)</span>
                <span class="info-val">Rp {{ number_format($masuk->biaya_penyimpanan, 0, ',', '.') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Biaya Bongkar (Kuli)</span>
                <span class="info-val">Rp {{ number_format($masuk->biaya_bongkar, 0, ',', '.') }}</span>
            </div>
            @if($masuk->biaya_forklift > 0)
            <div class="info-row">
                <span class="info-label">Biaya Forklift (Bongkar)</span>
                <span class="info-val">Rp {{ number_format($masuk->biaya_forklift, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($masuk->biaya_lembur > 0)
            <div class="info-row">
                <span class="info-label">Biaya Lembur (Bongkar)</span>
                <span class="info-val">Rp {{ number_format($masuk->biaya_lembur, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="info-row" style="background-color: #f8fafc; padding: 6px 8px; border-radius: 6px;">
                <span class="info-label" style="font-weight: 600;">Subtotal Tagihan Masuk</span>
                <span class="info-val" style="color: #334155;">Rp {{ number_format($masuk->total_biaya_masuk, 0, ',', '.') }}</span>
            </div>

            <!-- Akumulasi Biaya Muat Keluar -->
            <div class="info-row" style="margin-top: 6px;">
                <span class="info-label">
                    Akumulasi Biaya Muat ({{ $masuk->transaksiKeluar->count() }}x Keluar)
                </span>
                <span class="info-val" style="color: #ea580c;">
                    + Rp {{ number_format($masuk->total_biaya_keluar, 0, ',', '.') }}
                </span>
            </div>

            <!-- Biaya Perpanjangan Periode jika lewat Cut-Off -->
            @if($masuk->total_sisa_tagihan_perpanjangan > 0)
            <div class="info-row" style="background-color: #fef2f2; padding: 6px 8px; border-radius: 6px;">
                <span class="info-label" style="color: #b91c1c; font-weight: 600;">
                    Perpanjangan Penyimpanan (Lewat Cut-Off 25)
                </span>
                <span class="info-val" style="color: #b91c1c; font-weight: 700;">
                    + Rp {{ number_format($masuk->total_sisa_tagihan_perpanjangan, 0, ',', '.') }}
                </span>
            </div>
            @endif

            <!-- Grand Total -->
            <div class="info-row" style="border-top: 2px solid var(--border); padding-top: 10px; font-size: 15px; margin-top: 8px;">
                <span class="info-label" style="font-weight: 700; color: var(--text-dark);">Total Tagihan Akhir Customer</span>
                <span class="info-val" style="color: var(--primary); font-size: 17px; font-weight: 800;">
                    Rp {{ number_format($masuk->grand_total_tagihan, 0, ',', '.') }}
                </span>
            </div>

            <div class="info-row" style="margin-top: 12px; align-items: center;">
                <span class="info-label">Status Pembayaran:</span>
                <span class="{{ $masuk->status_pembayaran === 'Lunas' ? 'badge-lunas' : 'badge-belum' }}">
                    {{ $masuk->status_pembayaran }}
                </span>
            </div>

            @if($masuk->pembayaran)
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; padding: 10px; border-radius: 6px; font-size: 12px; color: #065f46; margin-top: 8px;">
                    Dibayar Lunas pada: <strong>{{ \Carbon\Carbon::parse($masuk->pembayaran->tanggal_pembayaran)->format('d/m/Y') }}</strong><br>
                    Jumlah Diterima: <strong>Rp {{ number_format($masuk->pembayaran->jumlah_pembayaran, 0, ',', '.') }}</strong>
                </div>
            @else
                <div style="margin-top: 12px; text-align: right;">
                    <a href="{{ route('pembayaran.index', ['search' => 'TM-' . str_pad($masuk->transaksi_masuk_id, 3, '0', STR_PAD_LEFT)]) }}"
                       class="btn-action-primary" style="font-size: 12px; padding: 6px 14px; text-decoration: none; display: inline-block;">
                        Buka Menu Pembayaran &rarr;
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Card Riwayat Transaksi Keluar (Muat) yang Terkait -->
<div class="card-detail" style="margin-bottom: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid var(--border); padding-bottom: 10px;">
        <h2 class="card-title" style="margin-bottom: 0; border-bottom: none; padding-bottom: 0;">Riwayat Pengeluaran (Muat) dari Transaksi Ini</h2>
        <span style="font-size: 12px; color: #64748b;">Total {{ $masuk->transaksiKeluar->count() }} kali pengeluaran</span>
    </div>

    @if($masuk->transaksiKeluar->count() > 0)
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No. Transaksi Keluar</th>
                        <th>Tanggal Muat</th>
                        <th>Kendaraan / Plat</th>
                        <th style="text-align: right;">Jumlah Dikeluarkan</th>
                        <th style="text-align: right;">Biaya Muat (Kuli dkk)</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($masuk->transaksiKeluar as $tk)
                        <tr>
                            <td style="font-weight: 600; color: var(--primary);">
                                TK-{{ str_pad($tk->transaksi_keluar_id, 3, '0', STR_PAD_LEFT) }}
                            </td>
                            <td>{{ \Carbon\Carbon::parse($tk->tanggal_keluar)->format('d/m/Y') }}</td>
                            <td>
                                {{ $tk->jenis_kendaraan }} ({{ $tk->plat_nomor }})
                            </td>
                            <td style="text-align: right; font-weight: 700; color: #b91c1c;">
                                {{ number_format($tk->detailBarangKeluar->sum('jumlah_colly'), 0, ',', '.') }} Colly
                            </td>
                            <td style="text-align: right; font-weight: 600;">
                                Rp {{ number_format($tk->total_tarif, 0, ',', '.') }}
                            </td>
                            <td style="text-align: center;">
                                <a href="{{ route('transaksi.keluar.show', $tk->transaksi_keluar_id) }}" class="btn-back" style="font-size: 11px; padding: 4px 10px; text-decoration: none;">
                                    Lihat Rincian
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div style="text-align: center; padding: 20px; color: #94a3b8; font-size: 13px;">
            Belum ada barang yang dikeluarkan dari transaksi masuk ini.
        </div>
    @endif
</div>

<!-- Card Rincian Barang Tersimpan & Sisa Stok -->
<div class="card-detail">
    <h2 class="card-title">Rincian Barang & Posisi Stok Saat Ini</h2>
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Barang</th>
                    <th style="text-align: right;">Total Masuk (Colly)</th>
                    <th style="text-align: right;">Sudah Keluar (Colly)</th>
                    <th style="text-align: right;">Sisa Tersimpan (Colly)</th>
                    <th style="text-align: right;">Estimasi Tarif / Colly</th>
                    <th style="text-align: center;">Status Barang</th>
                </tr>
            </thead>
            <tbody>
                @foreach($masuk->detailBarangMasuk as $idx => $item)
                    @php
                        $tarifPerColly = $item->jumlah_colly > 0 ? ceil(($masuk->biaya_penyimpanan / $item->jumlah_colly) / 100) * 100 : 0;
                    @endphp
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td style="font-weight: 600;">{{ $item->barang->nama_barang }}</td>
                        <td style="text-align: right;">{{ number_format($item->jumlah_colly) }}</td>
                        <td style="text-align: right; color: #b45309;">{{ number_format($item->jumlah_keluar) }}</td>
                        <td style="text-align: right; font-weight: 700; color: #047857;">{{ number_format($item->sisa_colly) }}</td>
                        <td style="text-align: right; color: #64748b;">Rp {{ number_format($tarifPerColly, 0, ',', '.') }}</td>
                        <td style="text-align: center;">
                            @if($item->sisa_colly == 0)
                                <span style="color: #64748b; font-size: 12px; font-weight: 600;">Habis Dikeluarkan</span>
                            @else
                                <span style="color: #047857; font-size: 12px; font-weight: 600;">Tersimpan</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
