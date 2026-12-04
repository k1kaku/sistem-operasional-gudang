@extends('layouts.app')

@section('title', 'Data Gudang')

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
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s;
    }

    .btn-action-edit:hover {
        background-color: #dbeafe;
    }

    .btn-action-delete {
        background-color: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s;
    }

    .btn-action-delete:hover {
        background-color: #fee2e2;
    }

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
        max-width: 440px;
        border-radius: 12px;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
        overflow: hidden;
        transform: translateY(-20px);
        transition: transform 0.2s;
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
        margin-bottom: 18px;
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
        <h1 class="page-title">Data Gudang</h1>
        <p class="page-subtitle">Kelola unit fasilitas gudang penyimpanan (Gudang 8, 9, dan 10).</p>
    </div>
    <button type="button" class="btn-primary-action" onclick="openCreateModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        <span>Tambah Gudang</span>
    </button>
</div>

<!-- Table Card -->
<div class="card-table">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nomor / Nama Gudang</th>
                    <th style="text-align: center;">Total Transaksi Tersimpan</th>
                    <th style="text-align: center;">Status Operasional</th>
                    <th style="width: 160px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($gudang as $idx => $g)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td style="font-weight: 700; font-size: 14px;">{{ $g->no_gudang }}</td>
                        <td style="text-align: center;">
                            <span style="font-weight: 600;">{{ $g->transaksi_masuk_count }}</span> Transaksi
                        </td>
                        <td style="text-align: center;">
                            <span class="{{ $g->status === 'aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
                                {{ ucfirst($g->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="actions-flex" style="justify-content: center;">
                                <button type="button" class="btn-action-edit" onclick="openEditModal({{ json_encode($g) }})">
                                    Edit
                                </button>

                                <form action="{{ route('gudang.destroy', $g->gudang_id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus {{ $g->no_gudang }}?');" style="margin: 0;">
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
                        <td colspan="5" style="text-align: center; padding: 36px; color: #94a3b8;">
                            Belum ada unit gudang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Gudang -->
<div class="modal-backdrop" id="createModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Gudang Baru</h3>
            <button type="button" class="modal-close" onclick="closeCreateModal()">&times;</button>
        </div>
        <form action="{{ route('gudang.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nomor / Nama Gudang *</label>
                    <input type="text" name="no_gudang" class="form-input" placeholder="Contoh: Gudang 11" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Status Operasional *</label>
                    <select name="status" class="form-select" required>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeCreateModal()">Batal</button>
                <button type="submit" class="btn-primary-action">Simpan Gudang</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Gudang -->
<div class="modal-backdrop" id="editModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Edit Data Gudang</h3>
            <button type="button" class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nomor / Nama Gudang *</label>
                    <input type="text" id="edit_no_gudang" name="no_gudang" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Status Operasional *</label>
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
    function openCreateModal() {
        document.getElementById('createModal').classList.add('show');
    }
    function closeCreateModal() {
        document.getElementById('createModal').classList.remove('show');
    }

    function openEditModal(gudang) {
        document.getElementById('editForm').action = '/gudang/' + gudang.gudang_id;
        document.getElementById('edit_no_gudang').value = gudang.no_gudang;
        document.getElementById('edit_status').value = gudang.status;
        document.getElementById('editModal').classList.add('show');
    }
    function closeEditModal() {
        document.getElementById('editModal').classList.remove('show');
    }
</script>
@endsection
