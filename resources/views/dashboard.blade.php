@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    .page-header {
        margin-bottom: 28px;
    }

    .page-title {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 6px;
        letter-spacing: -0.02em;
    }

    .page-subtitle {
        font-size: 15px;
        color: var(--text-muted);
    }

    /* 4 Stat Cards Grid */
    .stat-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .stat-card-custom {
        border-radius: 12px;
        padding: 18px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .stat-card-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
    }

    .card-mint {
        background-color: #f2f8f4;
        border: 1px solid #e1efe5;
    }

    .card-blue {
        background-color: #f0f6ff;
        border: 1px solid #e0edff;
    }

    .card-orange {
        background-color: #fff8ed;
        border: 1px solid #ffedd5;
    }

    .card-purple {
        background-color: #faf5ff;
        border: 1px solid #f3e8ff;
    }

    .stat-icon-wrapper {
        width: 46px;
        height: 46px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .icon-bg-mint { background-color: #e2f2e7; color: #2e6648; }
    .icon-bg-blue { background-color: #dbeafe; color: #1d4ed8; }
    .icon-bg-orange { background-color: #ffedd5; color: #c2410c; }
    .icon-bg-purple { background-color: #f3e8ff; color: #7e22ce; }

    .stat-info {
        display: flex;
        flex-direction: column;
    }

    .stat-number {
        font-size: 24px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.15;
    }

    .stat-label-text {
        font-size: 12.5px;
        color: #64748b;
        margin-top: 4px;
        font-weight: 500;
    }

    /* 2 Columns Section */
    .dashboard-two-col {
        display: grid;
        grid-template-columns: 1.35fr 1fr;
        gap: 20px;
    }

    .card-panel {
        background-color: #ffffff;
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    }

    .panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }

    .panel-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .panel-link {
        font-size: 14px;
        font-weight: 600;
        color: #475569;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: color 0.2s;
    }

    .panel-link:hover {
        color: var(--primary);
    }

    /* Activity Table */
    .table-responsive {
        overflow-x: auto;
    }

    .table-modern {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .table-modern th {
        background-color: #f8fafc;
        color: #64748b;
        font-weight: 600;
        text-align: left;
        padding: 13px 16px;
        font-size: 13px;
        border-bottom: 1px solid var(--border);
    }

    .table-modern td {
        padding: 16px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        line-height: 1.45;
    }

    .table-modern tr:last-child td {
        border-bottom: none;
    }

    .badge-status-aktif {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        background-color: #ecfdf5;
        color: #047857;
    }

    .badge-masuk {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        background-color: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
        white-space: nowrap;
    }

    .badge-keluar {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        white-space: nowrap;
    }

    /* Bar Chart Component */
    .chart-container {
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        height: 230px;
        padding: 24px 16px 14px 48px;
        position: relative;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 24px;
    }

    .chart-y-axis {
        position: absolute;
        left: 0;
        top: 14px;
        bottom: 28px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        font-size: 12px;
        color: #94a3b8;
    }

    .bar-group {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        height: 100%;
        justify-content: flex-end;
    }

    .bar-pill {
        width: 56px;
        border-radius: 8px 8px 0 0;
        transition: height 0.3s ease;
        position: relative;
        display: flex;
        justify-content: center;
    }

    .bar-val {
        position: absolute;
        top: -22px;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
    }

    .bar-green { background-color: #97c2ab; }
    .bar-blue { background-color: #9ab0c5; }
    .bar-tan { background-color: #dbc3ae; }

    .bar-label {
        font-size: 13px;
        color: #64748b;
        font-weight: 600;
        white-space: nowrap;
    }

    /* Responsive */
    @media (max-width: 1100px) {
        .stat-cards-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .dashboard-two-col {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .stat-cards-grid {
            grid-template-columns: 1fr;
        }
        .chart-container {
            padding: 20px 8px 12px 36px;
            height: 190px;
        }
        .bar-pill {
            width: 38px;
        }
    }
</style>

<!-- Header -->
<div class="page-header">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Selamat datang kembali, {{ ucfirst(Auth::user()->username ?? 'Admin') }}.</p>
</div>

<!-- 4 Stat Cards Grid -->
<div class="stat-cards-grid">
    <!-- Card 1: Total Barang Tersimpan -->
    <div class="stat-card-custom card-mint">
        <div class="stat-icon-wrapper icon-bg-mint">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 28px; height: 28px;">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                <line x1="12" y1="22.08" x2="12" y2="12"></line>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-number">{{ number_format($totalStok) }}</span>
            <span class="stat-label-text">Total Barang Tersimpan</span>
        </div>
    </div>

    <!-- Card 2: Transaksi Masuk Bulan Ini -->
    <div class="stat-card-custom card-blue">
        <div class="stat-icon-wrapper icon-bg-blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 28px; height: 28px;">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <polyline points="19 12 12 19 5 12"></polyline>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-number">{{ number_format($transaksiMasukBulanIni) }}</span>
            <span class="stat-label-text">Transaksi Masuk Bulan Ini</span>
        </div>
    </div>

    <!-- Card 3: Transaksi Keluar Bulan Ini -->
    <div class="stat-card-custom card-orange">
        <div class="stat-icon-wrapper icon-bg-orange">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 28px; height: 28px;">
                <line x1="12" y1="19" x2="12" y2="5"></line>
                <polyline points="5 12 12 5 19 12"></polyline>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-number">{{ number_format($transaksiKeluarBulanIni) }}</span>
            <span class="stat-label-text">Transaksi Keluar Bulan Ini</span>
        </div>
    </div>

    <!-- Card 4: Tagihan Belum Lunas -->
    <div class="stat-card-custom card-purple">
        <div class="stat-icon-wrapper icon-bg-purple">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 28px; height: 28px;">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-number">{{ number_format($tagihanBelumLunas) }}</span>
            <span class="stat-label-text">Tagihan Belum Lunas</span>
        </div>
    </div>
</div>

<!-- 2-Column Section: Transaksi Terbaru & Stok Barang per Gudang -->
<div class="dashboard-two-col">
    <!-- Left Column: Transaksi Terbaru -->
    <div class="card-panel">
        <div class="panel-header">
            <h2 class="panel-title">Transaksi Terbaru</h2>
            <a href="{{ route('riwayat.index') }}" class="panel-link">
                <span>Lihat Semua</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th style="width: 120px;">No. Transaksi</th>
                        <th style="width: 100px;">Tanggal</th>
                        <th style="width: 130px;">Jenis</th>
                        <th>Customer / Gudang</th>
                        <th style="text-align: right; width: 100px;">Total Colly</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTransactions as $tx)
                        <tr>
                            <td>
                                <a href="{{ $tx->link }}" style="font-weight: 700; color: #1e3a8a; text-decoration: none; font-family: monospace; font-size: 13px;">
                                    {{ $tx->kode }}
                                </a>
                            </td>
                            <td style="color: #64748b; font-size: 13px; white-space: nowrap;">
                                {{ $tx->tanggal->format('d/m/Y') }}
                            </td>
                            <td>
                                <span class="{{ $tx->badge }}">
                                    {{ $tx->jenis }}
                                </span>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: var(--text-dark);">{{ $tx->customer }}</div>
                                <div style="font-size: 12px; color: #64748b;">Lokasi: {{ $tx->gudang }}</div>
                            </td>
                            <td style="text-align: right; font-weight: 700; color: var(--text-dark);">
                                {{ number_format($tx->total_colly) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #94a3b8; padding: 28px;">
                                Belum ada transaksi yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Column: Stok Barang per Gudang -->
    <div class="card-panel">
        <div class="panel-header">
            <h2 class="panel-title">Stok Barang per Gudang</h2>
        </div>

        <!-- Visual Bar Chart -->
        @php
            $barColors = ['bar-green', 'bar-blue', 'bar-tan'];
            $maxVal = max(1, collect($stokPerGudang)->max('jumlah_colly'));
            // Hitung skala Y-axis yang rapi (nice ticks)
            $rawStep = $maxVal / 4;
            $magnitude = pow(10, floor(log10(max(1, $rawStep))));
            $niceStep = ceil($rawStep / $magnitude) * $magnitude;
            $maxScale = $niceStep * 4;
            $yTicks = [];
            for ($i = 4; $i >= 0; $i--) {
                $yTicks[] = number_format($niceStep * $i);
            }
        @endphp
        <div class="chart-container">
            <div class="chart-y-axis">
                @foreach($yTicks as $tick)
                    <span>{{ $tick }}</span>
                @endforeach
            </div>

            @foreach($stokPerGudang as $idx => $gudang)
                @php
                    $val = $gudang['jumlah_colly'];
                    $heightPct = min(100, max(4, round(($val / $maxScale) * 100)));
                    $colorClass = $barColors[$idx % count($barColors)];
                @endphp
                <div class="bar-group">
                    <div class="bar-pill {{ $colorClass }}" style="height: {{ $heightPct }}%;">
                        <span class="bar-val">{{ number_format($val) }}</span>
                    </div>
                    <span class="bar-label">{{ $gudang['no_gudang'] }}</span>
                </div>
            @endforeach
        </div>

        <!-- Mini Table Gudang Status -->
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Gudang</th>
                        <th>Jumlah Barang</th>
                        <th style="text-align: right;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stokPerGudang as $gudang)
                        <tr>
                            <td style="font-weight: 600;">{{ $gudang['no_gudang'] }}</td>
                            <td>{{ number_format($gudang['jumlah_colly']) }} Colly</td>
                            <td style="text-align: right;">
                                <span class="badge-status-aktif">
                                    {{ ucfirst($gudang['status']) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
