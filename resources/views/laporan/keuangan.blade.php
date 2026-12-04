@extends('layouts.app')

@section('title', 'Laporan Tagihan Operasional')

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

    /* Summary Financial Cards */
    .fin-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .fin-card {
        background-color: #ffffff;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 18px 20px;
    }

    .fin-card-val {
        font-size: 20px;
        font-weight: 800;
        line-height: 1.2;
    }

    .fin-card-label {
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
        font-size: 12px;
    }

    .table-modern th {
        background-color: #f8fafc;
        color: #64748b;
        font-weight: 600;
        text-align: left;
        padding: 12px 10px;
        border-bottom: 1px solid var(--border);
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .table-modern td {
        padding: 12px 10px;
        border-bottom: 1px solid #f1f5f9;
        color: var(--text-dark);
        vertical-align: middle;
    }

    .badge-lunas {
        background-color: #ecfdf5;
        color: #047857;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-belum-lunas {
        background-color: #fef2f2;
        color: #dc2626;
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
        .filter-grid, .fin-cards-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Page Header (Screen) -->
<div class="page-header-flex">
    <div>
        <h1 class="page-title">Laporan Tagihan Operasional</h1>
        <p class="page-subtitle">Rekapitulasi tagihan biaya sewa penyimpanan, operasional bongkar/muat, perpanjangan, dan status pembayaran.</p>
    </div>
    <div>
        <a href="{{ route('laporan.keuangan.pdf', request()->query()) }}" class="btn-export-pdf" onclick="cetakPdfLangsung(event, this.href, this)">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            <span>Ekspor PDF</span>
        </a>
    </div>
</div>

@include('laporan._tabs')

<!-- Filter Bar -->
<div class="card-filter">
    <form method="GET" action="{{ route('laporan.keuangan') }}">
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
                <label class="filter-label">Status Pembayaran</label>
                <select name="status_bayar" class="filter-select">
                    <option value="semua" {{ $statusBayar == 'semua' ? 'selected' : '' }}>Semua Status</option>
                    <option value="lunas" {{ $statusBayar == 'lunas' ? 'selected' : '' }}>Lunas (Sudah Terbayar)</option>
                    <option value="belum_lunas" {{ $statusBayar == 'belum_lunas' ? 'selected' : '' }}>Belum Lunas (Sisa Tagihan)</option>
                </select>
            </div>
            <div class="btn-action-group">
                <button type="submit" class="btn-filter">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <span>Filter</span>
                </button>
                <a href="{{ route('laporan.keuangan') }}" class="btn-reset">Reset</a>
            </div>
        </div>
    </form>
</div>

<!-- Financial Summary Cards -->
<div class="fin-cards-grid">
    <div class="fin-card">
        <div class="fin-card-val" style="color: #234234;">Rp {{ number_format($grandTotalPendapatan, 0, ',', '.') }}</div>
        <div class="fin-card-label">Total Tagihan Akumulasi</div>
    </div>
    <div class="fin-card">
        <div class="fin-card-val" style="color: #047857;">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</div>
        <div class="fin-card-label">Total Pembayaran Lunas</div>
    </div>
    <div class="fin-card">
        <div class="fin-card-val" style="color: #dc2626;">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</div>
        <div class="fin-card-label">Total Tagihan Belum Lunas</div>
    </div>
    <div class="fin-card">
        <div class="fin-card-val" style="color: #b45309;">Rp {{ number_format($totalPerpanjangan, 0, ',', '.') }}</div>
        <div class="fin-card-label">Tagihan Perpanjangan (Lewat Cut-off)</div>
    </div>
</div>

<!-- Financial Breakdown Table -->
<div class="card-table">
    <div class="card-table-title">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; color: var(--primary);"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
        <span>Rincian Komponen Tagihan per Transaksi</span>
    </div>

    <div class="table-responsive">
    <table class="table-modern">
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="width: 80px;">Tgl Masuk</th>
                <th>Dokumen / Kontainer</th>
                <th>Customer</th>
                <th>Gudang</th>
                <th style="text-align: right;">Sewa Pokok</th>
                <th style="text-align: right;">Bongkar & Muat</th>
                <th style="text-align: right;">Forklift & Lembur</th>
                <th style="text-align: right;">Perpanjangan</th>
                <th style="text-align: right;">Grand Total</th>
                <th style="text-align: center; width: 90px;">Status Bayar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksiList as $idx => $tm)
                @php
                    $kuliTotal = $tm->biaya_bongkar + $tm->transaksiKeluar->sum('biaya_muat');
                    $alatLemburTotal = ($tm->biaya_forklift + $tm->transaksiKeluar->sum('biaya_forklift')) + ($tm->biaya_lembur + $tm->transaksiKeluar->sum('biaya_lembur'));
                    $perpanjangan = $tm->total_sisa_tagihan_perpanjangan;
                    $grandTotal = $tm->grand_total_tagihan;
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
                    <td style="text-align: right;">Rp {{ number_format($tm->biaya_penyimpanan, 0, ',', '.') }}</td>
                    <td style="text-align: right;">Rp {{ number_format($kuliTotal, 0, ',', '.') }}</td>
                    <td style="text-align: right;">Rp {{ number_format($alatLemburTotal, 0, ',', '.') }}</td>
                    <td style="text-align: right; color: {{ $perpanjangan > 0 ? '#b45309' : '#64748b' }};">
                        Rp {{ number_format($perpanjangan, 0, ',', '.') }}
                    </td>
                    <td style="text-align: right; font-weight: 700; color: #0f172a;">
                        Rp {{ number_format($grandTotal, 0, ',', '.') }}
                    </td>
                    <td style="text-align: center;">
                        @if($tm->pembayaran)
                            @if($tm->pembayaran->jumlah_pembayaran >= $grandTotal)
                                <span class="badge-lunas">Lunas</span>
                                <div style="font-size: 10px; color: #64748b; margin-top: 2px;">
                                    {{ \Carbon\Carbon::parse($tm->pembayaran->tanggal_pembayaran)->format('d/m/Y') }}
                                </div>
                            @else
                                <span class="badge-belum-lunas">Kurang Bayar</span>
                                <div style="font-size: 10px; color: #dc2626; margin-top: 2px; font-weight: 600;">
                                    Sisa: Rp {{ number_format($grandTotal - $tm->pembayaran->jumlah_pembayaran, 0, ',', '.') }}
                                </div>
                            @endif
                        @else
                            <span class="badge-belum-lunas">Belum Lunas</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="text-align: center; padding: 28px; color: #94a3b8;">
                        Tidak ada transaksi pada kriteria filter laporan tagihan ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f8fafc; font-weight: 700;">
                <td colspan="5" style="text-align: right;">TOTAL:</td>
                <td style="text-align: right;">Rp {{ number_format($totalPenyimpanan, 0, ',', '.') }}</td>
                <td style="text-align: right;">Rp {{ number_format($totalBongkar + $totalMuat, 0, ',', '.') }}</td>
                <td style="text-align: right;">Rp {{ number_format($totalForklift + $totalLembur, 0, ',', '.') }}</td>
                <td style="text-align: right; color: #b45309;">Rp {{ number_format($totalPerpanjangan, 0, ',', '.') }}</td>
                <td style="text-align: right; font-size: 13px; color: #234234;">Rp {{ number_format($grandTotalPendapatan, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    </div>
</div>

@include('laporan._pdf_print_script')
@endsection
