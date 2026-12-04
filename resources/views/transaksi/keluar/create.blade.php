@extends('layouts.app')

@section('title', 'Catat Barang Keluar (Muat)')

@section('content')
<style>
    .breadcrumb-nav {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 12px;
    }

    .breadcrumb-nav a {
        color: var(--text-muted);
        text-decoration: none;
    }

    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 4px;
    }

    .page-subtitle {
        font-size: 14px;
        color: var(--text-muted);
        margin-bottom: 24px;
    }

    .form-card {
        background-color: #ffffff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .form-card-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 18px;
    }

    .form-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 18px;
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    .form-group {
        margin-bottom: 6px;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .req { color: #dc2626; }

    .form-control, .form-select {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        color: var(--text-dark);
        background-color: #ffffff;
        outline: none;
        box-sizing: border-box;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary);
    }

    .table-detail {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .table-detail th {
        background-color: #f8fafc;
        color: #64748b;
        font-weight: 600;
        text-align: left;
        padding: 10px 14px;
        border-bottom: 1px solid var(--border);
        font-size: 12px;
    }

    .table-detail td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    /* Study Case Preview Card */
    .card-study-case {
        background-color: #fff9f6;
        border: 1px solid #fed7aa;
        border-radius: 12px;
        padding: 20px;
        margin-top: 16px;
    }

    .card-estimasi {
        background-color: #f4f8f5;
        border: 1px solid #dcece0;
        border-radius: 12px;
        padding: 24px;
    }

    .estimasi-row {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        color: #475569;
        margin-bottom: 10px;
    }

    .estimasi-total {
        display: flex;
        justify-content: space-between;
        font-size: 15px;
        font-weight: 700;
        color: var(--text-dark);
        border-top: 1px solid #cbd5e1;
        padding-top: 12px;
        margin-top: 6px;
    }

    .form-footer-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        margin-top: 28px;
    }

    .btn-batal {
        background-color: #ffffff;
        border: 1px solid var(--border);
        color: #475569;
        padding: 10px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-submit-primary {
        background-color: var(--primary);
        color: #ffffff;
        border: none;
        padding: 11px 26px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .checkbox-container {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        font-size: 13px;
        color: #334155;
        font-weight: 500;
        margin: 12px 0 16px 0;
    }

    .checkbox-container input {
        width: 17px;
        height: 17px;
        accent-color: var(--primary);
    }

    .info-sumber-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
    }

    @media (max-width: 900px) {
        .form-grid-3, .form-grid-2 {
            grid-template-columns: 1fr;
        }
        .info-sumber-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 520px) {
        .info-sumber-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Breadcrumbs -->
<div class="breadcrumb-nav">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span>&rsaquo;</span>
    <a href="{{ route('transaksi.keluar.index') }}">Transaksi</a>
    <span>&rsaquo;</span>
    <span style="color: var(--text-dark); font-weight: 600;">Barang Keluar</span>
</div>

<!-- Header -->
<h1 class="page-title">Transaksi Barang Keluar (Muat)</h1>
<p class="page-subtitle">Catat pengeluaran barang customer dari gudang serta perhitungan sisa stok & estimasi sisa tagihan.</p>

@if ($errors->any())
    <div style="background-color: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 13px;">
        <strong>Perhatian:</strong>
        <ul style="margin: 8px 0 0 18px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('transaksi.keluar.store') }}" method="POST" id="formTransaksiKeluar">
    @csrf

    <!-- Card 1: Sumber Transaksi Masuk -->
    <div class="form-card">
        <h2 class="form-card-title">1. Pilih Sumber Transaksi Barang Masuk</h2>

        <div class="form-grid-3">
            <div class="form-group" style="grid-column: span 2;">
                <label class="form-label">Referensi Transaksi Masuk (Sumber Stok) <span class="req">*</span></label>
                <select name="transaksi_masuk_id" id="select_masuk" class="form-select" onchange="loadDetailMasuk(this.value)" required>
                    <option value="">-- Pilih Transaksi Masuk yang Masih Memiliki Stok --</option>
                    @foreach($transaksiMasukList as $tm)
                        <option value="{{ $tm->transaksi_masuk_id }}" {{ (old('transaksi_masuk_id') == $tm->transaksi_masuk_id || ($selectedMasuk && $selectedMasuk->transaksi_masuk_id == $tm->transaksi_masuk_id)) ? 'selected' : '' }}>
                            TM-{{ $tm->transaksi_masuk_id }} &bull; {{ $tm->customer->nama_customer }} &bull; {{ $tm->gudang->no_gudang }} &bull; Tgl: {{ $tm->tanggal_masuk->format('d/m/Y') }} (Sisa: {{ $tm->detailBarangMasuk->sum('sisa_colly') }} Colly)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Tanggal Pengeluaran (Muat) <span class="req">*</span></label>
                <input type="date" name="tanggal_keluar" id="tanggal_keluar" class="form-control" value="{{ old('tanggal_keluar', date('Y-m-d')) }}" onchange="recalculateAll()" required>
            </div>
        </div>

        <!-- Info Box Sumber Transaksi -->
        <div id="infoSumberBox" style="display: none; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 18px; margin-top: 10px; font-size: 13px;">
            <div class="info-sumber-grid">
                <div>Customer: <strong id="infoCustomer">-</strong></div>
                <div>Gudang: <strong id="infoGudang">-</strong></div>
                <div>Tgl Masuk: <strong id="infoTglMasuk">-</strong></div>
                <div>Batas Cut-Off (Bulan 1): <strong id="infoCutOff" style="color: #b45309;">-</strong></div>
            </div>
        </div>
    </div>

    <!-- Card 2: Rincian Barang yang Dikeluarkan -->
    <div class="form-card">
        <h2 class="form-card-title">2. Detail Barang yang Dikeluarkan (Muat)</h2>
        <p style="font-size: 13px; color: #64748b; margin-top: -12px; margin-bottom: 16px;">
            Tentukan jumlah colly yang dikeluarkan untuk setiap jenis barang. Jumlah keluar tidak boleh melebihi sisa stok yang tersedia.
        </p>

        <div class="table-responsive">
            <table class="table-detail" id="tableBarangKeluar">
                <thead>
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Jenis Barang</th>
                        <th style="text-align: right; width: 140px;">Total Masuk Awal</th>
                        <th style="text-align: right; width: 150px;">Sisa Stok Tersedia</th>
                        <th style="width: 170px;">Jumlah Keluar (Colly) <span class="req">*</span></th>
                        <th style="text-align: right; width: 130px;">Estimasi Sisa</th>
                        <th style="text-align: right; width: 140px;">Tarif / Colly</th>
                        <th style="text-align: right; width: 160px;">Estimasi Sisa Tagihan</th>
                    </tr>
                </thead>
                <tbody id="tbodyBarangKeluar">
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 28px; color: #94a3b8;">
                            Silakan pilih referensi Transaksi Masuk terlebih dahulu di atas.
                        </td>
                    </tr>
                </tbody>
                <tfoot id="tfootBarangKeluar" style="display: none; background-color: #f8fafc; font-weight: 700;">
                    <tr>
                        <td colspan="4" style="text-align: right;">Total Sisa & Tagihan Perpanjangan:</td>
                        <td id="footTotalKeluar" style="color: #b45309;">0 Colly</td>
                        <td id="footTotalSisa" style="text-align: right; color: #047857;">0 Colly</td>
                        <td></td>
                        <td id="footTotalSisaTagihan" style="text-align: right; color: #1e3a8a; font-size: 15px;">Rp 0</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div id="alertCutOffWarning" style="display: none; margin-top: 14px; font-size: 12px; background: #fffbeb; border: 1px solid #fde68a; color: #92400e; padding: 10px 14px; border-radius: 6px;">
            ⚠️ <strong>Catatan Periode Penyimpanan:</strong> Tanggal pengeluaran barang telah melewati batas cut-off tanggal 25. Sisa barang yang masih tersimpan akan dikenakan sisa tagihan perpanjangan penyimpanan untuk periode berikutnya.
        </div>
    </div>

    <!-- Card 3 & 4: Armada Pengangkutan & Estimasi Biaya Muat -->
    <div class="form-grid-2">
        <!-- Armada & Kuli Muat -->
        <div class="form-card" style="margin-bottom: 0;">
            <h2 class="form-card-title">3. Armada Muat & Penggunaan Tenaga</h2>

            <div class="form-group">
                <label class="form-label">Jenis Kendaraan Pengangkut <span class="req">*</span></label>
                <select name="jenis_kendaraan" id="select_kendaraan_muat" class="form-select" onchange="hitungBiayaMuat()" required>
                    <option value="">Pilih Kendaraan Muat</option>
                    @foreach($tarifKuli as $tk)
                        <option value="{{ $tk->jenis_kendaraan }}" {{ old('jenis_kendaraan') == $tk->jenis_kendaraan ? 'selected' : '' }}>
                            {{ $tk->jenis_kendaraan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label class="form-label">Plat Nomor Kendaraan <span class="req">*</span></label>
                    <input type="text" name="plat_nomor" class="form-control" placeholder="Contoh: B 9456 TYZ" value="{{ old('plat_nomor') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor Kontainer</label>
                    <input type="text" name="no_container" class="form-control" placeholder="Opsional" value="{{ old('no_container') }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Jumlah Kuli Muat <span class="req">*</span></label>
                <input type="number" name="jumlah_kuli" class="form-control" placeholder="0" min="0" value="{{ old('jumlah_kuli', 0) }}" required>
            </div>

            <label class="checkbox-container">
                <input type="checkbox" name="menggunakan_forklift" id="chk_forklift" value="1" onchange="hitungBiayaMuat()" {{ old('menggunakan_forklift') ? 'checked' : '' }}>
                <span>Menggunakan Forklift Saat Muat</span>
            </label>

            <div class="form-group">
                <label class="form-label">Kondisi Lembur</label>
                <select name="jenis_lembur" id="select_lembur" class="form-select" onchange="hitungBiayaMuat()">
                    <option value="Normal">Normal (Tanpa Lembur)</option>
                    @foreach($tarifLembur as $tl)
                        <option value="{{ $tl->jenis_lembur }}" {{ old('jenis_lembur') == $tl->jenis_lembur ? 'selected' : '' }}>
                            {{ $tl->jenis_lembur }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Rincian Biaya Operasional Muat & Sisa Tagihan -->
        <div class="card-estimasi">
            <h2 class="form-card-title" style="margin-bottom: 20px;">Rincian Biaya Transaksi Muat</h2>

            <div class="estimasi-row">
                <span>Biaya Muat (Kuli)</span>
                <span id="txt_biaya_muat" style="font-weight: 600;">Rp 0</span>
            </div>
            <div class="estimasi-row">
                <span>Biaya Forklift</span>
                <span id="txt_biaya_forklift" style="font-weight: 600;">Rp 0</span>
            </div>
            <div class="estimasi-row">
                <span>Biaya Lembur</span>
                <span id="txt_biaya_lembur" style="font-weight: 600;">Rp 0</span>
            </div>

            <div class="estimasi-total">
                <span>Total Biaya Operasional Muat</span>
                <span id="txt_total_muat" style="color: #b45309; font-size: 17px;">Rp 0</span>
            </div>

            <div style="margin-top: 18px; padding-top: 14px; border-top: 1px dashed #cbd5e1;">
                <div class="estimasi-row" style="color: #1e3a8a;">
                    <span style="font-weight: 600;">Estimasi Sisa Tagihan Penyimpanan:</span>
                    <span id="txt_sisa_tagihan_box" style="font-weight: 700;">Rp 0</span>
                </div>
                <p style="font-size: 11px; color: #64748b; margin-top: 2px;">
                    *Sisa tagihan berlaku untuk barang yang masih menginap melewati periode cut-off.
                </p>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="form-footer-actions">
        <a href="{{ route('transaksi.keluar.index') }}" class="btn-batal">Batal</a>
        <button type="submit" class="btn-submit-primary">Simpan Transaksi Keluar</button>
    </div>
</form>

<script>
    const dataTarifKuli = @json($tarifKuli);
    const dataTarifForklift = @json($tarifForklift);
    const dataTarifLembur = @json($tarifLembur);

    let currentDetailItems = [];
    let currentCutOffDate = null;

    function formatRupiah(num) {
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function loadDetailMasuk(masukId) {
        if (!masukId) {
            document.getElementById('infoSumberBox').style.display = 'none';
            document.getElementById('tbodyBarangKeluar').innerHTML = `
                <tr><td colspan="8" style="text-align: center; padding: 28px; color: #94a3b8;">Silakan pilih referensi Transaksi Masuk terlebih dahulu di atas.</td></tr>
            `;
            document.getElementById('tfootBarangKeluar').style.display = 'none';
            return;
        }

        fetch(`/transaksi/keluar/api/detail-masuk/${masukId}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('infoSumberBox').style.display = 'block';
                document.getElementById('infoCustomer').textContent = data.customer_nama;
                document.getElementById('infoGudang').textContent = data.gudang_nama;
                document.getElementById('infoTglMasuk').textContent = data.tanggal_masuk_formatted;
                document.getElementById('infoCutOff').textContent = data.cut_off_formatted;

                currentCutOffDate = data.cut_off_date;
                currentDetailItems = data.items;

                renderTableItems();
                recalculateAll();
            })
            .catch(err => alert('Gagal memuat data detail transaksi masuk.'));
    }

    function renderTableItems() {
        const tbody = document.getElementById('tbodyBarangKeluar');
        tbody.innerHTML = '';

        if (currentDetailItems.length === 0) {
            tbody.innerHTML = `<tr><td colspan="8" style="text-align: center; padding: 24px;">Tidak ada barang yang tersimpan.</td></tr>`;
            document.getElementById('tfootBarangKeluar').style.display = 'none';
            return;
        }

        currentDetailItems.forEach((item, idx) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${idx + 1}</td>
                <td style="font-weight: 600;">
                    ${item.nama_barang}
                    <input type="hidden" name="items[${idx}][detail_masuk_id]" value="${item.detail_masuk_id}">
                </td>
                <td style="text-align: right; color: #64748b;">${item.jumlah_masuk_awal} Colly</td>
                <td style="text-align: right; font-weight: 700; color: #047857;">${item.sisa_colly_tersedia} Colly</td>
                <td>
                    <input type="number" name="items[${idx}][jumlah_colly]"
                           class="form-control input-keluar"
                           data-idx="${idx}"
                           max="${item.sisa_colly_tersedia}"
                           min="0"
                           placeholder="0"
                           value="0"
                           oninput="onInputKeluar(this, ${idx})">
                </td>
                <td style="text-align: right; font-weight: 600;" id="col_sisa_${idx}">${item.sisa_colly_tersedia}</td>
                <td style="text-align: right; color: #64748b;">${formatRupiah(item.tarif_per_colly)}</td>
                <td style="text-align: right; font-weight: 700; color: #1e3a8a;" id="col_tagihan_${idx}">Rp 0</td>
            `;
            tbody.appendChild(tr);
        });

        document.getElementById('tfootBarangKeluar').style.display = 'table-footer-group';
    }

    function onInputKeluar(input, idx) {
        const item = currentDetailItems[idx];
        let val = parseInt(input.value) || 0;

        if (val > item.sisa_colly_tersedia) {
            alert(`Jumlah keluar tidak boleh melebihi sisa stok yang tersedia (${item.sisa_colly_tersedia} Colly).`);
            input.value = item.sisa_colly_tersedia;
            val = item.sisa_colly_tersedia;
        }

        recalculateAll();
    }

    function recalculateAll() {
        const tglKeluar = document.getElementById('tanggal_keluar').value;
        const isLewatCutOff = currentCutOffDate && (tglKeluar > currentCutOffDate);

        if (isLewatCutOff) {
            document.getElementById('alertCutOffWarning').style.display = 'block';
        } else {
            document.getElementById('alertCutOffWarning').style.display = 'none';
        }

        let totalKeluarAll = 0;
        let totalSisaAll = 0;
        let totalSisaTagihanAll = 0;

        currentDetailItems.forEach((item, idx) => {
            const input = document.querySelector(`.input-keluar[data-idx="${idx}"]`);
            const keluar = input ? (parseInt(input.value) || 0) : 0;
            const sisa = Math.max(0, item.sisa_colly_tersedia - keluar);

            // Sisa tagihan dihitung jika melewati cut-off tanggal 25
            const sisaTagihan = (isLewatCutOff && sisa > 0) ? (sisa * item.tarif_per_colly) : 0;

            document.getElementById(`col_sisa_${idx}`).textContent = sisa + ' Colly';
            document.getElementById(`col_tagihan_${idx}`).textContent = formatRupiah(sisaTagihan);

            totalKeluarAll += keluar;
            totalSisaAll += sisa;
            totalSisaTagihanAll += sisaTagihan;
        });

        document.getElementById('footTotalKeluar').textContent = totalKeluarAll + ' Colly';
        document.getElementById('footTotalSisa').textContent = totalSisaAll + ' Colly';
        document.getElementById('footTotalSisaTagihan').textContent = formatRupiah(totalSisaTagihanAll);
        document.getElementById('txt_sisa_tagihan_box').textContent = formatRupiah(totalSisaTagihanAll);

        hitungBiayaMuat();
    }

    function hitungBiayaMuat() {
        const kendaraan = document.getElementById('select_kendaraan_muat').value;
        const pakaiForklift = document.getElementById('chk_forklift').checked;
        const lembur = document.getElementById('select_lembur').value;

        let biayaMuat = 0;
        let biayaForklift = 0;
        let biayaLembur = 0;

        if (kendaraan) {
            const tk = dataTarifKuli.find(t => t.jenis_kendaraan === kendaraan);
            if (tk) biayaMuat = parseFloat(tk.nilai_tarif);
        }

        if (pakaiForklift && dataTarifForklift) {
            biayaForklift = parseFloat(dataTarifForklift.nilai_tarif);
        }

        if (lembur && lembur !== 'Normal') {
            const tl = dataTarifLembur.find(t => t.jenis_lembur === lembur);
            if (tl) biayaLembur = parseFloat(tl.nilai_tarif);
        }

        const total = biayaMuat + biayaForklift + biayaLembur;

        document.getElementById('txt_biaya_muat').textContent = formatRupiah(biayaMuat);
        document.getElementById('txt_biaya_forklift').textContent = formatRupiah(biayaForklift);
        document.getElementById('txt_biaya_lembur').textContent = formatRupiah(biayaLembur);
        document.getElementById('txt_total_muat').textContent = formatRupiah(total);
    }

    // Load initial selection if available
    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('select_masuk');
        if (select.value) {
            loadDetailMasuk(select.value);
        }
    });
</script>
@endsection
