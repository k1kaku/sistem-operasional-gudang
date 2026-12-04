@extends('layouts.app')

@section('title', 'Daftar Transaksi Barang Keluar')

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

    .btn-primary-action {
        background-color: var(--primary);
        color: #ffffff;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: background-color 0.2s;
    }

    .btn-primary-action:hover {
        background-color: var(--primary-hover);
    }

    .card-table {
        background-color: #ffffff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 24px;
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

    .badge-gudang {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #e0f2fe;
        color: #0369a1;
    }

    .badge-ref {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #f1f5f9;
        color: #475569;
        text-decoration: none;
    }

    .badge-ref:hover {
        background-color: #e2e8f0;
    }

    .btn-detail {
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid var(--border);
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .btn-detail:hover {
        background-color: #e2e8f0;
    }
</style>

<!-- Header -->
<div class="page-header-flex">
    <div>
        <h1 class="page-title">Transaksi Barang Keluar (Muat)</h1>
        <p class="page-subtitle">Daftar pengeluaran dan muat barang titipan customer dari gudang penyimpanan.</p>
    </div>
    <a href="{{ route('transaksi.keluar.create') }}" class="btn-primary-action">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        <span>Catat Barang Keluar</span>
    </a>
</div>

<!-- Table Card -->
<div class="card-table">
    <!-- Filter Bar -->
    <form method="GET" action="{{ route('transaksi.keluar.index') }}" class="filter-bar">
        <input type="text" name="search" class="filter-input" style="min-width: 240px;" value="{{ $search }}" placeholder="Cari plat nomor, no container, customer...">

        <input type="date" name="tgl_mulai" class="filter-input" value="{{ $tglMulai }}" title="Tanggal Mulai">
        <span style="color: #94a3b8;">s/d</span>
        <input type="date" name="tgl_selesai" class="filter-input" value="{{ $tglSelesai }}" title="Tanggal Selesai">

        <button type="submit" class="btn-filter">Filter</button>
        @if($search || $tglMulai || $tglSelesai)
            <a href="{{ route('transaksi.keluar.index') }}" class="btn-filter" style="text-decoration: none; display: inline-flex; align-items: center;">Reset</a>
        @endif
    </form>

    <!-- Table -->
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Transaksi</th>
                    <th>Tanggal Keluar</th>
                    <th>Customer</th>
                    <th>Gudang</th>
                    <th>Ref. Masuk</th>
                    <th>Kendaraan / Plat</th>
                    <th>Total Colly Keluar</th>
                    <th>Biaya Muat</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $t)
                    <tr>
                        <td style="font-weight: 600; color: var(--primary);">TK-{{ str_pad($t->transaksi_keluar_id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ \Carbon\Carbon::parse($t->tanggal_keluar)->format('d/m/Y') }}</td>
                        <td style="font-weight: 600;">{{ $t->transaksiMasuk->customer->nama_customer ?? '-' }}</td>
                        <td>
                            <span class="badge-gudang">{{ $t->transaksiMasuk->gudang->no_gudang ?? '-' }}</span>
                        </td>
                        <td>
                            <a href="{{ route('transaksi.masuk.show', $t->transaksi_masuk_id) }}" class="badge-ref" title="Lihat Transaksi Masuk">
                                TM-{{ str_pad($t->transaksi_masuk_id, 3, '0', STR_PAD_LEFT) }}
                            </a>
                        </td>
                        <td>
                            <div>{{ $t->jenis_kendaraan }}</div>
                            <small style="color: #64748b;">{{ $t->plat_nomor }} {{ $t->no_container ? '('.$t->no_container.')' : '' }}</small>
                        </td>
                        <td style="font-weight: 700; color: #b91c1c;">
                            {{ number_format($t->detailBarangKeluar->sum('jumlah_colly'), 0, ',', '.') }} Colly
                        </td>
                        <td style="font-weight: 600;">
                            Rp {{ number_format($t->total_tarif, 0, ',', '.') }}
                        </td>
                        <td style="text-align: center;">
                            <a href="{{ route('transaksi.keluar.show', $t->transaksi_keluar_id) }}" class="btn-detail">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                                Rincian & Sisa
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 40px; color: var(--text-muted);">
                            <div style="font-size: 14px; margin-bottom: 8px;">Belum ada riwayat transaksi barang keluar</div>
                            <a href="{{ route('transaksi.keluar.create') }}" class="btn-primary-action" style="font-size: 12px; padding: 6px 14px;">Catat Pengeluaran Pertama</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 20px;">
        {{ $transaksi->links() }}
    </div>
</div>
@endsection
