<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Tagihan Operasional & Keuangan</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm 12mm 12mm 12mm;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #1a1a1a;
            background-color: #f8fafc;
            padding: 18px;
            font-size: 10px;
            line-height: 1.35;
        }

        .paper {
            background: #ffffff;
            max-width: 297mm;
            margin: 0 auto;
            padding: 22px 28px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border-radius: 4px;
        }

        /* Top Bar Floating Actions */
        .no-print {
            max-width: 297mm;
            margin: 0 auto 16px auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #1e293b;
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .no-print-btns {
            display: flex;
            gap: 10px;
        }

        .btn-print {
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .btn-print:hover {
            background-color: #1d4ed8;
        }

        .btn-back {
            background-color: #475569;
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-back:hover {
            background-color: #334155;
        }

        /* Judul Laporan */
        .doc-header {
            text-align: center;
            margin-bottom: 18px;
            padding-bottom: 10px;
            border-bottom: 2px solid #0f172a;
        }

        .doc-title {
            font-size: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f172a;
        }

        /* Metadata Grid */
        .meta-table {
            width: 100%;
            margin-bottom: 14px;
            font-size: 10px;
        }

        .meta-table td {
            padding: 2.5px 0;
            vertical-align: top;
        }

        .meta-label {
            width: 140px;
            color: #475569;
            font-weight: 600;
        }

        .meta-sep {
            width: 15px;
            text-align: center;
        }

        .meta-val {
            color: #0f172a;
            font-weight: 600;
        }

        /* Section Heading */
        .section-heading {
            font-size: 11px;
            font-weight: 700;
            color: #0f172a;
            margin-top: 14px;
            margin-bottom: 8px;
            padding-bottom: 3px;
            border-bottom: 1.5px solid #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Data Tables */
        .report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
            margin-bottom: 14px;
        }

        .report-table th, 
        .report-table td {
            border: 1px solid #94a3b8;
            padding: 4.5px 5px;
            vertical-align: middle;
        }

        .report-table th {
            background-color: #f1f5f9;
            color: #0f172a;
            font-weight: 700;
            text-align: center;
            text-transform: uppercase;
            font-size: 8.5px;
        }

        .report-table td.center {
            text-align: center;
        }

        .report-table td.right {
            text-align: right;
        }

        .report-table tfoot td {
            background-color: #f8fafc;
            font-weight: 700;
            border-top: 2px solid #0f172a;
        }

        /* Status Badges */
        .badge-lunas {
            display: inline-block;
            padding: 1.5px 5px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: 700;
            background-color: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .badge-belum {
            display: inline-block;
            padding: 1.5px 5px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: 700;
            background-color: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .badge-kurang {
            display: inline-block;
            padding: 1.5px 5px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: 700;
            background-color: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        /* Summary Box */
        .summary-card {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 10px 14px;
            margin-top: 12px;
            margin-bottom: 20px;
        }

        .summary-title {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            color: #0f172a;
            margin-bottom: 6px;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 3px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            font-size: 9.5px;
        }

        .summary-item strong {
            display: block;
            font-size: 13px;
            color: #0f172a;
            margin-top: 2px;
        }

        /* Signature Block */
        .signature-section {
            width: 100%;
            margin-top: 24px;
            page-break-inside: avoid;
            display: flex;
            justify-content: flex-end;
        }

        .sig-box {
            width: 220px;
            text-align: center;
            font-size: 10px;
        }

        .sig-space {
            height: 55px;
        }

        .sig-name {
            font-weight: 700;
            text-decoration: underline;
            color: #0f172a;
        }

        /* Print Media Styles */
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .paper {
                box-shadow: none;
                padding: 0;
                max-width: 100%;
                width: 100%;
            }

            .no-print {
                display: none !important;
            }

            .report-table th {
                background-color: #f1f5f9 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

    <!-- Floating Top Bar for Print / Return -->
    <div class="no-print">
        <div>
            <strong>Mode Cetak Laporan Keuangan Formal (PDF Landscape)</strong> &nbsp;&bull;&nbsp; 
            <span style="font-size: 12px; color: #cbd5e1;">Pilih orientasi "Landscape" dan opsi "Save as PDF" / "Simpan sebagai PDF" pada dialog printer peramban.</span>
        </div>
        <div class="no-print-btns">
            <button onclick="window.print()" class="btn-print">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                <span>Cetak / Simpan PDF</span>
            </button>
            <a href="{{ route('laporan.keuangan', request()->query()) }}" class="btn-back">
                &larr; Kembali
            </a>
        </div>
    </div>

    <!-- Main Printable Paper Container -->
    <div class="paper">
        <!-- Judul Laporan -->
        <div class="doc-header">
            <div class="doc-title">Laporan Pendapatan & Tagihan Operasional Gudang</div>
        </div>

        <!-- Metadata Parameter Laporan -->
        <table class="meta-table">
            <tr>
                <td class="meta-label">Periode Tagihan</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($tanggalSelesai)->translatedFormat('d F Y') }}</td>
                <td class="meta-label" style="padding-left: 20px;">Unit Gudang</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ $gudangAktif ? $gudangAktif->no_gudang : 'Semua Gudang (Gudang 8, 9, 10)' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Filter Status Pembayaran</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ $statusBayar == 'lunas' ? 'Hanya Transaksi Lunas' : ($statusBayar == 'belum_lunas' ? 'Hanya Belum Lunas / Kurang Bayar' : 'Seluruh Status Pembayaran') }}</td>
                <td class="meta-label" style="padding-left: 20px;">Tanggal Cetak</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} WIB</td>
            </tr>
        </table>

        {{-- TABEL RINCIAN KEUANGAN OPERASIONAL --}}
        <div class="section-heading">
            <span>Rincian Komponen Tagihan & Status Pembayaran per Transaksi</span>
            <span style="font-size: 9px; font-weight: 600;">Total Transaksi: {{ $transaksiList->count() }} Data</span>
        </div>

        <table class="report-table">
            <thead>
                <tr>
                    <th style="width: 20px;">No</th>
                    <th style="width: 50px;">No. TM</th>
                    <th style="width: 55px;">Tanggal</th>
                    <th style="width: 120px;">Customer / Kendaraan</th>
                    <th style="width: 45px;">Gudang</th>
                    <th style="width: 65px; text-align: right;">Sewa (Rp)</th>
                    <th style="width: 60px; text-align: right;">Bongkar (Rp)</th>
                    <th style="width: 60px; text-align: right;">Muat (Rp)</th>
                    <th style="width: 60px; text-align: right;">Forklift (Rp)</th>
                    <th style="width: 60px; text-align: right;">Lembur (Rp)</th>
                    <th style="width: 65px; text-align: right;">Perpanjang</th>
                    <th style="width: 75px; text-align: right;">Grand Total</th>
                    <th style="width: 75px; text-align: right;">Terbayar</th>
                    <th style="width: 70px; text-align: right;">Sisa Piutang</th>
                    <th style="width: 55px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiList as $idx => $tm)
                    @php
                        $muat = $tm->transaksiKeluar->sum('biaya_muat');
                        $forklift = $tm->biaya_forklift + $tm->transaksiKeluar->sum('biaya_forklift');
                        $lembur = $tm->biaya_lembur + $tm->transaksiKeluar->sum('biaya_lembur');
                        $perpanjangan = $tm->total_sisa_tagihan_perpanjangan;
                        $grand = $tm->grand_total_tagihan;
                        $bayar = $tm->pembayaran ? (float)$tm->pembayaran->jumlah_pembayaran : 0;
                        $piutang = max(0, $grand - $bayar);

                        $statusBadge = 'Belum Lunas';
                        $badgeClass = 'badge-belum';
                        if ($bayar >= $grand) {
                            $statusBadge = 'Lunas';
                            $badgeClass = 'badge-lunas';
                        } elseif ($bayar > 0) {
                            $statusBadge = 'Kurang Bayar';
                            $badgeClass = 'badge-kurang';
                        }
                    @endphp
                    <tr>
                        <td class="center">{{ $idx + 1 }}</td>
                        <td class="center" style="font-family: monospace; font-weight: 700;">TM-{{ str_pad($tm->transaksi_masuk_id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="center">{{ $tm->tanggal_masuk->format('d/m/Y') }}</td>
                        <td>
                            <strong>{{ $tm->customer->nama_customer ?? '-' }}</strong>
                            <div style="font-size: 8px; color: #475569;">{{ $tm->jenis_kendaraan }} {{ $tm->no_container ? "({$tm->no_container})" : '' }}</div>
                        </td>
                        <td class="center">{{ $tm->gudang->no_gudang ?? '-' }}</td>
                        <td class="right">{{ number_format($tm->biaya_penyimpanan, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format($tm->biaya_bongkar, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format($muat, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format($forklift, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format($lembur, 0, ',', '.') }}</td>
                        <td class="right" style="color: #c2410c;">{{ number_format($perpanjangan, 0, ',', '.') }}</td>
                        <td class="right" style="font-weight: 700;">{{ number_format($grand, 0, ',', '.') }}</td>
                        <td class="right" style="color: #047857; font-weight: 700;">{{ number_format($bayar, 0, ',', '.') }}</td>
                        <td class="right" style="color: {{ $piutang > 0 ? '#b91c1c' : '#047857' }}; font-weight: 700;">
                            {{ number_format($piutang, 0, ',', '.') }}
                        </td>
                        <td class="center">
                            <span class="{{ $badgeClass }}">{{ $statusBadge }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="15" class="center" style="padding: 16px; color: #64748b;">
                            Tidak ada data transaksi keuangan pada periode dan filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if($transaksiList->isNotEmpty())
                <tfoot>
                    <tr>
                        <td colspan="5" class="right" style="text-transform: uppercase;">Total Akumulasi:</td>
                        <td class="right">{{ number_format($totalPenyimpanan, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format($totalBongkar, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format($totalMuat, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format($totalForklift, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format($totalLembur, 0, ',', '.') }}</td>
                        <td class="right" style="color: #c2410c;">{{ number_format($totalPerpanjangan, 0, ',', '.') }}</td>
                        <td class="right" style="font-weight: 800;">Rp {{ number_format($grandTotalPendapatan, 0, ',', '.') }}</td>
                        <td class="right" style="color: #047857; font-weight: 800;">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</td>
                        <td class="right" style="color: #b91c1c; font-weight: 800;">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            @endif
        </table>

        <!-- Ringkasan Rekapitulasi Finansial Formal -->
        <div class="summary-card">
            <div class="summary-title">Ringkasan Finansial Tagihan Operasional</div>
            <div class="summary-grid">
                <div class="summary-item">
                    <span>Grand Total Tagihan Terbit:</span>
                    <strong>Rp {{ number_format($grandTotalPendapatan, 0, ',', '.') }}</strong>
                </div>
                <div class="summary-item">
                    <span>Kas Masuk / Pembayaran Lunas:</span>
                    <strong style="color: #047857;">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</strong>
                </div>
                <div class="summary-item">
                    <span>Total Sisa Piutang Berjalan:</span>
                    <strong style="color: #b91c1c;">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        <!-- Kolom Tanda Tangan Resmi Admin -->
        <div class="signature-section">
            <div class="sig-box">
                <div>Jakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
                <div style="margin-top: 4px; font-weight: 600;">Petugas Administrasi Gudang</div>
                <div class="sig-space"></div>
                <div class="sig-name">( {{ ucfirst(auth()->user()->username ?? 'Admin') }} )</div>
            </div>
        </div>
    </div>

</body>
</html>
