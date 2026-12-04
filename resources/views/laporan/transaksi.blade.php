@extends('layouts.app')

@section('title', 'Laporan Barang Masuk & Keluar')

@section('content')
<style>
    /* Styling Umum Layar */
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

    .page-subtitle {
        font-size: 13px;
        color: var(--text-muted);
    }

    /* Tab Navigasi Laporan */
    .laporan-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 24px;
        border-bottom: 1px solid var(--border);
        padding-bottom: 10px;
    }

    .laporan-tab-item {
        padding: 9px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        color: #64748b;
        background: transparent;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .laporan-tab-item:hover {
        color: var(--primary);
        background-color: #f1f5f9;
    }

    .laporan-tab-item.active {
        color: var(--primary);
        background-color: var(--primary-light);
    }

    /* Filter Card */
    .card-filter {
        background-color: #ffffff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr 1.2fr auto;
        gap: 14px;
        align-items: flex-end;
    }

    .filter-label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 6px;
    }

    .filter-input, .filter-select {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        color: var(--text-dark);
        outline: none;
        background-color: #ffffff;
    }

    .filter-input:focus, .filter-select:focus {
        border-color: var(--primary);
    }

    .btn-action-group {
        display: flex;
        gap: 8px;
    }

    .btn-filter {
        background-color: var(--primary);
        color: #ffffff;
        border: none;
        padding: 9px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s;
    }

    .btn-filter:hover {
        background-color: var(--primary-hover);
    }

    .btn-reset {
        background-color: #f1f5f9;
        color: #475569;
        border: 1px solid var(--border);
        padding: 9px 14px;
        border-radius: 8px;
        font-size: 13px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-reset:hover {
        background-color: #e2e8f0;
    }

    /* Summary Cards */
    .summary-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .summary-card {
        background-color: #ffffff;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 18px 20px;
    }

    .summary-card-val {
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.2;
    }

    .summary-card-label {
        font-size: 12px;
        color: #64748b;
        margin-top: 4px;
    }

    /* Table Card */
    .card-table {
        background-color: #ffffff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .card-table-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .table-modern {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .table-modern th {
        background-color: #f8fafc;
        color: #64748b;
        font-weight: 600;
        text-align: left;
        padding: 12px 14px;
        border-bottom: 1px solid var(--border);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .table-modern td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        color: var(--text-dark);
        vertical-align: middle;
    }

    .badge-tag {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-masuk { background-color: #ecfdf5; color: #047857; }
    .badge-keluar { background-color: #fff7ed; color: #c2410c; }

    .btn-export-pdf {
        background-color: #0f766e;
        color: #ffffff;
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        transition: background-color 0.2s;
    }

    .btn-export-pdf:hover {
        background-color: #115e59;
    }

    @media (max-width: 900px) {
        .filter-grid, .summary-cards-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Page Header (Screen) -->
<div class="page-header-flex">
    <div>
        <h1 class="page-title">Laporan Barang Masuk & Keluar</h1>
        <p class="page-subtitle">Rekapitulasi aktivitas bongkar (barang masuk) dan muat (barang keluar).</p>
    </div>
    <div>
        <a href="{{ route('laporan.transaksi.pdf', request()->query()) }}" class="btn-export-pdf" onclick="cetakPdfLangsung(event, this.href, this)">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            <span>Ekspor PDF</span>
        </a>
    </div>
</div>

<!-- Laporan Tabs Navigation -->
<div class="laporan-tabs">
    <a href="{{ route('laporan.transaksi') }}" class="laporan-tab-item active">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>
        <span>Barang Masuk & Keluar</span>
    </a>
    <a href="{{ route('laporan.stok') }}" class="laporan-tab-item">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
        <span>Stok Barang Tersimpan</span>
    </a>
    <a href="{{ route('laporan.keuangan') }}" class="laporan-tab-item">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
        <span>Tagihan Operasional</span>
    </a>
</div>

<!-- Filter Bar -->
<div class="card-filter">
    <form method="GET" action="{{ route('laporan.transaksi') }}">
        <div class="filter-grid">
            <div>
                <label class="filter-label">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" class="filter-input" value="{{ $tanggalMulai }}">
            </div>
            <div>
                <label class="filter-label">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" class="filter-input" value="{{ $tanggalSelesai }}">
            </div>
            <div>
                <label class="filter-label">Gudang</label>
                <select name="gudang_id" class="filter-select">
                    <option value="">Semua Gudang</option>
                    @foreach($gudangList as $g)
                        <option value="{{ $g->gudang_id }}" {{ $gudangId == $g->gudang_id ? 'selected' : '' }}>
                            {{ $g->no_gudang }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="filter-label">Jenis Aktivitas</label>
                <select name="jenis" class="filter-select">
                    <option value="semua" {{ $jenis == 'semua' ? 'selected' : '' }}>Semua Aktivitas</option>
                    <option value="masuk" {{ $jenis == 'masuk' ? 'selected' : '' }}>Barang Masuk (Bongkar)</option>
                    <option value="keluar" {{ $jenis == 'keluar' ? 'selected' : '' }}>Barang Keluar (Muat)</option>
                </select>
            </div>
            <div class="btn-action-group">
                <button type="submit" class="btn-filter">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <span>Filter</span>
                </button>
                <a href="{{ route('laporan.transaksi') }}" class="btn-reset">Reset</a>
            </div>
        </div>
    </form>
</div>

<!-- Summary Cards Grid -->
<div class="summary-cards-grid">
    <div class="summary-card">
        <div class="summary-card-val" style="color: #047857;">{{ number_format($totalTransaksiMasuk) }}</div>
        <div class="summary-card-label">Total Aktivitas Bongkar</div>
    </div>
    <div class="summary-card">
        <div class="summary-card-val" style="color: #047857;">{{ number_format($totalCollyMasuk) }} Colly</div>
        <div class="summary-card-label">Total Volume Colly Masuk</div>
    </div>
    <div class="summary-card">
        <div class="summary-card-val" style="color: #c2410c;">{{ number_format($totalTransaksiKeluar) }}</div>
        <div class="summary-card-label">Total Aktivitas Muat</div>
    </div>
    <div class="summary-card">
        <div class="summary-card-val" style="color: #c2410c;">{{ number_format($totalCollyKeluar) }} Colly</div>
        <div class="summary-card-label">Total Volume Colly Keluar</div>
    </div>
</div>

{{-- TABEL 1: BARANG MASUK --}}
@if($jenis == 'semua' || $jenis == 'masuk')
<div class="card-table">
    <div class="card-table-title">
        <span class="badge-tag badge-masuk">Bongkar</span>
        <span>Daftar Transaksi Barang Masuk</span>
    </div>

    <table class="table-modern">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th style="width: 90px;">Tanggal</th>
                <th>No. Kontainer / Plat</th>
                <th>Customer</th>
                <th>Gudang</th>
                <th>Rincian Barang</th>
                <th style="text-align: right;">Total Colly</th>
                <th>Alat & Tenaga</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataMasuk as $idx => $tm)
                @php
                    $collyTotal = $tm->detailBarangMasuk->sum('jumlah_colly');
                @endphp
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $tm->tanggal_masuk->format('d/m/Y') }}</td>
                    <td>
                        <strong>{{ $tm->no_container ?? '-' }}</strong><br>
                        <span style="font-size: 11px; color: #64748b;">{{ $tm->jenis_kendaraan }} &bull; {{ $tm->plat_nomor }}</span>
                    </td>
                    <td>{{ $tm->customer->nama_customer ?? '-' }}</td>
                    <td><strong>{{ $tm->gudang->no_gudang ?? '-' }}</strong></td>
                    <td>
                        @foreach($tm->detailBarangMasuk as $det)
                            <div>&bull; {{ $det->barang->nama_barang ?? '-' }}: <strong>{{ number_format($det->jumlah_colly) }}</strong> colly</div>
                        @endforeach
                    </td>
                    <td style="text-align: right; font-weight: 700;">{{ number_format($collyTotal) }}</td>
                    <td style="font-size: 12px;">
                        {{ $tm->jumlah_kuli }} Kuli
                        @if($tm->menggunakan_forklift) &bull; Forklift @endif
                        @if($tm->jenis_lembur && $tm->jenis_lembur !== 'Normal') &bull; Lembur @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 24px; color: #94a3b8;">
                        Tidak ada data transaksi barang masuk pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endif

{{-- TABEL 2: BARANG KELUAR --}}
@if($jenis == 'semua' || $jenis == 'keluar')
<div class="card-table">
    <div class="card-table-title">
        <span class="badge-tag badge-keluar">Muat</span>
        <span>Daftar Transaksi Barang Keluar</span>
    </div>

    <table class="table-modern">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th style="width: 90px;">Tanggal</th>
                <th>Kendaraan Muat</th>
                <th>Customer</th>
                <th>Gudang Asal</th>
                <th>Rincian Barang Keluar</th>
                <th style="text-align: right;">Colly Keluar</th>
                <th>Ref. Dokumen Masuk</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataKeluar as $idx => $tk)
                @php
                    $collyTotalKeluar = $tk->detailBarangKeluar->sum('jumlah_colly');
                @endphp
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $tk->tanggal_keluar->format('d/m/Y') }}</td>
                    <td>
                        <strong>{{ $tk->plat_nomor }}</strong><br>
                        <span style="font-size: 11px; color: #64748b;">{{ $tk->jenis_kendaraan }}</span>
                    </td>
                    <td>{{ $tk->transaksiMasuk->customer->nama_customer ?? '-' }}</td>
                    <td><strong>{{ $tk->transaksiMasuk->gudang->no_gudang ?? '-' }}</strong></td>
                    <td>
                        @foreach($tk->detailBarangKeluar as $detK)
                            <div>&bull; {{ $detK->detailBarangMasuk->barang->nama_barang ?? '-' }}: <strong>{{ number_format($detK->jumlah_colly) }}</strong> colly</div>
                        @endforeach
                    </td>
                    <td style="text-align: right; font-weight: 700; color: #c2410c;">{{ number_format($collyTotalKeluar) }}</td>
                    <td style="font-size: 12px;">
                        {{ $tk->transaksiMasuk->no_container ?? 'Mobil Box' }}
                        <div style="font-size: 11px; color: #64748b;">(Tgl: {{ $tk->transaksiMasuk->tanggal_masuk->format('d/m/Y') }})</div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 24px; color: #94a3b8;">
                        Tidak ada data transaksi barang keluar pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endif

@include('laporan._pdf_print_script')
@endsection
