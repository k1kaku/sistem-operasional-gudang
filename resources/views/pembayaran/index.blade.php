@extends('layouts.app')

@section('title', 'Data Pembayaran')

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

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    @media (max-width: 900px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 500px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }

    .stat-card {
        background-color: #ffffff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .stat-val {
        font-size: 20px;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1.2;
    }

    .stat-label {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    /* Card Table */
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
        padding: 7px 14px;
        border-radius: 6px;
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

    .badge-lunas {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #ecfdf5;
        color: #047857;
    }

    .badge-belum {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #fef2f2;
        color: #b91c1c;
    }

    .badge-kurang {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }

    .btn-bayar {
        background-color: var(--primary, #406354);
        color: #ffffff;
        border: none;
        padding: 8px 14px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s, transform 0.1s;
    }

    .btn-bayar:hover {
        background-color: var(--primary-hover, #324f43);
        color: #ffffff;
    }

    .btn-lunasi {
        background-color: #d97706;
        color: #ffffff;
        border: none;
        padding: 8px 14px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s, transform 0.1s;
    }

    .btn-lunasi:hover {
        background-color: #b45309;
        color: #ffffff;
    }

    /* Modal */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(15, 23, 42, 0.5);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        padding: 20px;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-box {
        background-color: #ffffff;
        border-radius: 12px;
        width: 100%;
        max-width: 500px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .modal-header {
        padding: 18px 24px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .modal-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .modal-body {
        padding: 24px;
    }

    .modal-footer {
        padding: 16px 24px;
        background-color: #f8fafc;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }

    .form-control {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        outline: none;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: var(--primary);
    }

    .info-summary-box {
        background-color: #f8fafc;
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 16px;
        font-size: 13px;
    }

    .info-summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 4px;
    }
</style>

<!-- Header -->
<div class="page-header-flex">
    <div>
        <h1 class="page-title">Pembayaran Transaksi</h1>
        <p class="page-subtitle">Kelola status tagihan biaya penyimpanan & operasional bongkar serta pencatatan pembayaran customer.</p>
    </div>
</div>

<!-- Stats Ringkasan -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background-color: #eff6ff; color: #2563eb;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 22px; height: 22px;"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
        </div>
        <div>
            <div class="stat-val">{{ $totalTagihanTransaksi }}</div>
            <div class="stat-label">Total Transaksi</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background-color: #ecfdf5; color: #059669;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 22px; height: 22px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        </div>
        <div>
            <div class="stat-val" style="color: #059669;">{{ $totalLunas }}</div>
            <div class="stat-label">Tagihan Lunas</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background-color: #fffbeb; color: #b45309;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 22px; height: 22px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        </div>
        <div>
            <div class="stat-val" style="color: {{ $totalBelumLunas > 0 ? '#b45309' : '#64748b' }};">{{ $totalBelumLunas }}</div>
            <div class="stat-label">Belum Lunas / Kurang</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background-color: #e2ece4; color: var(--primary);">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 22px; height: 22px;"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
        </div>
        <div>
            <div class="stat-val" style="font-size: 16px; color: var(--primary);">Rp {{ number_format($nominalTerbayar, 0, ',', '.') }}</div>
            <div class="stat-label">Total Dana Diterima</div>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="card-table">
    <!-- Tab Filter Status -->
    <div class="filter-tabs">
        <a href="{{ route('pembayaran.index', ['status' => 'semua', 'search' => $search]) }}"
           class="tab-btn {{ empty($status) || $status === 'semua' ? 'active' : '' }}">
            Semua Tagihan ({{ $totalTagihanTransaksi }})
        </a>
        <a href="{{ route('pembayaran.index', ['status' => 'belum', 'search' => $search]) }}"
           class="tab-btn {{ $status === 'belum' ? 'active' : '' }}">
            Belum Lunas / Kurang ({{ $totalBelumLunas }})
        </a>
        <a href="{{ route('pembayaran.index', ['status' => 'lunas', 'search' => $search]) }}"
           class="tab-btn {{ $status === 'lunas' ? 'active' : '' }}">
            Sudah Lunas ({{ $totalLunas }})
        </a>
    </div>

    <!-- Search Form -->
    <form method="GET" action="{{ route('pembayaran.index') }}" class="filter-bar">
        <input type="hidden" name="status" value="{{ $status }}">
        <input type="text" name="search" class="filter-input" style="min-width: 260px;"
               value="{{ $search }}" placeholder="Cari no transaksi, plat, customer...">

        <button type="submit" class="btn-filter">Cari</button>
        @if($search)
            <a href="{{ route('pembayaran.index', ['status' => $status]) }}" class="btn-filter" style="text-decoration: none;">Reset</a>
        @endif
    </form>

    <!-- Table -->
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Transaksi</th>
                    <th>Tanggal Masuk</th>
                    <th>Customer</th>
                    <th>Gudang</th>
                    <th>Kendaraan / Plat</th>
                    <th style="text-align: right;">Total Tagihan</th>
                    <th style="text-align: center;">Status</th>
                    <th>Tgl Bayar</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $t)
                    <tr>
                        <td style="font-weight: 600; color: var(--primary);">
                            <a href="{{ route('transaksi.masuk.show', $t->transaksi_masuk_id) }}" style="color: inherit; text-decoration: none;" title="Lihat Detail Transaksi">
                                TM-{{ str_pad($t->transaksi_masuk_id, 3, '0', STR_PAD_LEFT) }}
                            </a>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($t->tanggal_masuk)->format('d/m/Y') }}</td>
                        <td style="font-weight: 600;">{{ $t->customer->nama_customer ?? '-' }}</td>
                        <td>{{ $t->gudang->no_gudang ?? '-' }}</td>
                        <td>
                            <div>{{ $t->jenis_kendaraan }}</div>
                            <small style="color: #64748b;">{{ $t->plat_nomor }} {{ $t->no_container ? '('.$t->no_container.')' : '' }}</small>
                        </td>
                        <td style="text-align: right;">
                            <div style="font-weight: 700; font-size: 14px; color: var(--primary);">
                                Rp {{ number_format($t->grand_total_tagihan, 0, ',', '.') }}
                            </div>
                            @if($t->total_biaya_keluar > 0 || $t->total_sisa_tagihan_perpanjangan > 0)
                                <small style="color: #64748b; font-size: 11px; display: block; line-height: 1.3; margin-top: 2px;">
                                    Masuk: {{ number_format($t->total_biaya_masuk, 0, ',', '.') }}
                                    @if($t->total_biaya_keluar > 0)
                                        <br><span style="color: #ea580c;">+ Muat: {{ number_format($t->total_biaya_keluar, 0, ',', '.') }}</span>
                                    @endif
                                    @if($t->total_sisa_tagihan_perpanjangan > 0)
                                        <br><span style="color: #b91c1c;">+ Perpanjang: {{ number_format($t->total_sisa_tagihan_perpanjangan, 0, ',', '.') }}</span>
                                    @endif
                                </small>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @php
                                $terbayar = $t->pembayaran ? (float) $t->pembayaran->jumlah_pembayaran : 0;
                                $grandTotal = (float) $t->grand_total_tagihan;
                                $sisaKurang = max(0, $grandTotal - $terbayar);
                            @endphp

                            @if($t->pembayaran && $sisaKurang <= 0)
                                <span class="badge-lunas">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 12px; height: 12px;"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    Lunas
                                </span>
                            @elseif($t->pembayaran && $sisaKurang > 0)
                                <span class="badge-kurang" title="Terdapat penambahan biaya pengeluaran barang setelah pembayaran awal">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 12px; height: 12px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                    Kurang Bayar
                                </span>
                                <small style="color: #b45309; font-size: 10px; display: block; font-weight: 600; margin-top: 2px;">
                                    Sisa: Rp {{ number_format($sisaKurang, 0, ',', '.') }}
                                </small>
                            @else
                                <span class="badge-belum">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 12px; height: 12px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                    Belum Lunas
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($t->pembayaran)
                                <span style="font-size: 12px; color: #475569;">
                                    {{ \Carbon\Carbon::parse($t->pembayaran->tanggal_pembayaran)->format('d/m/Y') }}
                                </span>
                            @else
                                <span style="color: #94a3b8;">-</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @if($t->pembayaran && $sisaKurang <= 0)
                                <span style="font-size: 12px; color: #059669; font-weight: 600;">
                                    Rp {{ number_format($t->pembayaran->jumlah_pembayaran, 0, ',', '.') }}
                                </span>
                            @elseif($t->pembayaran && $sisaKurang > 0)
                                @if(Auth::user()->role === 'admin')
                                    <button type="button" class="btn-lunasi"
                                            onclick="bukaModalBayar(
                                                '{{ $t->transaksi_masuk_id }}',
                                                '{{ addslashes($t->customer->nama_customer ?? '-') }}',
                                                '{{ $t->grand_total_tagihan }}',
                                                '{{ $t->total_biaya_masuk }}',
                                                '{{ $t->total_biaya_keluar }}',
                                                '{{ $t->total_sisa_tagihan_perpanjangan }}',
                                                '{{ $terbayar }}',
                                                '{{ $t->pembayaran->pembayaran_id }}'
                                            )">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 12px; height: 12px;"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        Lunasi Sisa
                                    </button>
                                @else
                                    <span style="font-size: 11px; color: #b45309; font-weight: 600;">
                                        Kurang Rp {{ number_format($sisaKurang, 0, ',', '.') }}
                                    </span>
                                @endif
                            @else
                                @if(Auth::user()->role === 'admin')
                                    <button type="button" class="btn-bayar"
                                            onclick="bukaModalBayar(
                                                '{{ $t->transaksi_masuk_id }}',
                                                '{{ addslashes($t->customer->nama_customer ?? '-') }}',
                                                '{{ $t->grand_total_tagihan }}',
                                                '{{ $t->total_biaya_masuk }}',
                                                '{{ $t->total_biaya_keluar }}',
                                                '{{ $t->total_sisa_tagihan_perpanjangan }}',
                                                0,
                                                null
                                            )">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 13px; height: 13px;"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                                        Catat Bayar
                                    </button>
                                @else
                                    <span style="color: #94a3b8; font-size: 12px;">Menunggu Pembayaran</span>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 40px; color: var(--text-muted);">
                            Tidak ada transaksi yang cocok dengan filter.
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

<!-- Modal Catat Pembayaran / Pelunasan Sisa -->
<div id="modalBayar" class="modal-overlay">
    <div class="modal-box">
        <form id="formModalBayar" method="POST" action="{{ route('pembayaran.store') }}">
            @csrf
            <input type="hidden" name="_method" id="modalMethod" value="POST">
            <input type="hidden" name="transaksi_masuk_id" id="modalMasukId">

            <div class="modal-header">
                <div class="modal-title" id="modalTitle">Catat Pembayaran Lunas</div>
                <button type="button" onclick="tutupModalBayar()" style="background: none; border: none; font-size: 20px; cursor: pointer; color: #94a3b8;">&times;</button>
            </div>

            <div class="modal-body">
                <div class="info-summary-box">
                    <div class="info-summary-row">
                        <span style="color: #64748b;">No. Transaksi</span>
                        <strong id="modalInfoNoTransaksi">-</strong>
                    </div>
                    <div class="info-summary-row">
                        <span style="color: #64748b;">Customer</span>
                        <strong id="modalInfoCustomer">-</strong>
                    </div>
                    <div class="info-summary-row" style="margin-top: 8px; padding-top: 8px; border-top: 1px dashed var(--border);">
                        <span style="color: #64748b;">Biaya Masuk (Bongkar & Simpan)</span>
                        <span id="modalInfoMasuk">-</span>
                    </div>
                    <div class="info-summary-row" id="rowModalKeluar" style="display: none;">
                        <span style="color: #64748b;">Total Biaya Muat (Barang Keluar)</span>
                        <span id="modalInfoKeluar" style="color: #ea580c; font-weight: 600;">-</span>
                    </div>
                    <div class="info-summary-row" id="rowModalPerpanjangan" style="display: none;">
                        <span style="color: #64748b;">Perpanjangan Periode (Lewat Cut-Off 25)</span>
                        <span id="modalInfoPerpanjangan" style="color: #b91c1c; font-weight: 700;">-</span>
                    </div>
                    <div class="info-summary-row" style="margin-top: 8px; padding-top: 8px; border-top: 2px solid var(--border); font-size: 14px;">
                        <strong style="color: var(--text-dark);">Total Tagihan Akhir</strong>
                        <strong style="color: var(--primary); font-size: 16px;" id="modalInfoTagihan">-</strong>
                    </div>
                    <div class="info-summary-row" id="rowModalTerbayar" style="display: none; color: #047857; margin-top: 4px;">
                        <span>Sudah Dibayar Sebelumnya</span>
                        <strong id="modalInfoTerbayar">-</strong>
                    </div>
                    <div class="info-summary-row" id="rowModalSisa" style="display: none; color: #b45309; margin-top: 4px; font-weight: 700;">
                        <span>Sisa Kekurangan Biaya</span>
                        <strong id="modalInfoSisa">-</strong>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Tanggal Pembayaran <span style="color: #ef4444;">*</span></label>
                    <input type="date" name="tanggal_pembayaran" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" id="modalLabelJumlah">Jumlah Pembayaran Diterima (Rp) <span style="color: #ef4444;">*</span></label>
                    <input type="number" name="jumlah_pembayaran" id="modalInputJumlah" class="form-control" min="0" required placeholder="Masukkan nominal pembayaran...">
                    <small style="color: #64748b; font-size: 11px;" id="modalHelpText">Nominal otomatis terakumulasi (Biaya Masuk + Biaya Muat + Tagihan Perpanjangan).</small>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" onclick="tutupModalBayar()" class="btn-secondary" style="padding: 8px 16px;">Batal</button>
                <button type="submit" class="btn-primary" style="padding: 8px 18px;" id="modalSubmitBtn">Simpan Pembayaran</button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModalBayar(masukId, customerNama, grandTotal, biayaMasuk, biayaKeluar, sisaTagihan, terbayar = 0, pembayaranId = null) {
        const form = document.getElementById('formModalBayar');
        const methodInput = document.getElementById('modalMethod');
        const modalTitle = document.getElementById('modalTitle');
        const submitBtn = document.getElementById('modalSubmitBtn');
        const helpText = document.getElementById('modalHelpText');
        const rowTerbayar = document.getElementById('rowModalTerbayar');
        const rowSisa = document.getElementById('rowModalSisa');

        if (pembayaranId) {
            // Mode pelunasan sisa tagihan susulan
            form.action = "{{ url('pembayaran') }}/" + pembayaranId;
            methodInput.value = "PUT";
            modalTitle.innerText = "Pelunasan Sisa Pembayaran";
            submitBtn.innerText = "Simpan Pelunasan";
            document.getElementById('modalLabelJumlah').innerHTML = 'Nominal Pelunasan Sisa yang Diterima (Rp) <span style="color: #ef4444;">*</span>';
            helpText.innerText = "Masukkan uang pelunasan kekurangan biaya yang dibayarkan oleh customer saat ini.";
            rowTerbayar.style.display = 'flex';
            rowSisa.style.display = 'flex';
            document.getElementById('modalInfoTerbayar').innerText = 'Rp ' + Number(terbayar).toLocaleString('id-ID');
            const sisaKurang = Math.max(0, Number(grandTotal) - Number(terbayar));
            document.getElementById('modalInfoSisa').innerText = 'Rp ' + Number(sisaKurang).toLocaleString('id-ID');
            document.getElementById('modalInputJumlah').value = sisaKurang;
        } else {
            // Mode catat bayar awal
            form.action = "{{ route('pembayaran.store') }}";
            methodInput.value = "POST";
            modalTitle.innerText = "Catat Pembayaran Lunas";
            submitBtn.innerText = "Simpan Pembayaran";
            document.getElementById('modalLabelJumlah').innerHTML = 'Jumlah Pembayaran Diterima (Rp) <span style="color: #ef4444;">*</span>';
            helpText.innerText = "Nominal otomatis terakumulasi (Biaya Masuk + Biaya Muat + Tagihan Perpanjangan).";
            rowTerbayar.style.display = 'none';
            rowSisa.style.display = 'none';
            document.getElementById('modalInputJumlah').value = grandTotal;
        }

        document.getElementById('modalMasukId').value = masukId;
        document.getElementById('modalInfoNoTransaksi').innerText = 'TM-' + String(masukId).padStart(3, '0');
        document.getElementById('modalInfoCustomer').innerText = customerNama;
        document.getElementById('modalInfoMasuk').innerText = 'Rp ' + Number(biayaMasuk || 0).toLocaleString('id-ID');

        // Row biaya keluar
        const rowKeluar = document.getElementById('rowModalKeluar');
        if (Number(biayaKeluar) > 0) {
            rowKeluar.style.display = 'flex';
            document.getElementById('modalInfoKeluar').innerText = '+ Rp ' + Number(biayaKeluar).toLocaleString('id-ID');
        } else {
            rowKeluar.style.display = 'none';
        }

        // Row perpanjangan
        const rowPerpanjangan = document.getElementById('rowModalPerpanjangan');
        if (Number(sisaTagihan) > 0) {
            rowPerpanjangan.style.display = 'flex';
            document.getElementById('modalInfoPerpanjangan').innerText = '+ Rp ' + Number(sisaTagihan).toLocaleString('id-ID');
        } else {
            rowPerpanjangan.style.display = 'none';
        }

        document.getElementById('modalInfoTagihan').innerText = 'Rp ' + Number(grandTotal).toLocaleString('id-ID');

        document.getElementById('modalBayar').classList.add('active');
    }

    function tutupModalBayar() {
        document.getElementById('modalBayar').classList.remove('active');
    }

    // Tutup modal jika klik di luar
    window.addEventListener('click', function(e) {
        const modal = document.getElementById('modalBayar');
        if (e.target === modal) {
            tutupModalBayar();
        }
    });
</script>
@endsection
