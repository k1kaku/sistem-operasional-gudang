@extends('layouts.app')

@section('title', 'Estimasi Biaya')

@section('content')
<style>
    .page-header {
        margin-bottom: 24px;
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

    .estimasi-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 24px;
        align-items: flex-start;
    }

    .card-calc {
        background-color: #ffffff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .card-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-subtitle {
        font-size: 13px;
        font-weight: 600;
        color: var(--primary);
        margin: 18px 0 12px 0;
        padding-bottom: 6px;
        border-bottom: 1px dashed var(--border);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .form-row-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 14px;
    }

    .form-group {
        margin-bottom: 14px;
    }

    .form-label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 6px;
    }

    .form-input, .form-select {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        color: var(--text-dark);
        outline: none;
        background-color: #ffffff;
    }

    .form-input:focus, .form-select:focus {
        border-color: var(--primary);
    }

    .checkbox-container {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 6px;
        cursor: pointer;
        font-size: 13px;
        color: #334155;
    }

    /* Sticky Result Card */
    .card-summary {
        background: linear-gradient(180deg, #ffffff 0%, #f9fbf9 100%);
        border: 1px solid #d5e5db;
        border-radius: 12px;
        padding: 24px;
        position: sticky;
        top: 88px;
        box-shadow: 0 4px 15px rgba(64, 99, 84, 0.05);
    }

    .summary-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--primary-text);
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e1eee5;
    }

    .cost-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        font-size: 13px;
    }

    .cost-item-label {
        color: #64748b;
    }

    .cost-item-val {
        font-weight: 600;
        color: #1e293b;
    }

    .cost-divider {
        height: 1px;
        background-color: #e2ece4;
        margin: 14px 0;
    }

    .cost-total-box {
        background-color: #eaf3ed;
        border: 1px solid #d0e4d7;
        border-radius: 8px;
        padding: 16px;
        margin-top: 16px;
        text-align: center;
    }

    .cost-total-label {
        font-size: 12px;
        color: #3e6353;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .cost-total-num {
        font-size: 26px;
        font-weight: 800;
        color: #234234;
        margin-top: 4px;
    }

    .cutoff-alert {
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 12px;
        margin-top: 14px;
        line-height: 1.4;
    }

    .cutoff-warning {
        background-color: #fffbeb;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .cutoff-ok {
        background-color: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    /* Reference Table */
    .table-tarif-ref {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        margin-top: 12px;
    }

    .table-tarif-ref th {
        background-color: #f8fafc;
        color: #64748b;
        padding: 8px 10px;
        border-bottom: 1px solid var(--border);
        text-align: left;
    }

    .table-tarif-ref td {
        padding: 8px 10px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
    }

    @media (max-width: 900px) {
        .estimasi-grid {
            grid-template-columns: 1fr;
        }
        .form-row-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <h1 class="page-title">Estimasi Biaya Jasa Penyimpanan</h1>
    <p class="page-subtitle">Simulasi kalkulator perhitungan biaya sewa gudang, operasional bongkar/muat, dan tagihan perpanjangan.</p>
</div>

<div class="estimasi-grid">
    <!-- Left: Interactive Form -->
    <div>
        <div class="card-calc">
            <div class="card-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; color: var(--primary);"><rect x="4" y="2" width="16" height="20" rx="2"></rect><line x1="8" y1="6" x2="16" y2="6"></line><line x1="16" y1="14" x2="16" y2="14.01"></line><line x1="12" y1="14" x2="12" y2="14.01"></line><line x1="8" y1="14" x2="8" y2="14.01"></line><line x1="16" y1="18" x2="16" y2="18.01"></line><line x1="12" y1="18" x2="12" y2="18.01"></line><line x1="8" y1="18" x2="8" y2="18.01"></line></svg>
                <span>Parameter Simulasi Penyimpanan</span>
            </div>

            <!-- 1. Data Kendaraan & Barang Masuk -->
            <div class="section-subtitle">
                <span>1. Data Barang Masuk (Bongkar)</span>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label class="form-label">Jenis Kendaraan / Muatan *</label>
                    <select id="sim_kendaraan" class="form-select" onchange="hitungEstimasi()">
                        @foreach($tarifPenyimpanan as $tp)
                            <option value="{{ $tp->jenis_kendaraan }}" {{ $tp->jenis_kendaraan == 'Container 40 ft' ? 'selected' : '' }}>
                                {{ $tp->jenis_kendaraan }} (Tarif: Rp {{ number_format($tp->nilai_tarif, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Barang Masuk *</label>
                    <input type="date" id="sim_tgl_masuk" class="form-input" value="{{ date('Y-m-d') }}" onchange="hitungEstimasi()">
                </div>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label class="form-label">Estimasi Total Colly Masuk *</label>
                    <input type="number" id="sim_colly_masuk" class="form-input" value="393" min="1" oninput="hitungEstimasi()">
                </div>
                <div class="form-group">
                    <label class="form-label">Lembur Saat Bongkar</label>
                    <select id="sim_lembur_masuk" class="form-select" onchange="hitungEstimasi()">
                        <option value="none">Tidak Ada Lembur</option>
                        @foreach($tarifLembur as $tl)
                            <option value="{{ $tl->jenis_lembur }}">
                                {{ $tl->jenis_lembur }} (+Rp {{ number_format($tl->nilai_tarif, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="checkbox-container">
                    <input type="checkbox" id="sim_forklift_masuk" onchange="hitungEstimasi()">
                    <span>Gunakan Forklift saat Bongkar (+Rp {{ number_format($tarifForklift->nilai_tarif ?? 1500000, 0, ',', '.') }})</span>
                </label>
            </div>

            <!-- 2. Data Pengeluaran / Muat -->
            <div class="section-subtitle">
                <span>2. Rencana Pengeluaran Barang (Muat)</span>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label class="form-label">Perkiraan Tanggal Keluar *</label>
                    <input type="date" id="sim_tgl_keluar" class="form-input" value="{{ date('Y-m-d', strtotime('+15 days')) }}" onchange="hitungEstimasi()">
                </div>
                <div class="form-group">
                    <label class="form-label">Perkiraan Colly yang Dikeluarkan</label>
                    <input type="number" id="sim_colly_keluar" class="form-input" value="200" min="0" oninput="hitungEstimasi()">
                </div>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label class="form-label">Lembur Saat Muat</label>
                    <select id="sim_lembur_keluar" class="form-select" onchange="hitungEstimasi()">
                        <option value="none">Tidak Ada Lembur</option>
                        @foreach($tarifLembur as $tl)
                            <option value="{{ $tl->jenis_lembur }}">
                                {{ $tl->jenis_lembur }} (+Rp {{ number_format($tl->nilai_tarif, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="display: flex; align-items: flex-end;">
                    <label class="checkbox-container" style="margin-bottom: 12px;">
                        <input type="checkbox" id="sim_forklift_keluar" onchange="hitungEstimasi()">
                        <span>Forklift saat Muat (+Rp {{ number_format($tarifForklift->nilai_tarif ?? 1500000, 0, ',', '.') }})</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Reference Master Tarif Card -->
        <div class="card-calc">
            <div class="card-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; color: #64748b;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                <span>Daftar Referensi Tarif Aktif</span>
            </div>

            <table class="table-tarif-ref">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Keterangan / Kendaraan</th>
                        <th style="text-align: right;">Tarif</th>
                        <th>Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tarifPenyimpanan as $tp)
                        <tr>
                            <td><strong>Penyimpanan</strong></td>
                            <td>{{ $tp->jenis_kendaraan }}</td>
                            <td style="text-align: right; font-weight: 600;">Rp {{ number_format($tp->nilai_tarif, 0, ',', '.') }}</td>
                            <td>{{ $tp->satuan }}</td>
                        </tr>
                    @endforeach
                    @foreach($tarifKuli as $tk)
                        <tr>
                            <td><strong>Kuli Bongkar/Muat</strong></td>
                            <td>{{ $tk->jenis_kendaraan }}</td>
                            <td style="text-align: right; font-weight: 600;">Rp {{ number_format($tk->nilai_tarif, 0, ',', '.') }}</td>
                            <td>{{ $tk->satuan }}</td>
                        </tr>
                    @endforeach
                    @if($tarifForklift)
                        <tr>
                            <td><strong>Forklift</strong></td>
                            <td>Sewa Alat Operasional</td>
                            <td style="text-align: right; font-weight: 600;">Rp {{ number_format($tarifForklift->nilai_tarif, 0, ',', '.') }}</td>
                            <td>{{ $tarifForklift->satuan }}</td>
                        </tr>
                    @endif
                    @foreach($tarifLembur as $tl)
                        <tr>
                            <td><strong>Lembur</strong></td>
                            <td>{{ $tl->jenis_lembur }}</td>
                            <td style="text-align: right; font-weight: 600;">Rp {{ number_format($tl->nilai_tarif, 0, ',', '.') }}</td>
                            <td>{{ $tl->satuan }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right: Calculation Result -->
    <div>
        <div class="card-summary">
            <h3 class="summary-title">Rincian Estimasi Biaya</h3>

            <div class="cost-item">
                <span class="cost-item-label">Biaya Penyimpanan (Bulan 1)</span>
                <span class="cost-item-val" id="res_penyimpanan">Rp 0</span>
            </div>
            <div class="cost-item">
                <span class="cost-item-label">Biaya Kuli Bongkar</span>
                <span class="cost-item-val" id="res_kuli_masuk">Rp 0</span>
            </div>
            <div class="cost-item">
                <span class="cost-item-label">Biaya Forklift Bongkar</span>
                <span class="cost-item-val" id="res_forklift_masuk">Rp 0</span>
            </div>
            <div class="cost-item">
                <span class="cost-item-label">Biaya Lembur Bongkar</span>
                <span class="cost-item-val" id="res_lembur_masuk">Rp 0</span>
            </div>

            <div class="cost-item" style="font-weight: 700; color: #047857;">
                <span>Subtotal Biaya Masuk</span>
                <span id="res_subtotal_masuk">Rp 0</span>
            </div>

            <div class="cost-divider"></div>

            <div class="cost-item">
                <span class="cost-item-label">Biaya Kuli Muat</span>
                <span class="cost-item-val" id="res_kuli_keluar">Rp 0</span>
            </div>
            <div class="cost-item">
                <span class="cost-item-label">Biaya Forklift Muat</span>
                <span class="cost-item-val" id="res_forklift_keluar">Rp 0</span>
            </div>
            <div class="cost-item">
                <span class="cost-item-label">Biaya Lembur Muat</span>
                <span class="cost-item-val" id="res_lembur_keluar">Rp 0</span>
            </div>

            <div class="cost-item" style="font-weight: 700; color: #c2410c;">
                <span>Subtotal Biaya Keluar</span>
                <span id="res_subtotal_keluar">Rp 0</span>
            </div>

            <div class="cost-divider"></div>

            <div class="cost-item">
                <span class="cost-item-label">Sisa Barang di Gudang</span>
                <span class="cost-item-val" id="res_sisa_colly">0 Colly</span>
            </div>
            <div class="cost-item">
                <span class="cost-item-label">Estimasi Tarif per Colly</span>
                <span class="cost-item-val" id="res_tarif_per_colly">Rp 0</span>
            </div>
            <div class="cost-item" style="font-weight: 700; color: #b45309;">
                <span>Sisa Tagihan Perpanjangan</span>
                <span id="res_sisa_tagihan">Rp 0</span>
            </div>

            <!-- Cutoff notice -->
            <div id="res_cutoff_box" class="cutoff-alert cutoff-ok">
                Memeriksa periode cut-off tanggal 25...
            </div>

            <!-- Grand Total -->
            <div class="cost-total-box">
                <div class="cost-total-label">Grand Total Estimasi Biaya</div>
                <div class="cost-total-num" id="res_grand_total">Rp 0</div>
            </div>
        </div>
    </div>
</div>

<script>
    // Data Master Tarif dari Backend
    const TARIF_DATA = @json($tarifMap);

    function formatRupiah(num) {
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function hitungEstimasi() {
        const kendaraan = document.getElementById('sim_kendaraan').value;
        const tglMasukStr = document.getElementById('sim_tgl_masuk').value;
        const collyMasuk = Math.max(1, parseInt(document.getElementById('sim_colly_masuk').value) || 1);
        const lemburMasukKey = document.getElementById('sim_lembur_masuk').value;
        const useForkliftMasuk = document.getElementById('sim_forklift_masuk').checked;

        const tglKeluarStr = document.getElementById('sim_tgl_keluar').value;
        const collyKeluar = Math.max(0, parseInt(document.getElementById('sim_colly_keluar').value) || 0);
        const lemburKeluarKey = document.getElementById('sim_lembur_keluar').value;
        const useForkliftKeluar = document.getElementById('sim_forklift_keluar').checked;

        // 1. Biaya Masuk (konversi eksplisit ke Number agar tidak terjadi konkatenasi string)
        const biayaPenyimpanan = Number(TARIF_DATA.penyimpanan[kendaraan]) || 0;
        const biayaKuliBongkar = Number(TARIF_DATA.kuli[kendaraan]) || 0;
        const biayaForkliftMasuk = useForkliftMasuk ? (Number(TARIF_DATA.forklift) || 1500000) : 0;
        const biayaLemburMasuk = (lemburMasukKey !== 'none' && TARIF_DATA.lembur[lemburMasukKey]) ? (Number(TARIF_DATA.lembur[lemburMasukKey]) || 0) : 0;
        const subtotalMasuk = biayaPenyimpanan + biayaKuliBongkar + biayaForkliftMasuk + biayaLemburMasuk;

        // 2. Biaya Keluar
        const biayaKuliMuat = collyKeluar > 0 ? (Number(TARIF_DATA.kuli[kendaraan]) || 0) : 0;
        const biayaForkliftKeluar = useForkliftKeluar ? (Number(TARIF_DATA.forklift) || 1500000) : 0;
        const biayaLemburKeluar = (lemburKeluarKey !== 'none' && TARIF_DATA.lembur[lemburKeluarKey]) ? (Number(TARIF_DATA.lembur[lemburKeluarKey]) || 0) : 0;
        const subtotalKeluar = biayaKuliMuat + biayaForkliftKeluar + biayaLemburKeluar;

        // 3. Sisa Barang & Cut-Off Tanggal 25
        const sisaColly = Math.max(0, collyMasuk - collyKeluar);
        const tarifPerColly = Math.ceil((biayaPenyimpanan / collyMasuk) / 100) * 100;

        let sisaTagihanPerpanjangan = 0;
        let isLewatCutoff = false;
        let cutoffDateStr = '';

        if (tglMasukStr && tglKeluarStr) {
            const dMasuk = new Date(tglMasukStr);
            const dKeluar = new Date(tglKeluarStr);

            // Hitung cut-off tanggal 25 (Bulan ketemu bulan)
            let cutoffYear = dMasuk.getFullYear();
            let cutoffMonth = dMasuk.getMonth(); // 0-indexed

            if (dMasuk.getDate() <= 25) {
                // Cut-off adalah tgl 25 bulan yang sama
            } else {
                // Cut-off adalah tgl 25 bulan berikutnya
                cutoffMonth += 1;
                if (cutoffMonth > 11) {
                    cutoffMonth = 0;
                    cutoffYear += 1;
                }
            }

            const cutoffDate = new Date(cutoffYear, cutoffMonth, 25);
            cutoffDateStr = '25/' + String(cutoffMonth + 1).padStart(2, '0') + '/' + cutoffYear;

            if (dKeluar > cutoffDate && sisaColly > 0) {
                isLewatCutoff = true;
                sisaTagihanPerpanjangan = sisaColly * tarifPerColly;
            }
        }

        const grandTotal = subtotalMasuk + subtotalKeluar + sisaTagihanPerpanjangan;

        // Render hasil ke UI
        document.getElementById('res_penyimpanan').innerText = formatRupiah(biayaPenyimpanan);
        document.getElementById('res_kuli_masuk').innerText = formatRupiah(biayaKuliBongkar);
        document.getElementById('res_forklift_masuk').innerText = formatRupiah(biayaForkliftMasuk);
        document.getElementById('res_lembur_masuk').innerText = formatRupiah(biayaLemburMasuk);
        document.getElementById('res_subtotal_masuk').innerText = formatRupiah(subtotalMasuk);

        document.getElementById('res_kuli_keluar').innerText = formatRupiah(biayaKuliMuat);
        document.getElementById('res_forklift_keluar').innerText = formatRupiah(biayaForkliftKeluar);
        document.getElementById('res_lembur_keluar').innerText = formatRupiah(biayaLemburKeluar);
        document.getElementById('res_subtotal_keluar').innerText = formatRupiah(subtotalKeluar);

        document.getElementById('res_sisa_colly').innerText = Number(sisaColly).toLocaleString('id-ID') + ' Colly';
        document.getElementById('res_tarif_per_colly').innerText = formatRupiah(tarifPerColly);
        document.getElementById('res_sisa_tagihan').innerText = formatRupiah(sisaTagihanPerpanjangan);

        const cutoffBox = document.getElementById('res_cutoff_box');
        if (isLewatCutoff) {
            cutoffBox.className = 'cutoff-alert cutoff-warning';
            cutoffBox.innerHTML = '<strong>⚠️ Melewati Batas Cut-Off (' + cutoffDateStr + ')</strong><br>Pengeluaran barang dilakukan setelah cut-off dan masih terdapat sisa <strong>' + sisaColly + ' colly</strong>. Dikenakan perpanjangan sisa tagihan sebesar ' + formatRupiah(sisaTagihanPerpanjangan) + '.';
        } else {
            cutoffBox.className = 'cutoff-alert cutoff-ok';
            cutoffBox.innerHTML = '<strong>✓ Dalam Periode Cut-Off (' + cutoffDateStr + ')</strong><br>Pengeluaran sebelum tanggal 25. Tidak dikenakan tambahan sisa tagihan perpanjangan.';
        }

        document.getElementById('res_grand_total').innerText = formatRupiah(grandTotal);
    }

    // Jalankan kalkulasi pertama kali saat halaman dibuka
    document.addEventListener('DOMContentLoaded', hitungEstimasi);
</script>
@endsection
