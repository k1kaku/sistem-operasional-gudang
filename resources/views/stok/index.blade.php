@extends('layouts.app')

@section('title', 'Informasi Stok Barang Gudang')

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

    /* Top Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    @media (max-width: 800px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }

    .stat-card {
        background-color: #ffffff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .stat-val {
        font-size: 24px;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1.2;
    }

    .stat-label {
        font-size: 13px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    /* Card Table & Tabs */
    .card-table {
        background-color: #ffffff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 24px;
    }

    .filter-tabs {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--border);
        padding-bottom: 12px;
        overflow-x: auto;
    }

    .tab-btn {
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        color: #64748b;
        background-color: transparent;
        transition: all 0.2s;
        white-space: nowrap;
    }

    .tab-btn:hover {
        color: var(--text-dark);
        background-color: #f1f5f9;
    }

    .tab-btn.active {
        background-color: #e2ece4;
        color: var(--primary);
    }

    .filter-bar {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .filter-input {
        padding: 8px 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        outline: none;
        background-color: #ffffff;
    }

    .filter-input:focus {
        border-color: var(--primary);
    }

    .btn-filter {
        background-color: #f1f5f9;
        border: 1px solid var(--border);
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
    }

    .btn-filter:hover {
        background-color: #e2e8f0;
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

    .badge-tersedia {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #ecfdf5;
        color: #047857;
    }

    .badge-habis {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #f1f5f9;
        color: #94a3b8;
    }

    .badge-gudang {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #e0f2fe;
        color: #0369a1;
    }

    .notice-box {
        background-color: #f8fafc;
        border: 1px dashed var(--border);
        border-radius: 8px;
        padding: 12px 16px;
        margin-top: 20px;
        font-size: 12px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 10px;
    }
</style>

<!-- Header -->
<div class="page-header-flex">
    <div>
        <h1 class="page-title">Informasi Stok Barang</h1>
        <p class="page-subtitle">Monitoring stok barang tersimpan yang dihitung secara real-time dari riwayat bongkar dan muat.</p>
    </div>
</div>

<!-- Stats Ringkasan Stok -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background-color: #eff6ff; color: #2563eb;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 24px; height: 24px;"><line x1="12" y1="5" x2="12" y2="19"></line><polyline points="19 12 12 19 5 12"></polyline></svg>
        </div>
        <div>
            <div class="stat-val">{{ number_format($grandTotalMasuk, 0, ',', '.') }} <span style="font-size: 14px; font-weight: normal; color: var(--text-muted);">Colly</span></div>
            <div class="stat-label">Total Barang Masuk (Bongkar)</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background-color: #fff7ed; color: #ea580c;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 24px; height: 24px;"><line x1="12" y1="19" x2="12" y2="5"></line><polyline points="5 12 12 5 19 12"></polyline></svg>
        </div>
        <div>
            <div class="stat-val">{{ number_format($grandTotalKeluar, 0, ',', '.') }} <span style="font-size: 14px; font-weight: normal; color: var(--text-muted);">Colly</span></div>
            <div class="stat-label">Total Barang Keluar (Muat)</div>
        </div>
    </div>

    <div class="stat-card" style="border-color: #cbd5e1;">
        <div class="stat-icon" style="background-color: #e2ece4; color: var(--primary);">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 24px; height: 24px;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
        </div>
        <div>
            <div class="stat-val" style="color: var(--primary);">{{ number_format($grandTotalStok, 0, ',', '.') }} <span style="font-size: 14px; font-weight: normal; color: var(--text-muted);">Colly</span></div>
            <div class="stat-label">Sisa Stok Barang Tersimpan</div>
        </div>
    </div>
</div>

<!-- Card Table -->
<div class="card-table">
    <!-- Tab Navigasi -->
    <div class="filter-tabs">
        <a href="{{ route('stok.index', ['tab' => 'barang', 'search' => $search, 'gudang_id' => $gudangFilter, 'customer_id' => $customerFilter]) }}"
           class="tab-btn {{ $tab === 'barang' ? 'active' : '' }}">
            Stok per Jenis Barang
        </a>
        <a href="{{ route('stok.index', ['tab' => 'customer', 'search' => $search, 'gudang_id' => $gudangFilter, 'customer_id' => $customerFilter]) }}"
           class="tab-btn {{ $tab === 'customer' ? 'active' : '' }}">
            Stok per Customer
        </a>
        <a href="{{ route('stok.index', ['tab' => 'gudang', 'search' => $search, 'gudang_id' => $gudangFilter, 'customer_id' => $customerFilter]) }}"
           class="tab-btn {{ $tab === 'gudang' ? 'active' : '' }}">
            Stok per Gudang
        </a>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('stok.index') }}" class="filter-bar">
        <input type="hidden" name="tab" value="{{ $tab }}">

        <input type="text" name="search" class="filter-input" style="min-width: 220px;"
               value="{{ $search }}" placeholder="{{ $tab === 'customer' ? 'Cari nama customer...' : 'Cari nama barang...' }}">

        <select name="gudang_id" class="filter-input">
            <option value="">Semua Gudang</option>
            @foreach($gudangList as $g)
                <option value="{{ $g->gudang_id }}" {{ $gudangFilter == $g->gudang_id ? 'selected' : '' }}>
                    {{ $g->no_gudang }}
                </option>
            @endforeach
        </select>

        <select name="customer_id" class="filter-input">
            <option value="">Semua Customer</option>
            @foreach($customerList as $c)
                <option value="{{ $c->customer_id }}" {{ $customerFilter == $c->customer_id ? 'selected' : '' }}>
                    {{ $c->nama_customer }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn-filter">Filter</button>
        @if($search || $gudangFilter || $customerFilter)
            <a href="{{ route('stok.index', ['tab' => $tab]) }}" class="btn-filter" style="text-decoration: none;">Reset</a>
        @endif
    </form>

    <!-- Content Sesuai Tab -->
    @if($tab === 'barang')
        <!-- TAB 1: PER BARANG -->
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Barang</th>
                        <th style="text-align: right;">Total Masuk</th>
                        <th style="text-align: right;">Total Keluar</th>
                        <th style="text-align: right;">Sisa Stok (Colly)</th>
                        <th style="text-align: center; width: 120px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stokPerBarang as $idx => $b)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td style="font-weight: 600;">{{ $b['nama_barang'] }}</td>
                            <td style="text-align: right; color: #2563eb;">{{ number_format($b['total_masuk'], 0, ',', '.') }} Colly</td>
                            <td style="text-align: right; color: #ea580c;">{{ number_format($b['total_keluar'], 0, ',', '.') }} Colly</td>
                            <td style="text-align: right; font-weight: 700; font-size: 14px; color: {{ $b['sisa_stok'] > 0 ? 'var(--primary)' : '#94a3b8' }};">
                                {{ number_format($b['sisa_stok'], 0, ',', '.') }} Colly
                            </td>
                            <td style="text-align: center;">
                                @if($b['sisa_stok'] > 0)
                                    <span class="badge-tersedia">Tersedia</span>
                                @else
                                    <span class="badge-habis">Kosong</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px; color: var(--text-muted);">
                                Tidak ada data stok barang yang cocok dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    @elseif($tab === 'customer')
        <!-- TAB 2: PER CUSTOMER -->
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Customer</th>
                        <th>Ref. Transaksi</th>
                        <th>Gudang</th>
                        <th>Jenis Barang</th>
                        <th style="text-align: right;">Masuk</th>
                        <th style="text-align: right;">Keluar</th>
                        <th style="text-align: right;">Sisa Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stokPerCustomer as $idx => $c)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td style="font-weight: 600;">{{ $c['customer_nama'] }}</td>
                            <td><span style="font-weight: 600; color: #475569;">{{ $c['no_transaksi'] }}</span></td>
                            <td><span class="badge-gudang">{{ $c['gudang'] }}</span></td>
                            <td style="font-weight: 500;">{{ $c['nama_barang'] }}</td>
                            <td style="text-align: right; color: #2563eb;">{{ number_format($c['total_masuk'], 0, ',', '.') }}</td>
                            <td style="text-align: right; color: #ea580c;">{{ number_format($c['total_keluar'], 0, ',', '.') }}</td>
                            <td style="text-align: right; font-weight: 700; color: var(--primary);">
                                {{ number_format($c['sisa_stok'], 0, ',', '.') }} Colly
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 30px; color: var(--text-muted);">
                                Tidak ada data sisa stok customer saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    @else
        <!-- TAB 3: PER GUDANG -->
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Lokasi Gudang</th>
                        <th>Jenis Barang</th>
                        <th>Customer</th>
                        <th>Ref. Transaksi</th>
                        <th style="text-align: right;">Masuk</th>
                        <th style="text-align: right;">Keluar</th>
                        <th style="text-align: right;">Sisa Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stokPerGudang as $idx => $g)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td><span class="badge-gudang" style="font-size: 12px; padding: 4px 10px;">{{ $g['gudang_nama'] }}</span></td>
                            <td style="font-weight: 600;">{{ $g['nama_barang'] }}</td>
                            <td>{{ $g['customer_nama'] }}</td>
                            <td><span style="font-weight: 600; color: #475569;">{{ $g['no_transaksi'] }}</span></td>
                            <td style="text-align: right; color: #2563eb;">{{ number_format($g['total_masuk'], 0, ',', '.') }}</td>
                            <td style="text-align: right; color: #ea580c;">{{ number_format($g['total_keluar'], 0, ',', '.') }}</td>
                            <td style="text-align: right; font-weight: 700; color: {{ $g['sisa_stok'] > 0 ? 'var(--primary)' : '#94a3b8' }};">
                                {{ number_format($g['sisa_stok'], 0, ',', '.') }} Colly
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 30px; color: var(--text-muted);">
                                Tidak ada data stok di gudang ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
