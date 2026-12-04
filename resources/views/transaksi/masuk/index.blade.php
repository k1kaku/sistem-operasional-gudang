@extends('layouts.app')

@section('title', 'Daftar Transaksi Barang Masuk')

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

    .badge-lunas {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #ecfdf5;
        color: #047857;
    }

    .badge-belum {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #fef2f2;
        color: #b91c1c;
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
        <h1 class="page-title">Transaksi Barang Masuk</h1>
        <p class="page-subtitle">Daftar pencatatan aktivitas bongkar dan penerimaan barang customer ke gudang.</p>
    </div>
    <a href="{{ route('transaksi.masuk.create') }}" class="btn-primary-action">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        <span>Catat Barang Masuk</span>
    </a>
</div>

<!-- Table Card -->
<div class="card-table">
    <!-- Filter Bar -->
    <form method="GET" action="{{ route('transaksi.masuk.index') }}" class="filter-bar">
        <input type="text" name="search" class="filter-input" style="min-width: 240px;" value="{{ $search }}" placeholder="Cari no container, plat, customer...">

        <select name="gudang_id" class="filter-input">
            <option value="">Semua Gudang</option>
            @foreach($gudangList as $g)
                <option value="{{ $g->gudang_id }}" {{ $gudangId == $g->gudang_id ? 'selected' : '' }}>
                    {{ $g->no_gudang }}
                </option>
            @endforeach
        </select>

        <input type="date" name="tgl_mulai" class="filter-input" value="{{ $tglMulai }}" title="Tanggal Mulai">
        <span style="color: #94a3b8;">s/d</span>
        <input type="date" name="tgl_selesai" class="filter-input" value="{{ $tglSelesai }}" title="Tanggal Selesai">

        <button type="submit" class="btn-filter">Filter</button>
        @if($search || $gudangId || $tglMulai || $tglSelesai)
            <a href="{{ route('transaksi.masuk.index') }}" style="font-size: 13px; color: #dc2626; text-decoration: none; margin-left: 4px;">Reset</a>
        @endif
    </form>

    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Transaksi</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Gudang</th>
                    <th>Kendaraan & Kontainer</th>
                    <th>Total Colly</th>
                    <th>Total Biaya</th>
                    <th style="text-align: center;">Status Bayar</th>
                    <th style="text-align: center; width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $t)
                    <tr>
                        <td style="font-weight: 700; color: #1e3a8a;">
                            TM-{{ $t->transaksi_masuk_id }}
                        </td>
                        <td style="white-space: nowrap;">
                            {{ $t->tanggal_masuk->format('d/m/Y') }}
                        </td>
                        <td style="font-weight: 600;">
                            {{ $t->customer->nama_customer }}
                        </td>
                        <td>
                            <span class="badge-gudang">{{ $t->gudang->no_gudang }}</span>
                        </td>
                        <td>
                            <div>{{ $t->jenis_kendaraan }} ({{ $t->plat_nomor }})</div>
                            @if($t->no_container)
                                <div style="font-size: 11px; color: #64748b;">No: {{ $t->no_container }}</div>
                            @endif
                        </td>
                        <td style="font-weight: 600;">
                            {{ number_format($t->total_colly_masuk) }} Colly
                        </td>
                        <td style="font-weight: 700; color: #0f172a;">
                            <div>Rp {{ number_format($t->grand_total_tagihan, 0, ',', '.') }}</div>
                            @if($t->total_biaya_keluar > 0 || $t->total_sisa_tagihan_perpanjangan > 0)
                                <small style="color: #64748b; font-size: 11px; font-weight: normal; display: block; line-height: 1.2; margin-top: 2px;">
                                    @if($t->total_biaya_keluar > 0)
                                        + Muat: {{ number_format($t->total_biaya_keluar, 0, ',', '.') }}
                                    @endif
                                    @if($t->total_sisa_tagihan_perpanjangan > 0)
                                        <br><span style="color: #b91c1c;">+ Perpanjang: {{ number_format($t->total_sisa_tagihan_perpanjangan, 0, ',', '.') }}</span>
                                    @endif
                                </small>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <span class="{{ $t->status_pembayaran === 'Lunas' ? 'badge-lunas' : 'badge-belum' }}">
                                {{ $t->status_pembayaran }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <a href="{{ route('transaksi.masuk.show', $t->transaksi_masuk_id) }}" class="btn-detail">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 40px; color: #94a3b8;">
                            Belum ada riwayat transaksi barang masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $transaksi->links() }}
    </div>
</div>
@endsection
