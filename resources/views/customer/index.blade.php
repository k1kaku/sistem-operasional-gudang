@extends('layouts.app')

@section('title', 'Data Customer')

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

    .table-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        gap: 16px;
        flex-wrap: wrap;
    }

    .search-filter-box {
        position: relative;
        max-width: 320px;
        width: 100%;
    }

    .search-filter-input {
        width: 100%;
        padding: 9px 14px 9px 36px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        outline: none;
    }

    .search-filter-input:focus {
        border-color: var(--primary);
    }

    .search-filter-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        display: flex;
    }

    .search-filter-icon svg {
        width: 15px;
        height: 15px;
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

    .badge-count {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background-color: #e2ece4;
        color: var(--primary);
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
        max-width: 480px;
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

    .form-input, .form-textarea {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        color: var(--text-dark);
        outline: none;
        box-sizing: border-box;
    }

    .form-input:focus, .form-textarea:focus {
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
        <h1 class="page-title">Data Customer</h1>
        <p class="page-subtitle">Kelola data mitra customer pemilik barang jasa penyimpanan.</p>
    </div>
    <button type="button" class="btn-primary-action" onclick="openCreateModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        <span>Tambah Customer</span>
    </button>
</div>

<!-- Table Card -->
<div class="card-table">
    <div class="table-toolbar">
        <form method="GET" action="{{ route('customer.index') }}" class="search-filter-box">
            <span class="search-filter-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </span>
            <input type="text" name="search" class="search-filter-input" value="{{ $search }}" placeholder="Cari nama, telepon, alamat...">
        </form>

        <span style="font-size: 12px; color: #64748b;">
            Total: <strong>{{ $customers->total() }}</strong> customer
        </span>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Customer</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th style="text-align: center;">Transaksi</th>
                    <th style="width: 150px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $idx => $c)
                    <tr>
                        <td>{{ $customers->firstItem() + $idx }}</td>
                        <td style="font-weight: 600;">{{ $c->nama_customer }}</td>
                        <td>{{ $c->no_telepon }}</td>
                        <td style="color: #475569; max-width: 250px;">{{ $c->alamat }}</td>
                        <td style="text-align: center;">
                            <span class="badge-count">{{ $c->transaksi_masuk_count }} Transaksi</span>
                        </td>
                        <td>
                            <div class="actions-flex" style="justify-content: center;">
                                <button type="button" class="btn-action-edit" onclick="openEditModal({{ json_encode($c) }})">
                                    Edit
                                </button>

                                <form action="{{ route('customer.destroy', $c->customer_id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus customer {{ $c->nama_customer }}?');" style="margin: 0;">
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
                        <td colspan="6" style="text-align: center; padding: 36px; color: #94a3b8;">
                            Belum ada data customer terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 20px;">
        {{ $customers->links() }}
    </div>
</div>

<!-- Modal Tambah Customer -->
<div class="modal-backdrop" id="createModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Customer Baru</h3>
            <button type="button" class="modal-close" onclick="closeCreateModal()">&times;</button>
        </div>
        <form action="{{ route('customer.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Customer *</label>
                    <input type="text" name="nama_customer" class="form-input" placeholder="Contoh: PT Sumber Rejeki" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor Telepon *</label>
                    <input type="text" name="no_telepon" class="form-input" placeholder="Contoh: 08123456789" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat Lengkap *</label>
                    <textarea name="alamat" class="form-textarea" rows="3" placeholder="Masukkan alamat lengkap kantor atau customer" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeCreateModal()">Batal</button>
                <button type="submit" class="btn-primary-action">Simpan Customer</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Customer -->
<div class="modal-backdrop" id="editModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Edit Data Customer</h3>
            <button type="button" class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Customer *</label>
                    <input type="text" id="edit_nama_customer" name="nama_customer" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor Telepon *</label>
                    <input type="text" id="edit_no_telepon" name="no_telepon" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat Lengkap *</label>
                    <textarea id="edit_alamat" name="alamat" class="form-textarea" rows="3" required></textarea>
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

    function openEditModal(customer) {
        document.getElementById('editForm').action = '/customer/' + customer.customer_id;
        document.getElementById('edit_nama_customer').value = customer.nama_customer;
        document.getElementById('edit_no_telepon').value = customer.no_telepon;
        document.getElementById('edit_alamat').value = customer.alamat;
        document.getElementById('editModal').classList.add('show');
    }
    function closeEditModal() {
        document.getElementById('editModal').classList.remove('show');
    }
</script>
@endsection
