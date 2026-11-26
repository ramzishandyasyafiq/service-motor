
@extends('layouts.app')

@section('title', 'Data Pelanggan')
@section('page-heading', 'Data Pelanggan')

@section('content')

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
    }

    .page-header h1 {
        font-size: 25px;
        margin-bottom: 7px;
    }

    .page-header p {
        color: #8290a3;
        font-size: 14px;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
        border: none;
        padding: 11px 18px;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-primary:hover {
        background: #1d4ed8;
    }

    .table-card {
        background: white;
        border: 1px solid #e8edf4;
        border-radius: 12px;
        padding: 22px;
    }

    .table-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        gap: 15px;
    }

    .search-input {
        width: 280px;
        padding: 11px 14px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        outline: none;
    }

    .search-input:focus {
        border-color: #2563eb;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    th {
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        text-align: left;
        padding: 14px 12px;
        border-bottom: 1px solid #e8edf4;
    }

    td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf1f6;
        font-size: 13px;
        color: #334155;
    }

    tr:hover td {
        background: #fafcff;
    }

    .action-group {
        display: flex;
        gap: 7px;
    }

    .btn-edit, .btn-delete {
        padding: 7px 11px;
        border-radius: 6px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 12px;
    }

    .btn-edit {
        background: #e0edff;
        color: #2563eb;
    }

    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .status-message {
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 18px;
        display: none;
        font-size: 13px;
    }

    .status-success {
        background: #dcfce7;
        color: #166534;
    }

    .status-error {
        background: #fee2e2;
        color: #991b1b;
    }

    .empty-message {
        text-align: center;
        padding: 35px;
        color: #94a3b8;
    }

    .total-data {
        color: #64748b;
        font-size: 13px;
    }

    @media(max-width: 600px) {
        .page-header, .table-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .search-input {
            width: 100%;
        }
    }
</style>

<div class="page-header">
    <div>
        <h1>Data Pelanggan</h1>
        <p>Kelola informasi pelanggan servis sepeda motor.</p>
    </div>

    <a href="{{ route('pelanggan.create') }}" class="btn-primary">
        + Tambah Pelanggan
    </a>
</div>

<div id="statusMessage" class="status-message"></div>

<div class="table-card">

    <div class="table-toolbar">
        <div>
            <strong>Daftar Pelanggan</strong>
            <p class="total-data" id="totalData">Memuat data...</p>
        </div>

        <input
            type="text"
            id="searchInput"
            class="search-input"
            placeholder="Cari nama atau nomor HP..."
        >
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>NO</th>
                    <th>NAMA LENGKAP</th>
                    <th>NO. HP</th>
                    <th>ALAMAT</th>
                    <th>PEKERJAAN</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody id="pelangganTable">
                <tr>
                    <td colspan="6" class="empty-message">
                        Sedang mengambil data pelanggan...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

<script>
    const API_URL = @json(url('/api/pelanggan'));
    const EDIT_URL = @json(url('/pelanggan'));

    let pelangganData = [];

    const tableBody = document.getElementById('pelangganTable');
    const searchInput = document.getElementById('searchInput');
    const totalData = document.getElementById('totalData');
    const statusMessage = document.getElementById('statusMessage');

    function showMessage(message, type = 'success') {
        statusMessage.textContent = message;
        statusMessage.className = 'status-message status-' + type;
        statusMessage.style.display = 'block';

        setTimeout(() => {
            statusMessage.style.display = 'none';
        }, 3500);
    }

    async function loadPelanggan() {
        try {
            const response = await fetch(API_URL);
            const result = await response.json();

            if (!response.ok || result.success === false) {
                throw new Error(result.message || 'Gagal mengambil data pelanggan.');
            }

            pelangganData = Array.isArray(result.data) ? result.data : [];

            renderTable(pelangganData);

        } catch (error) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="empty-message">
                        ${escapeHTML(error.message)}
                    </td>
                </tr>
            `;

            totalData.textContent = 'Data gagal dimuat';
        }
    }

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function renderTable(data) {
        totalData.textContent = `Total ${data.length} pelanggan`;

        if (data.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="empty-message">
                        Belum ada data pelanggan.
                    </td>
                </tr>
            `;
            return;
        }

        tableBody.innerHTML = data.map((pelanggan, index) => `
            <tr>
                <td>${index + 1}</td>
                <td><strong>${escapeHTML(pelanggan.nama_lengkap)}</strong></td>
                <td>${escapeHTML(pelanggan.no_hp)}</td>
                <td>${escapeHTML(pelanggan.alamat)}</td>
                <td>${escapeHTML(pelanggan.pekerjaan)}</td>
                <td>
                    <div class="action-group">
                        <a
                            href="${EDIT_URL}/${encodeURIComponent(pelanggan.id)}/edit"
                            class="btn-edit"
                        >Edit</a>

                        <button
                            class="btn-delete"
                            onclick="deletePelanggan(${Number(pelanggan.id)})"
                        >Hapus</button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();

        const filteredData = pelangganData.filter(pelanggan => {
            return (
                String(pelanggan.nama_lengkap ?? '').toLowerCase().includes(keyword) ||
                String(pelanggan.no_hp ?? '').toLowerCase().includes(keyword)
            );
        });

        renderTable(filteredData);
    });

    async function deletePelanggan(id) {
        const confirmation = confirm(
            'Apakah kamu yakin ingin menghapus pelanggan ini?'
        );

        if (!confirmation) return;

        try {
            const response = await fetch(`${API_URL}/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok || result.success === false) {
                throw new Error(result.message || 'Gagal menghapus pelanggan.');
            }

            showMessage(result.message || 'Pelanggan berhasil dihapus.');
            await loadPelanggan();

        } catch (error) {
            showMessage(error.message, 'error');
        }
    }

    loadPelanggan();
</script>

@endsection
