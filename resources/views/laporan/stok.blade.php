@extends('layouts.app')

@section('title', 'Laporan Stok Barang')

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
        grid-template-columns: 2fr 1.5fr auto;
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

    .badge-status-ada {
        background-color: #ecfdf5;
        color: #047857;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-status-habis {
        background-color: #f1f5f9;
        color: #64748b;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }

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
        <h1 class="page-title">Laporan Stok Barang Tersimpan</h1>
        <p class="page-subtitle">Rekapitulasi sisa posisi fisik stok barang yang tersimpan di seluruh gudang.</p>
    </div>
    <div>
        <a href="{{ route('laporan.stok.pdf', request()->query()) }}" class="btn-export-pdf" onclick="cetakPdfLangsung(event, this.href, this)">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            <span>Ekspor PDF</span>
        </a>
    </div>
</div>

@include('laporan._tabs')

<!-- Filter Bar -->
<div class="card-filter">
    <form method="GET" action="{{ route('laporan.stok') }}">
        <div class="filter-grid">
            <div>
                <label class="filter-label">Cari Nama Barang</label>
                <input type="text" name="search" class="filter-input" value="{{ $search }}" placeholder="Contoh: Semen, Beras, Keramik...">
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
            <div class="btn-action-group">
                <button type="submit" class="btn-filter">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <span>Filter</span>
                </button>
                <a href="{{ route('laporan.stok') }}" class="btn-reset">Reset</a>
            </div>
        </div>
    </form>
</div>

<!-- Summary Cards Grid -->
<div class="summary-cards-grid">
    <div class="summary-card">
        <div class="summary-card-val" style="color: var(--primary);">{{ number_format(count($rekapStokBarang)) }}</div>
        <div class="summary-card-label">Jenis Komoditas Barang</div>
    </div>
    <div class="summary-card">
        <div class="summary-card-val" style="color: #047857;">{{ number_format($totalSemuaMasuk) }} Colly</div>
        <div class="summary-card-label">Akumulasi Masuk</div>
    </div>
    <div class="summary-card">
        <div class="summary-card-val" style="color: #c2410c;">{{ number_format($totalSemuaKeluar) }} Colly</div>
        <div class="summary-card-label">Akumulasi Keluar</div>
    </div>
    <div class="summary-card">
        <div class="summary-card-val" style="color: #234234;">{{ number_format($totalSemuaStok) }} Colly</div>
        <div class="summary-card-label">Total Sisa Stok Tersimpan</div>
    </div>
</div>

<!-- TABEL REKAP STOK PER GUDANG -->
<div class="card-table">
    <div class="card-table-title">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; color: var(--primary);"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
        <span>Rekapitulasi Kapasitas & Posisi Stok per Gudang</span>
    </div>

    <div class="table-responsive">
    <table class="table-modern">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th>Nomor Gudang</th>
                <th>Status Operasional</th>
                <th style="text-align: right;">Total Colly Masuk</th>
                <th style="text-align: right;">Total Colly Keluar</th>
                <th style="text-align: right;">Sisa Stok di Gudang</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekapPerGudang as $idx => $g)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td style="font-weight: 700; font-size: 14px;">{{ $g['no_gudang'] }}</td>
                    <td>
                        <span class="badge-status-ada">{{ ucfirst($g['status']) }}</span>
                    </td>
                    <td style="text-align: right; color: #047857;">{{ number_format($g['total_masuk']) }} Colly</td>
                    <td style="text-align: right; color: #c2410c;">{{ number_format($g['total_keluar']) }} Colly</td>
                    <td style="text-align: right; font-weight: 700; font-size: 14px; color: #0f172a;">
                        {{ number_format($g['sisa_stok']) }} Colly
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>

<!-- TABEL RINCIAN PER BARANG -->
<div class="card-table">
    <div class="card-table-title">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; color: var(--primary);"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
        <span>Rincian Stok Fisik per Komoditas Barang</span>
    </div>

    <div class="table-responsive">
    <table class="table-modern">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th>Nama Komoditas Barang</th>
                <th>Satuan</th>
                <th style="text-align: right;">Total Masuk</th>
                <th style="text-align: right;">Total Keluar</th>
                <th style="text-align: right;">Sisa Stok Saat Ini</th>
                <th style="text-align: center; width: 120px;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekapStokBarang as $idx => $item)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td style="font-weight: 700;">{{ $item['nama_barang'] }}</td>
                    <td>Colly</td>
                    <td style="text-align: right; color: #047857;">{{ number_format($item['total_masuk']) }}</td>
                    <td style="text-align: right; color: #c2410c;">{{ number_format($item['total_keluar']) }}</td>
                    <td style="text-align: right; font-weight: 700; font-size: 14px; color: #0f172a;">
                        {{ number_format($item['sisa_stok']) }} Colly
                    </td>
                    <td style="text-align: center;">
                        @if($item['sisa_stok'] > 0)
                            <span class="badge-status-ada">Tersedia</span>
                        @else
                            <span class="badge-status-habis">Kosong</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 24px; color: #94a3b8;">
                        Tidak ada komoditas barang yang memiliki riwayat stok.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f8fafc; font-weight: 700;">
                <td colspan="3" style="text-align: right;">TOTAL KESELURUHAN:</td>
                <td style="text-align: right; color: #047857;">{{ number_format($totalSemuaMasuk) }}</td>
                <td style="text-align: right; color: #c2410c;">{{ number_format($totalSemuaKeluar) }}</td>
                <td style="text-align: right; font-size: 15px; color: #0f172a;">{{ number_format($totalSemuaStok) }} Colly</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    </div>
</div>

@include('laporan._pdf_print_script')
@endsection
