@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<style>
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
        grid-template-columns: 1.5fr 1fr 1fr 1fr auto;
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
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-reset:hover {
        background-color: #e2e8f0;
    }

    /* Tabs */
    .tabs-nav {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--border);
        padding-bottom: 10px;
    }

    .tab-btn {
        padding: 8px 16px;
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

    .tab-btn:hover {
        color: var(--primary);
        background-color: #f1f5f9;
    }

    .tab-btn.active {
        color: var(--primary);
        background-color: var(--primary-light);
    }

    .tab-badge {
        font-size: 11px;
        padding: 2px 7px;
        border-radius: 10px;
        background-color: #ffffff;
        color: var(--primary);
        font-weight: 700;
    }

    /* Card Table */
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

    .table-responsive {
        overflow-x: auto;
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
        padding: 12px 14px;
        border-bottom: 1px solid var(--border);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .data-table td {
        padding: 14px;
        border-bottom: 1px solid #f1f5f9;
        color: var(--text-dark);
        vertical-align: middle;
    }

    .data-table tr:hover td {
        background-color: #fbfdfb;
    }

    .badge-masuk {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #ecfdf5;
        color: #047857;
    }

    .badge-keluar {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #fff7ed;
        color: #c2410c;
    }

    .badge-lunas {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #ecfdf5;
        color: #047857;
    }

    .badge-belum-lunas {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #fef2f2;
        color: #dc2626;
    }

    .btn-detail {
        background-color: #f8fafc;
        color: var(--primary);
        border: 1px solid #cbd5e1;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s;
    }

    .btn-detail:hover {
        background-color: var(--primary);
        color: #ffffff;
        border-color: var(--primary);
    }

    @media (max-width: 900px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header-flex">
    <div>
        <h1 class="page-title">Riwayat Transaksi</h1>
        <p class="page-subtitle">Rekapitulasi riwayat aktivitas bongkar (barang masuk) dan muat (barang keluar) gudang.</p>
    </div>
</div>

<!-- Filter Bar -->
<div class="card-filter">
    <form method="GET" action="{{ route('riwayat.index') }}">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="filter-grid">
            <div>
                <label class="filter-label">Pencarian</label>
                <input type="text" name="search" class="filter-input" value="{{ $search }}" placeholder="No. Container, Plat Nomor, Customer, Barang...">
            </div>
            <div>
                <label class="filter-label">Gudang</label>
                <select name="gudang_id" class="filter-select">
                    <option value="">Semua Gudang</option>
                    @foreach($gudangList as $g)
                        <option value="{{ $g->gudang_id }}" {{ $filterGudang == $g->gudang_id ? 'selected' : '' }}>
                            {{ $g->no_gudang }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="filter-label">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" class="filter-input" value="{{ $tanggalMulai }}">
            </div>
            <div>
                <label class="filter-label">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" class="filter-input" value="{{ $tanggalSelesai }}">
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn-filter">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <span>Filter</span>
                </button>
                <a href="{{ route('riwayat.index') }}" class="btn-reset">Reset</a>
            </div>
        </div>
    </form>
</div>

<!-- Tab Navigation -->
<div class="tabs-nav">
    <a href="{{ route('riwayat.index', array_merge(request()->query(), ['tab' => 'semua'])) }}" class="tab-btn {{ $tab == 'semua' ? 'active' : '' }}">
        <span>Semua Transaksi</span>
    </a>
    <a href="{{ route('riwayat.index', array_merge(request()->query(), ['tab' => 'masuk'])) }}" class="tab-btn {{ $tab == 'masuk' ? 'active' : '' }}">
        <span>Barang Masuk (Bongkar)</span>
        <span class="tab-badge">{{ $totalMasukCount }}</span>
    </a>
    <a href="{{ route('riwayat.index', array_merge(request()->query(), ['tab' => 'keluar'])) }}" class="tab-btn {{ $tab == 'keluar' ? 'active' : '' }}">
        <span>Barang Keluar (Muat)</span>
        <span class="tab-badge">{{ $totalKeluarCount }}</span>
    </a>
</div>

{{-- SECTION: TAB SEMUA ATAU TAB MASUK --}}
@if($tab == 'semua' || $tab == 'masuk')
<div class="card-table">
    <div class="card-table-title">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; color: #047857;"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>
        <span>Riwayat Transaksi Masuk (Bongkar)</span>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 100px;">Tanggal</th>
                    <th>Dokumen / Kendaraan</th>
                    <th>Customer</th>
                    <th>Gudang</th>
                    <th style="text-align: right;">Total Colly</th>
                    <th style="text-align: right;">Grand Total Tagihan</th>
                    <th style="text-align: center;">Status Bayar</th>
                    <th style="width: 100px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiMasuk as $tm)
                    @php
                        $collyMasuk = $tm->detailBarangMasuk->sum('jumlah_colly');
                    @endphp
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $tm->tanggal_masuk->format('d/m/Y') }}</div>
                            <span class="badge-masuk">Bongkar</span>
                        </td>
                        <td>
                            <div style="font-weight: 700;">{{ $tm->no_container ?? '-' }}</div>
                            <div style="font-size: 12px; color: #64748b;">
                                {{ $tm->jenis_kendaraan }} &bull; {{ $tm->plat_nomor }}
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $tm->customer->nama_customer ?? '-' }}</div>
                            <div style="font-size: 11px; color: #64748b;">{{ $tm->customer->no_telepon ?? '' }}</div>
                        </td>
                        <td>
                            <span style="font-weight: 600;">{{ $tm->gudang->no_gudang ?? '-' }}</span>
                        </td>
                        <td style="text-align: right; font-weight: 600;">
                            {{ number_format($collyMasuk) }} Colly
                        </td>
                        <td style="text-align: right; font-weight: 700; color: #0f172a;">
                            Rp {{ number_format($tm->grand_total_tagihan, 0, ',', '.') }}
                        </td>
                        <td style="text-align: center;">
                            @if($tm->pembayaran)
                                <span class="badge-lunas">Lunas</span>
                            @else
                                <span class="badge-belum-lunas">Belum Lunas</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('transaksi.masuk.show', $tm->transaksi_masuk_id) }}" class="btn-detail">
                                    Detail &rarr;
                                </a>
                            @else
                                <span style="font-size: 12px; color: #64748b; font-weight: 500;">Tercatat</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 28px; color: #94a3b8;">
                            Tidak ada data transaksi masuk yang sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        {{ $transaksiMasuk->links() }}
    </div>
</div>
@endif

{{-- SECTION: TAB SEMUA ATAU TAB KELUAR --}}
@if($tab == 'semua' || $tab == 'keluar')
<div class="card-table">
    <div class="card-table-title">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; color: #c2410c;"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
        <span>Riwayat Transaksi Keluar (Muat)</span>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 100px;">Tanggal</th>
                    <th>Kendaraan Muat</th>
                    <th>Ref. Transaksi Masuk</th>
                    <th>Customer</th>
                    <th>Gudang</th>
                    <th style="text-align: right;">Colly Keluar</th>
                    <th style="text-align: right;">Biaya Muat</th>
                    <th style="width: 100px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiKeluar as $tk)
                    @php
                        $collyKeluar = $tk->detailBarangKeluar->sum('jumlah_colly');
                    @endphp
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $tk->tanggal_keluar->format('d/m/Y') }}</div>
                            <span class="badge-keluar">Muat</span>
                        </td>
                        <td>
                            <div style="font-weight: 700;">{{ $tk->plat_nomor }}</div>
                            <div style="font-size: 12px; color: #64748b;">
                                {{ $tk->jenis_kendaraan }}
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $tk->transaksiMasuk->no_container ?? 'Mobil Box' }}</div>
                            <div style="font-size: 11px; color: #64748b;">
                                Masuk: {{ $tk->transaksiMasuk->tanggal_masuk->format('d/m/Y') ?? '-' }}
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $tk->transaksiMasuk->customer->nama_customer ?? '-' }}</div>
                        </td>
                        <td>
                            <span style="font-weight: 600;">{{ $tk->transaksiMasuk->gudang->no_gudang ?? '-' }}</span>
                        </td>
                        <td style="text-align: right; font-weight: 600;">
                            {{ number_format($collyKeluar) }} Colly
                        </td>
                        <td style="text-align: right; font-weight: 700; color: #0f172a;">
                            Rp {{ number_format($tk->total_tarif, 0, ',', '.') }}
                        </td>
                        <td style="text-align: center;">
                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('transaksi.keluar.show', $tk->transaksi_keluar_id) }}" class="btn-detail">
                                    Detail &rarr;
                                </a>
                            @else
                                <span style="font-size: 12px; color: #64748b; font-weight: 500;">Tercatat</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 28px; color: #94a3b8;">
                            Tidak ada data transaksi keluar yang sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        {{ $transaksiKeluar->links() }}
    </div>
</div>
@endif

@endsection
