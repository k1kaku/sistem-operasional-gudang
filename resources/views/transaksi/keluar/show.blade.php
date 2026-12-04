@extends('layouts.app')

@section('title', 'Detail Transaksi Barang Keluar')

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

    .breadcrumb-nav a:hover {
        color: var(--primary);
    }

    .page-header-flex {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .page-title {
        font-size: 22px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 4px;
    }

    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }

    @media (max-width: 900px) {
        .grid-2 {
            grid-template-columns: 1fr;
        }
    }

    .info-card {
        background-color: #ffffff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 20px 24px;
    }

    .info-card-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 10px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 7px 0;
        font-size: 13px;
        border-bottom: 1px dashed #f1f5f9;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        color: var(--text-muted);
    }

    .info-val {
        font-weight: 600;
        color: var(--text-dark);
        text-align: right;
    }

    .table-custom {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        margin-top: 12px;
    }

    .table-custom th {
        background-color: #f8fafc;
        padding: 10px 14px;
        font-weight: 600;
        color: #475569;
        text-align: left;
        border-bottom: 1px solid var(--border);
    }

    .table-custom td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        color: var(--text-dark);
    }

    .badge-alert-warning {
        background-color: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 13px;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .badge-alert-info {
        background-color: #f0fdf4;
        color: #166534;
        border: 1px solid #bbf7d0;
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 13px;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    /* Style Tabel Study Case User */
    .study-case-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        background-color: #fdf6f6;
        border-radius: 8px;
        overflow: hidden;
    }

    .study-case-table th {
        background-color: #fce8e8;
        padding: 12px 16px;
        color: #334155;
        font-weight: 700;
        border-bottom: 1px solid #f3d4d4;
    }

    .study-case-table td {
        padding: 12px 16px;
        border-bottom: 1px solid #fae1e1;
        color: #1e293b;
    }

    .study-case-table tr:last-child td {
        background-color: #fae1e1;
        font-weight: 700;
        border-bottom: none;
    }
</style>

<!-- Breadcrumb -->
<div class="breadcrumb-nav">
    <a href="{{ route('transaksi.keluar.index') }}">Transaksi</a>
    <span>&rsaquo;</span>
    <a href="{{ route('transaksi.keluar.index') }}">Barang Keluar</a>
    <span>&rsaquo;</span>
    <span>TK-{{ str_pad($keluar->transaksi_keluar_id, 3, '0', STR_PAD_LEFT) }}</span>
</div>

<!-- Header -->
<div class="page-header-flex">
    <div>
        <h1 class="page-title">Detail Transaksi Barang Keluar</h1>
        <p style="font-size: 13px; color: var(--text-muted);">
            No. Dokumen: <strong>TK-{{ str_pad($keluar->transaksi_keluar_id, 3, '0', STR_PAD_LEFT) }}</strong> | Ref Masuk: <strong>TM-{{ str_pad($masuk->transaksi_masuk_id, 3, '0', STR_PAD_LEFT) }}</strong>
        </p>
    </div>
    <div style="display: flex; gap: 8px;">
        <a href="{{ route('transaksi.keluar.index') }}" class="btn-secondary" style="padding: 8px 16px; font-size: 13px; text-decoration: none;">&larr; Kembali</a>
    </div>
</div>

<!-- Cut-off Notification Banner -->
@if($isLewatCutOff)
    <div class="badge-alert-warning">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px; flex-shrink: 0; color: #d97706;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
        <div>
            <strong>Peringatan Periode Cut-Off Penyimpanan:</strong>
            Barang masuk tanggal <strong>{{ \Carbon\Carbon::parse($masuk->tanggal_masuk)->format('d F Y') }}</strong> memiliki batas cut-off periode penyimpanan pada <strong>{{ $cutOff->format('d F Y') }}</strong> (aturan tanggal 25). Karena pengeluaran dilakukan pada <strong>{{ \Carbon\Carbon::parse($keluar->tanggal_keluar)->format('d F Y') }}</strong> (melewati tanggal cut-off), sisa barang yang masih tersimpan dikenakan perpanjangan tagihan penyimpanan periode berikutnya.
        </div>
    </div>
@else
    <div class="badge-alert-info">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px; flex-shrink: 0; color: #16a34a;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        <div>
            <strong>Dalam Periode Penyimpanan:</strong>
            Pengeluaran dilakukan pada <strong>{{ \Carbon\Carbon::parse($keluar->tanggal_keluar)->format('d F Y') }}</strong> sebelum / bertepatan dengan batas cut-off tanggal <strong>{{ $cutOff->format('d F Y') }}</strong>. Tidak ada penambahan biaya sisa tagihan penyimpanan periode berjalan.
        </div>
    </div>
@endif

<!-- Info Grids -->
<div class="grid-2">
    <!-- Kolom 1: Informasi Muat & Kendaraan -->
    <div class="info-card">
        <div class="info-card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; color: var(--primary);"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
            <span>Informasi Pengeluaran (Muat)</span>
        </div>
        <div class="info-row">
            <span class="info-label">Customer</span>
            <span class="info-val">{{ $masuk->customer->nama_customer }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Gudang Penyimpanan</span>
            <span class="info-val">{{ $masuk->gudang->no_gudang }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Tanggal Keluar</span>
            <span class="info-val">{{ \Carbon\Carbon::parse($keluar->tanggal_keluar)->format('d F Y') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Jenis Kendaraan Muat</span>
            <span class="info-val">{{ $keluar->jenis_kendaraan }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Plat Nomor</span>
            <span class="info-val">{{ $keluar->plat_nomor }}</span>
        </div>
        @if($keluar->no_container)
        <div class="info-row">
            <span class="info-label">Nomor Container</span>
            <span class="info-val">{{ $keluar->no_container }}</span>
        </div>
        @endif
        <div class="info-row">
            <span class="info-label">Tenaga Muat</span>
            <span class="info-val">{{ $keluar->jumlah_kuli }} Kuli</span>
        </div>
        <div class="info-row">
            <span class="info-label">Bantuan Forklift</span>
            <span class="info-val">{{ $keluar->menggunakan_forklift ? 'Ya (Digunakan)' : 'Tidak' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Lembur Operasional</span>
            <span class="info-val">{{ $keluar->jenis_lembur ?? 'Normal' }}</span>
        </div>
    </div>

    <!-- Kolom 2: Rincian Biaya Muat (Operasional) -->
    <div class="info-card">
        <div class="info-card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; color: var(--primary);"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            <span>Biaya Operasional Muat</span>
        </div>
        <div class="info-row">
            <span class="info-label">Biaya Muat (Kuli {{ $keluar->jenis_kendaraan }})</span>
            <span class="info-val">Rp {{ number_format($keluar->biaya_muat, 0, ',', '.') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Biaya Forklift</span>
            <span class="info-val">Rp {{ number_format($keluar->biaya_forklift, 0, ',', '.') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Biaya Lembur ({{ $keluar->jenis_lembur ?? 'Normal' }})</span>
            <span class="info-val">Rp {{ number_format($keluar->biaya_lembur, 0, ',', '.') }}</span>
        </div>
        <div class="info-row" style="font-size: 15px; margin-top: 10px; border-top: 2px solid #f1f5f9; padding-top: 12px;">
            <span class="info-label" style="font-weight: 700; color: var(--text-dark);">Total Biaya Muat</span>
            <span class="info-val" style="color: var(--primary); font-size: 17px; font-weight: 800;">
                Rp {{ number_format($keluar->total_tarif, 0, ',', '.') }}
            </span>
        </div>
    </div>
</div>

<!-- Rincian Barang yang Dikeluarkan -->
<div class="info-card" style="margin-bottom: 24px;">
    <div class="info-card-title">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; color: var(--primary);"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
        <span>Barang yang Dikeluarkan pada Transaksi Ini</span>
    </div>
    <table class="table-custom">
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Jenis Barang</th>
                <th style="text-align: right;">Jumlah Dikeluarkan</th>
                <th style="width: 100px;">Satuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($keluar->detailBarangKeluar as $idx => $dbk)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td style="font-weight: 600;">{{ $dbk->detailBarangMasuk->barang->nama_barang }}</td>
                    <td style="text-align: right; font-weight: 700; color: #b91c1c;">
                        {{ number_format($dbk->jumlah_colly, 0, ',', '.') }}
                    </td>
                    <td>Colly</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f8fafc; font-weight: 700;">
                <td colspan="2">Total Barang Keluar</td>
                <td style="text-align: right; color: #b91c1c; font-size: 15px;">
                    {{ number_format($keluar->detailBarangKeluar->sum('jumlah_colly'), 0, ',', '.') }}
                </td>
                <td>Colly</td>
            </tr>
        </tfoot>
    </table>
</div>

<!-- Perhitungan Sisa Barang dan Tagihan (Sesuai Format Study Case User) -->
<div class="info-card">
    <div class="info-card-title" style="justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 8px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; color: #b91c1c;"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
            <span>Perhitungan Sisa Barang dan Tagihan (Periode Penyimpanan)</span>
        </div>
        <span style="font-size: 12px; font-weight: 500; color: #64748b;">
            Ref Biaya Masuk Kontainer: Rp {{ number_format($masuk->biaya_penyimpanan, 0, ',', '.') }}
        </span>
    </div>

    <p style="font-size: 13px; color: #64748b; margin-bottom: 16px;">
        Format tabel di bawah ini merefleksikan perhitungan sisa barang dan tagihan per jenis barang setelah pengeluaran:
    </p>

    <!-- Tabel persis gambar study case user -->
    <div style="overflow-x: auto;">
        <table class="study-case-table">
            <thead>
                <tr>
                    <th style="text-align: left;">Jenis barang</th>
                    <th style="text-align: right;">Sisa</th>
                    <th style="text-align: right;">Tarif/colly</th>
                    <th style="text-align: right;">Sisa tagihan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rincianSisa as $item)
                    <tr>
                        <td style="font-weight: 600;">{{ $item['nama_barang'] }}</td>
                        <td style="text-align: right; font-weight: 600;">{{ number_format($item['sisa_colly'], 0, ',', '.') }}</td>
                        <td style="text-align: right;">Rp{{ number_format($item['tarif_per_colly'], 0, ',', '.') }}</td>
                        <td style="text-align: right; font-weight: 600;">
                            @if($isLewatCutOff)
                                Rp{{ number_format($item['sisa_tagihan'], 0, ',', '.') }}
                            @else
                                <span style="color: #64748b; font-weight: normal;">Rp0 (Dalam periode)</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td>Total</td>
                    <td style="text-align: right; font-weight: 700;">{{ number_format($rincianSisa->sum('sisa_colly'), 0, ',', '.') }}</td>
                    <td></td>
                    <td style="text-align: right; font-size: 16px; font-weight: 800; color: #1e293b;">
                        @if($isLewatCutOff)
                            Rp{{ number_format($totalSisaTagihan, 0, ',', '.') }}
                        @else
                            Rp0
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    @if(!$isLewatCutOff)
        <p style="font-size: 12px; color: #64748b; margin-top: 12px; font-style: italic;">
            * Catatan: Karena pengeluaran dilakukan sebelum tanggal cut-off ({{ $cutOff->format('d/m/Y') }}), sisa barang belum dikenakan tagihan perpanjangan. Tagihan baru akan dihitung jika barang masih berada di gudang melampaui tanggal cut-off.
        </p>
    @else
        <p style="font-size: 12px; color: #64748b; margin-top: 12px; font-style: italic;">
            * Catatan: Sisa tagihan belum termasuk biaya operasional muat/kuli (Rp {{ number_format($keluar->total_tarif, 0, ',', '.') }}).
        </p>
    @endif

    <div style="background-color: #f8fafc; border: 1px dashed var(--border); border-radius: 8px; padding: 12px 16px; margin-top: 16px; font-size: 13px; color: #334155;">
        <strong>Informasi Tagihan Terpadu:</strong>
        Biaya muat pengeluaran ini (Rp {{ number_format($keluar->total_tarif, 0, ',', '.') }})
        @if($isLewatCutOff && $totalSisaTagihan > 0)
            beserta tagihan perpanjangan penyimpanan (Rp {{ number_format($totalSisaTagihan, 0, ',', '.') }})
        @endif
        secara otomatis diakumulasikan ke dalam <strong>Total Tagihan Akhir Transaksi Masuk TM-{{ str_pad($masuk->transaksi_masuk_id, 3, '0', STR_PAD_LEFT) }}</strong> dan ditagihkan melalui modul <strong><a href="{{ route('pembayaran.index') }}" style="color: var(--primary);">Pembayaran</a></strong>.
    </div>
</div>
@endsection
