@extends('layouts.app')

@section('title', 'Transaksi Barang Masuk')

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

    .breadcrumb-nav a:hover {
        color: var(--primary);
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
        display: flex;
        align-items: center;
        justify-content: space-between;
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

    .req {
        color: #dc2626;
    }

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

    /* Table Detail Barang */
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
        padding: 10px 14px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .btn-add-item {
        background-color: var(--primary);
        color: #ffffff;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-add-item:hover {
        background-color: var(--primary-hover);
    }

    .btn-del-item {
        background: none;
        border: none;
        color: #dc2626;
        cursor: pointer;
        font-size: 16px;
        padding: 6px;
        border-radius: 6px;
    }

    .btn-del-item:hover {
        background-color: #fef2f2;
    }

    .input-readonly {
        background-color: #f8fafc;
        border: 1px solid var(--border);
        padding: 9px 12px;
        border-radius: 8px;
        font-size: 13px;
        color: #64748b;
        display: inline-block;
    }

    /* Estimasi Card */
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
        margin-bottom: 12px;
    }

    .estimasi-total {
        display: flex;
        justify-content: space-between;
        font-size: 16px;
        font-weight: 700;
        color: var(--text-dark);
        border-top: 1px solid #cbd5e1;
        padding-top: 14px;
        margin-top: 8px;
    }

    /* Footer Buttons */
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
        cursor: pointer;
    }

    .btn-batal:hover {
        background-color: #f8fafc;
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

    .btn-submit-primary:hover {
        background-color: var(--primary-hover);
    }

    /* Checkbox */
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
        cursor: pointer;
    }

    /* Quick Add Barang Link */
    .quick-add-link {
        font-size: 11px;
        color: var(--primary);
        text-decoration: none;
        margin-left: 6px;
        cursor: pointer;
        font-weight: 600;
    }

    @media (max-width: 900px) {
        .form-grid-3, .form-grid-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Breadcrumbs -->
<div class="breadcrumb-nav">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span>&rsaquo;</span>
    <a href="{{ route('transaksi.masuk.index') }}">Transaksi</a>
    <span>&rsaquo;</span>
    <span style="color: var(--text-dark); font-weight: 600;">Barang Masuk</span>
</div>

<!-- Header -->
<h1 class="page-title">Transaksi Barang Masuk</h1>
<p class="page-subtitle">Catat barang yang masuk ke gudang (Aktivitas Bongkar & Penyimpanan).</p>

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

<form action="{{ route('transaksi.masuk.store') }}" method="POST" id="formTransaksiMasuk">
    @csrf

    <!-- Card 1: Informasi Transaksi -->
    <div class="form-card">
        <h2 class="form-card-title">Informasi Transaksi</h2>

        <div class="form-grid-3">
            <div class="form-group">
                <label class="form-label">Customer <span class="req">*</span></label>
                <select name="customer_id" class="form-select" required>
                    <option value="">Pilih Customer</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->customer_id }}" {{ old('customer_id') == $c->customer_id ? 'selected' : '' }}>
                            {{ $c->nama_customer }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Gudang Tujuan <span class="req">*</span></label>
                <select name="gudang_id" class="form-select" required>
                    <option value="">Pilih Gudang</option>
                    @foreach($gudangList as $g)
                        <option value="{{ $g->gudang_id }}" {{ old('gudang_id') == $g->gudang_id ? 'selected' : '' }}>
                            {{ $g->no_gudang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Tanggal Masuk <span class="req">*</span></label>
                <input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', date('Y-m-d')) }}" required>
            </div>
        </div>

        <div class="form-grid-3">
            <div class="form-group">
                <label class="form-label">Jenis Kendaraan <span class="req">*</span></label>
                <select name="jenis_kendaraan" id="select_kendaraan" class="form-select" onchange="hitungEstimasi()" required>
                    <option value="">Pilih Jenis Kendaraan</option>
                    @foreach($tarifPenyimpanan as $tp)
                        <option value="{{ $tp->jenis_kendaraan }}" {{ old('jenis_kendaraan') == $tp->jenis_kendaraan ? 'selected' : '' }}>
                            {{ $tp->jenis_kendaraan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Plat Nomor <span class="req">*</span></label>
                <input type="text" name="plat_nomor" class="form-control" placeholder="Contoh: B 9123 UXZ" value="{{ old('plat_nomor') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Nomor Container (Opsional)</label>
                <input type="text" name="no_container" class="form-control" placeholder="Masukkan nomor container jika ada" value="{{ old('no_container') }}">
            </div>
        </div>
    </div>

    <!-- Card 2: Detail Barang -->
    <div class="form-card">
        <div class="form-card-title">
            <span>Detail Barang Masuk</span>
            <button type="button" class="btn-add-item" onclick="tambahBarisBarang()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>Tambah Barang</span>
            </button>
        </div>

        <div class="table-responsive">
            <table class="table-detail" id="tableBarang">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Barang <span class="req">*</span> <a href="javascript:void(0)" onclick="openQuickAddBarang()" class="quick-add-link">+ Tambah Barang Baru</a></th>
                        <th style="width: 220px;">Jumlah Colly <span class="req">*</span></th>
                        <th style="width: 120px;">Satuan</th>
                        <th style="width: 60px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbodyBarang">
                    <!-- Baris barang pertama secara default -->
                    <tr>
                        <td class="row-number">1</td>
                        <td>
                            <select name="items[0][barang_id]" class="form-select select-barang" required>
                                <option value="">Pilih Barang</option>
                                @foreach($barangList as $b)
                                    <option value="{{ $b->barang_id }}">{{ $b->nama_barang }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="number" name="items[0][jumlah_colly]" class="form-control" placeholder="Masukkan jumlah" min="1" required>
                        </td>
                        <td>
                            <span class="input-readonly">Colly</span>
                        </td>
                        <td style="text-align: center;">
                            <button type="button" class="btn-del-item" onclick="hapusBarisBarang(this)" title="Hapus Baris">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Card 3 & 4: Penggunaan Tenaga & Rincian Biaya (Estimasi) -->
    <div class="form-grid-2">
        <!-- Penggunaan Tenaga -->
        <div class="form-card" style="margin-bottom: 0;">
            <h2 class="form-card-title">Penggunaan Tenaga Kerja & Fasilitas</h2>

            <div class="form-group">
                <label class="form-label">Jumlah Kuli Bongkar <span class="req">*</span></label>
                <input type="number" name="jumlah_kuli" class="form-control" placeholder="0" min="0" value="{{ old('jumlah_kuli', 0) }}" required>
                <span style="font-size: 11px; color: #64748b; margin-top: 4px; display: block;">
                    *Biaya kuli merupakan tarif tetap per aktivitas bongkar berdasarkan jenis kendaraan.
                </span>
            </div>

            <label class="checkbox-container">
                <input type="checkbox" name="menggunakan_forklift" id="chk_forklift" value="1" onchange="hitungEstimasi()" {{ old('menggunakan_forklift') ? 'checked' : '' }}>
                <span>Menggunakan Forklift</span>
            </label>

            <div class="form-group">
                <label class="form-label">Jenis Lembur <span class="req">*</span></label>
                <select name="jenis_lembur" id="select_lembur" class="form-select" onchange="hitungEstimasi()">
                    <option value="Normal">Normal (Tanpa Lembur)</option>
                    @foreach($tarifLembur as $tl)
                        <option value="{{ $tl->jenis_lembur }}" {{ old('jenis_lembur') == $tl->jenis_lembur ? 'selected' : '' }}>
                            {{ $tl->jenis_lembur }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Rincian Biaya (Estimasi) Sesuai Mockup -->
        <div class="card-estimasi">
            <h2 class="form-card-title" style="margin-bottom: 20px;">Rincian Biaya (Estimasi)</h2>

            <div class="estimasi-row">
                <span>Biaya Penyimpanan (per bulan)</span>
                <span id="txt_biaya_penyimpanan" style="font-weight: 600;">Rp 0</span>
            </div>
            <div class="estimasi-row">
                <span>Biaya Bongkar (Kuli)</span>
                <span id="txt_biaya_bongkar" style="font-weight: 600;">Rp 0</span>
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
                <span>Total Estimasi Biaya</span>
                <span id="txt_total_biaya" style="color: #1e3a8a; font-size: 18px;">Rp 0</span>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="form-footer-actions">
        <a href="{{ route('transaksi.masuk.index') }}" class="btn-batal">Batal</a>
        <button type="submit" class="btn-submit-primary">Simpan Transaksi</button>
    </div>
</form>

<!-- Modal Quick Add Barang -->
<div style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;" id="modalQuickBarang">
    <div style="background: #fff; width: 380px; border-radius: 10px; padding: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
        <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 14px;">Tambah Barang Baru Cepat</h3>
        <input type="text" id="quickNamaBarang" class="form-control" placeholder="Masukkan nama barang" style="margin-bottom: 16px;">
        <div style="display: flex; justify-content: flex-end; gap: 8px;">
            <button type="button" class="btn-batal" style="padding: 6px 14px; font-size: 13px;" onclick="closeQuickAddBarang()">Batal</button>
            <button type="button" class="btn-submit-primary" style="padding: 6px 14px; font-size: 13px;" onclick="simpanQuickBarang()">Simpan</button>
        </div>
    </div>
</div>

<script>
    // Data tarif aktif dari server
    const dataTarifPenyimpanan = @json($tarifPenyimpanan);
    const dataTarifKuli = @json($tarifKuli);
    const dataTarifForklift = @json($tarifForklift);
    const dataTarifLembur = @json($tarifLembur);

    function formatRupiah(num) {
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function hitungEstimasi() {
        const kendaraan = document.getElementById('select_kendaraan').value;
        const pakaiForklift = document.getElementById('chk_forklift').checked;
        const lembur = document.getElementById('select_lembur').value;

        let biayaPenyimpanan = 0;
        let biayaBongkar = 0;
        let biayaForklift = 0;
        let biayaLembur = 0;

        if (kendaraan) {
            const tp = dataTarifPenyimpanan.find(t => t.jenis_kendaraan === kendaraan);
            if (tp) biayaPenyimpanan = parseFloat(tp.nilai_tarif);

            const tk = dataTarifKuli.find(t => t.jenis_kendaraan === kendaraan);
            if (tk) biayaBongkar = parseFloat(tk.nilai_tarif);
        }

        if (pakaiForklift && dataTarifForklift) {
            biayaForklift = parseFloat(dataTarifForklift.nilai_tarif);
        }

        if (lembur && lembur !== 'Normal') {
            const tl = dataTarifLembur.find(t => t.jenis_lembur === lembur);
            if (tl) biayaLembur = parseFloat(tl.nilai_tarif);
        }

        const total = biayaPenyimpanan + biayaBongkar + biayaForklift + biayaLembur;

        document.getElementById('txt_biaya_penyimpanan').textContent = formatRupiah(biayaPenyimpanan);
        document.getElementById('txt_biaya_bongkar').textContent = formatRupiah(biayaBongkar);
        document.getElementById('txt_biaya_forklift').textContent = formatRupiah(biayaForklift);
        document.getElementById('txt_biaya_lembur').textContent = formatRupiah(biayaLembur);
        document.getElementById('txt_total_biaya').textContent = formatRupiah(total);
    }

    // Dynamic Row Detail Barang
    let barisIndex = 1;
    const masterBarangList = @json($barangList);

    function tambahBarisBarang() {
        const tbody = document.getElementById('tbodyBarang');
        let options = '<option value="">Pilih Barang</option>';
        masterBarangList.forEach(b => {
            options += `<option value="${b.barang_id}">${b.nama_barang}</option>`;
        });

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="row-number">${tbody.children.length + 1}</td>
            <td>
                <select name="items[${barisIndex}][barang_id]" class="form-select select-barang" required>
                    ${options}
                </select>
            </td>
            <td>
                <input type="number" name="items[${barisIndex}][jumlah_colly]" class="form-control" placeholder="Masukkan jumlah" min="1" required>
            </td>
            <td>
                <span class="input-readonly">Colly</span>
            </td>
            <td style="text-align: center;">
                <button type="button" class="btn-del-item" onclick="hapusBarisBarang(this)" title="Hapus Baris">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        barisIndex++;
        updateNomorBaris();
    }

    function hapusBarisBarang(btn) {
        const tbody = document.getElementById('tbodyBarang');
        if (tbody.children.length > 1) {
            btn.closest('tr').remove();
            updateNomorBaris();
        } else {
            alert('Minimal harus ada 1 detail barang.');
        }
    }

    function updateNomorBaris() {
        const rows = document.querySelectorAll('#tbodyBarang tr');
        rows.forEach((r, idx) => {
            r.querySelector('.row-number').textContent = idx + 1;
        });
    }

    // Quick Add Barang
    function openQuickAddBarang() {
        document.getElementById('modalQuickBarang').style.display = 'flex';
        document.getElementById('quickNamaBarang').focus();
    }

    function closeQuickAddBarang() {
        document.getElementById('modalQuickBarang').style.display = 'none';
        document.getElementById('quickNamaBarang').value = '';
    }

    function simpanQuickBarang() {
        const nama = document.getElementById('quickNamaBarang').value.trim();
        if (!nama) return alert('Nama barang tidak boleh kosong.');

        fetch("{{ route('barang.quick') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ nama_barang: nama })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                masterBarangList.push(data.barang);
                // Tambahkan option baru ke semua select barang di halaman
                document.querySelectorAll('.select-barang').forEach(sel => {
                    const opt = document.createElement('option');
                    opt.value = data.barang.barang_id;
                    opt.textContent = data.barang.nama_barang;
                    sel.appendChild(opt);
                });
                closeQuickAddBarang();
            } else {
                alert('Gagal menambahkan barang: ' + (data.message || 'Error'));
            }
        })
        .catch(err => alert('Gagal menyimpan barang baru.'));
    }

    // Jalankan kalkulasi awal saat halaman dimuat
    document.addEventListener('DOMContentLoaded', hitungEstimasi);
</script>
@endsection
