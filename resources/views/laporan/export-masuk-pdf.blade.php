<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Barang Masuk</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 15mm 15mm 15mm;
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
            padding: 20px;
            font-size: 11px;
            line-height: 1.4;
        }

        .paper {
            background: #ffffff;
            max-width: 210mm;
            margin: 0 auto;
            padding: 24px 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border-radius: 4px;
        }

        /* Top Bar Floating Actions */
        .no-print {
            max-width: 210mm;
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
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #0f172a;
        }

        .doc-title {
            font-size: 16px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f172a;
        }

        /* Metadata Grid */
        .meta-table {
            width: 100%;
            margin-bottom: 16px;
            font-size: 10.5px;
        }

        .meta-table td {
            padding: 3px 0;
            vertical-align: top;
        }

        .meta-label {
            width: 120px;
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

        /* Sub Section Header */
        .section-heading {
            font-size: 11.5px;
            font-weight: 700;
            color: #0f172a;
            margin-top: 16px;
            margin-bottom: 8px;
            padding-bottom: 4px;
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
            font-size: 10px;
            margin-bottom: 16px;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #94a3b8;
            padding: 5px 6px;
            vertical-align: middle;
        }

        .report-table th {
            background-color: #f1f5f9;
            color: #0f172a;
            font-weight: 700;
            text-align: center;
            text-transform: uppercase;
            font-size: 9.5px;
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

        /* Summary Box */
        .summary-card {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 10px 14px;
            margin-top: 14px;
            margin-bottom: 24px;
        }

        .summary-title {
            font-size: 10.5px;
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
            gap: 10px;
            font-size: 10px;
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
            margin-top: 30px;
            page-break-inside: avoid;
            display: flex;
            justify-content: flex-end;
        }

        .sig-box {
            width: 220px;
            text-align: center;
            font-size: 10.5px;
        }

        .sig-space {
            height: 65px;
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
            <strong>Mode Cetak Laporan Barang Masuk (PDF)</strong> &nbsp;&bull;&nbsp;
            <span style="font-size: 12px; color: #cbd5e1;">Pilih opsi "Save as PDF" / "Simpan sebagai PDF" pada dialog printer peramban.</span>
        </div>
        <div class="no-print-btns">
            <button onclick="window.print()" class="btn-print">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                <span>Cetak / Simpan PDF</span>
            </button>
            <a href="{{ route('laporan.masuk', request()->query()) }}" class="btn-back">
                &larr; Kembali
            </a>
        </div>
    </div>

    <!-- Main Printable Paper Container -->
    <div class="paper">
        <!-- Judul Laporan -->
        <div class="doc-header">
            <div class="doc-title">Laporan Operasional Barang Masuk</div>
        </div>

        <!-- Metadata Parameter Laporan -->
        <table class="meta-table">
            <tr>
                <td class="meta-label">Periode Laporan</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($tanggalSelesai)->translatedFormat('d F Y') }}</td>
                <td class="meta-label" style="padding-left: 20px;">Unit Gudang</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ $gudangAktif ? $gudangAktif->no_gudang : 'Semua Gudang (Gudang 8, 9, 10)' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Jenis Aktivitas</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">Barang Masuk (Aktivitas Bongkar)</td>
                <td class="meta-label" style="padding-left: 20px;">Tanggal Cetak</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} WIB</td>
            </tr>
        </table>

        <div class="section-heading">
            <span>Rekapitulasi Transaksi Barang Masuk (Aktivitas Bongkar)</span>
            <span style="font-size: 9.5px; font-weight: 600;">Total: {{ $dataMasuk->count() }} Transaksi</span>
        </div>

        <table class="report-table">
            <thead>
                <tr>
                    <th style="width: 25px;">No</th>
                    <th style="width: 65px;">No. TM</th>
                    <th style="width: 65px;">Tanggal</th>
                    <th style="width: 110px;">Kendaraan / No. Pol</th>
                    <th>Nama Customer</th>
                    <th style="width: 60px;">Gudang</th>
                    <th>Komoditas Barang Disimpan</th>
                    <th style="width: 85px;">Alat & Tenaga</th>
                    <th style="width: 65px; text-align: right;">Colly Masuk</th>
                </tr>
            </thead>
            <tbody>
                @php $sumMasukColly = 0; @endphp
                @forelse($dataMasuk as $idx => $tm)
                    @php
                        $colly = $tm->detailBarangMasuk->sum('jumlah_colly');
                        $sumMasukColly += $colly;
                    @endphp
                    <tr>
                        <td class="center">{{ $idx + 1 }}</td>
                        <td class="center" style="font-family: monospace; font-weight: 700;">TM-{{ str_pad($tm->transaksi_masuk_id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="center">{{ $tm->tanggal_masuk->format('d/m/Y') }}</td>
                        <td>
                            <strong>{{ $tm->jenis_kendaraan }}</strong>
                            @if($tm->no_container)<div style="font-size: 8.5px; color: #475569;">Cont: {{ $tm->no_container }}</div>@endif
                            @if($tm->plat_nomor)<div style="font-size: 8.5px; color: #475569;">No. Pol: {{ $tm->plat_nomor }}</div>@endif
                        </td>
                        <td><strong>{{ $tm->customer->nama_customer ?? '-' }}</strong></td>
                        <td class="center">{{ $tm->gudang->no_gudang ?? '-' }}</td>
                        <td>
                            @foreach($tm->detailBarangMasuk as $det)
                                <div>&bull; {{ $det->barang->nama_barang ?? '-' }}: <strong>{{ number_format($det->jumlah_colly) }}</strong> colly</div>
                            @endforeach
                        </td>
                        <td style="font-size: 9px;">
                            {{ $tm->jumlah_kuli }} Kuli
                            @if($tm->menggunakan_forklift)<br>&bull; Forklift @endif
                            @if($tm->jenis_lembur && $tm->jenis_lembur !== 'Normal')<br>&bull; Lembur @endif
                        </td>
                        <td class="right" style="font-weight: 700;">{{ number_format($colly) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="center" style="padding: 14px; color: #64748b;">
                            Tidak ada catatan transaksi barang masuk pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if($dataMasuk->isNotEmpty())
                <tfoot>
                    <tr>
                        <td colspan="8" class="right" style="text-transform: uppercase;">Total Barang Masuk (Bongkar):</td>
                        <td class="right">{{ number_format($sumMasukColly) }} Colly</td>
                    </tr>
                </tfoot>
            @endif
        </table>

        <!-- Ringkasan Rekapitulasi -->
        <div class="summary-card">
            <div class="summary-title">Ringkasan Aktivitas Barang Masuk</div>
            <div class="summary-grid">
                <div class="summary-item">
                    <span>Total Aktivitas Bongkar:</span>
                    <strong>{{ number_format($totalTransaksiMasuk) }} Transaksi</strong>
                </div>
                <div class="summary-item">
                    <span>Total Volume Colly Masuk:</span>
                    <strong style="color: #047857;">{{ number_format($totalCollyMasuk) }} Colly</strong>
                </div>
                <div class="summary-item">
                    <span>Customer Terlayani:</span>
                    <strong>{{ number_format($totalCustomerMasuk) }} Customer</strong>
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
