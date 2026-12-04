@extends('layouts.app')

@section('title', 'Data Tarif')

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
        transition: background-color 0.2s;
        text-decoration: none;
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

    /* Category Filter Tabs */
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
        padding: 6px 14px;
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

    .table-responsive {
        overflow-x: auto;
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
        padding: 12px 16px;
        border-bottom: 1px solid var(--border);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .data-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: var(--text-dark);
        vertical-align: middle;
    }

    .data-table tr:hover td {
        background-color: #fbfdfb;
    }

    .badge-kategori {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .kat-penyimpanan { background-color: #e0f2fe; color: #0369a1; }
    .kat-kuli { background-color: #fef3c7; color: #b45309; }
    .kat-forklift { background-color: #f3e8ff; color: #7e22ce; }
    .kat-lembur { background-color: #fee2e2; color: #b91c1c; }

    .badge-aktif {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #ecfdf5;
        color: #047857;
    }

    .badge-nonaktif {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #f1f5f9;
        color: #64748b;
    }

    .actions-flex {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-action-edit {
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-action-edit:hover { background-color: #dbeafe; }

    .btn-action-delete {
        background-color: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-action-delete:hover { background-color: #fee2e2; }

    /* Modal */
    .modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(15, 23, 42, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transition: all 0.2s;
    }

    .modal-backdrop.show {
        opacity: 1;
        visibility: visible;
    }

    .modal-box {
        background: #ffffff;
        width: 100%;
        max-width: 520px;
        border-radius: 12px;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
        overflow: hidden;
        transform: translateY(-20px);
        transition: transform 0.2s;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
    }

    .modal-backdrop.show .modal-box {
        transform: translateY(0);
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

    .modal-close {
        background: none;
        border: none;
        font-size: 20px;
        color: #94a3b8;
        cursor: pointer;
    }

    .modal-body {
        padding: 24px;
        overflow-y: auto;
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

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }

    .form-input, .form-select {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        color: var(--text-dark);
        outline: none;
        box-sizing: border-box;
        background-color: #ffffff;
    }

    .form-input:focus, .form-select:focus {
        border-color: var(--primary);
    }

    .btn-secondary {
        background-color: #ffffff;
        border: 1px solid var(--border);
        color: #475569;
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }
</style>

<!-- Page Header -->
<div class="page-header-flex">
    <div>
        <h1 class="page-title">Data Tarif Operasional</h1>
        <p class="page-subtitle">Kelola master tarif jasa penyimpanan, bongkar/muat kuli, forklift, dan lembur.</p>
    </div>
    <button type="button" class="btn-primary-action" onclick="openCreateModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        <span>Tambah Tarif</span>
    </button>
</div>

<!-- Table Card -->
<div class="card-table">
    <!-- Filter Tabs -->
    <div class="filter-tabs">
        <a href="{{ route('tarif.index') }}" class="tab-btn {{ empty($kategori) ? 'active' : '' }}">
            Semua Kategori
        </a>
        <a href="{{ route('tarif.index', ['kategori' => 'penyimpanan']) }}" class="tab-btn {{ $kategori === 'penyimpanan' ? 'active' : '' }}">
            Penyimpanan
        </a>
        <a href="{{ route('tarif.index', ['kategori' => 'kuli']) }}" class="tab-btn {{ $kategori === 'kuli' ? 'active' : '' }}">
            Kuli / Tenaga Kerja
        </a>
        <a href="{{ route('tarif.index', ['kategori' => 'forklift']) }}" class="tab-btn {{ $kategori === 'forklift' ? 'active' : '' }}">
            Forklift
        </a>
        <a href="{{ route('tarif.index', ['kategori' => 'lembur']) }}" class="tab-btn {{ $kategori === 'lembur' ? 'active' : '' }}">
            Lembur
        </a>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Kategori</th>
                    <th>Jenis Kendaraan / Parameter</th>
                    <th>Nominal Tarif</th>
                    <th>Satuan</th>
                    <th>Periode Berlaku</th>
                    <th style="text-align: center;">Status</th>
                    <th style="width: 150px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tarifs as $idx => $t)
                    <tr>
                        <td>{{ $tarifs->firstItem() + $idx }}</td>
                        <td>
                            <span class="badge-kategori kat-{{ $t->kategori_tarif }}">
                                {{ ucfirst($t->kategori_tarif) }}
                            </span>
                        </td>
                        <td style="font-weight: 600;">
                            {{ $t->jenis_kendaraan ?? $t->jenis_lembur ?? 'Penggunaan Fasilitas' }}
                        </td>
                        <td style="font-weight: 700; color: #1e3a8a;">
                            Rp {{ number_format($t->nilai_tarif, 0, ',', '.') }}
                        </td>
                        <td style="color: #64748b;">{{ $t->satuan }}</td>
                        <td style="font-size: 12px; color: #64748b;">
                            {{ $t->tanggal_mulai->format('d/m/Y') }}
                            @if($t->tanggal_selesai)
                                &ndash; {{ $t->tanggal_selesai->format('d/m/Y') }}
                            @else
                                <span style="color: #047857; font-weight: 500;">(Sekarang)</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <span class="{{ $t->status === 'aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
                                {{ ucfirst($t->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="actions-flex" style="justify-content: center;">
                                <button type="button" class="btn-action-edit" onclick="openEditModal({{ json_encode($t) }})">
                                    Edit
                                </button>

                                <form action="{{ route('tarif.destroy', $t->tarif_id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data tarif ini?');" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action-delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 36px; color: #94a3b8;">
                            Belum ada data tarif pada kategori ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 20px;">
        {{ $tarifs->links() }}
    </div>
</div>

<!-- Modal Tambah Tarif -->
<div class="modal-backdrop" id="createModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Tarif Baru</h3>
            <button type="button" class="modal-close" onclick="closeCreateModal()">&times;</button>
        </div>
        <form action="{{ route('tarif.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Kategori Tarif *</label>
                    <select name="kategori_tarif" id="create_kategori" class="form-select" onchange="toggleTarifFields('create')" required>
                        <option value="penyimpanan">Penyimpanan</option>
                        <option value="kuli">Kuli / Tenaga Kerja</option>
                        <option value="forklift">Forklift</option>
                        <option value="lembur">Lembur</option>
                    </select>
                </div>

                <div class="form-group" id="create_group_kendaraan">
                    <label class="form-label">Jenis Kendaraan *</label>
                    <input type="text" name="jenis_kendaraan" class="form-input" placeholder="Contoh: Mobil Box, Container 20 ft, dll">
                </div>

                <div class="form-group" id="create_group_lembur" style="display: none;">
                    <label class="form-label">Jenis Lembur *</label>
                    <input type="text" name="jenis_lembur" class="form-input" placeholder="Contoh: Hari Kerja (>17.00) / Hari Libur Nasional">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nilai Tarif (Rp) *</label>
                        <input type="number" name="nilai_tarif" class="form-input" placeholder="Contoh: 1000000" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Satuan *</label>
                        <input type="text" name="satuan" id="create_satuan" class="form-input" value="per bulan" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai Berlaku *</label>
                        <input type="date" name="tanggal_mulai" class="form-input" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Selesai (Opsional)</label>
                        <input type="date" name="tanggal_selesai" class="form-input">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Status Tarif *</label>
                    <select name="status" class="form-select" required>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeCreateModal()">Batal</button>
                <button type="submit" class="btn-primary-action">Simpan Tarif</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Tarif -->
<div class="modal-backdrop" id="editModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Edit Data Tarif</h3>
            <button type="button" class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Kategori Tarif *</label>
                    <select name="kategori_tarif" id="edit_kategori" class="form-select" onchange="toggleTarifFields('edit')" required>
                        <option value="penyimpanan">Penyimpanan</option>
                        <option value="kuli">Kuli / Tenaga Kerja</option>
                        <option value="forklift">Forklift</option>
                        <option value="lembur">Lembur</option>
                    </select>
                </div>

                <div class="form-group" id="edit_group_kendaraan">
                    <label class="form-label">Jenis Kendaraan</label>
                    <input type="text" id="edit_jenis_kendaraan" name="jenis_kendaraan" class="form-input">
                </div>

                <div class="form-group" id="edit_group_lembur">
                    <label class="form-label">Jenis Lembur</label>
                    <input type="text" id="edit_jenis_lembur" name="jenis_lembur" class="form-input">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nilai Tarif (Rp) *</label>
                        <input type="number" id="edit_nilai_tarif" name="nilai_tarif" class="form-input" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Satuan *</label>
                        <input type="text" id="edit_satuan" name="satuan" class="form-input" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai Berlaku *</label>
                        <input type="date" id="edit_tanggal_mulai" name="tanggal_mulai" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Selesai (Opsional)</label>
                        <input type="date" id="edit_tanggal_selesai" name="tanggal_selesai" class="form-input">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Status Tarif *</label>
                    <select id="edit_status" name="status" class="form-select" required>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeEditModal()">Batal</button>
                <button type="submit" class="btn-primary-action">Perbarui Data</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleTarifFields(mode) {
        const kat = document.getElementById(mode + '_kategori').value;
        const gKendaraan = document.getElementById(mode + '_group_kendaraan');
        const gLembur = document.getElementById(mode + '_group_lembur');
        const satuanInput = document.getElementById(mode + '_satuan');

        if (kat === 'penyimpanan' || kat === 'kuli') {
            gKendaraan.style.display = 'block';
            gLembur.style.display = 'none';
            if (satuanInput) satuanInput.value = (kat === 'penyimpanan') ? 'per bulan' : 'per aktivitas';
        } else if (kat === 'lembur') {
            gKendaraan.style.display = 'none';
            gLembur.style.display = 'block';
            if (satuanInput) satuanInput.value = 'per kejadian';
        } else {
            // forklift
            gKendaraan.style.display = 'none';
            gLembur.style.display = 'none';
            if (satuanInput) satuanInput.value = 'per penggunaan';
        }
    }

    function openCreateModal() {
        toggleTarifFields('create');
        document.getElementById('createModal').classList.add('show');
    }
    function closeCreateModal() {
        document.getElementById('createModal').classList.remove('show');
    }

    function openEditModal(tarif) {
        document.getElementById('editForm').action = '/tarif/' + tarif.tarif_id;
        document.getElementById('edit_kategori').value = tarif.kategori_tarif;
        document.getElementById('edit_jenis_kendaraan').value = tarif.jenis_kendaraan || '';
        document.getElementById('edit_jenis_lembur').value = tarif.jenis_lembur || '';
        document.getElementById('edit_nilai_tarif').value = parseInt(tarif.nilai_tarif);
        document.getElementById('edit_satuan').value = tarif.satuan;
        document.getElementById('edit_tanggal_mulai').value = tarif.tanggal_mulai ? tarif.tanggal_mulai.substring(0, 10) : '';
        document.getElementById('edit_tanggal_selesai').value = tarif.tanggal_selesai ? tarif.tanggal_selesai.substring(0, 10) : '';
        document.getElementById('edit_status').value = tarif.status;

        toggleTarifFields('edit');
        document.getElementById('editModal').classList.add('show');
    }
    function closeEditModal() {
        document.getElementById('editModal').classList.remove('show');
    }
</script>
@endsection
