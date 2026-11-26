
@extends('layouts.app')

@section('title', 'Daftar Service')
@section('page-heading', 'Daftar Service')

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
        padding: 11px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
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

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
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

    .badge {
        background: #e0edff;
        color: #2563eb;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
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
        <h1>Daftar Service</h1>
        <p>Kelola pendaftaran service kendaraan pelanggan.</p>
    </div>

    <a href="{{ route('daftar-service.create') }}" class="btn-primary">
        + Tambah Daftar Service
    </a>
</div>

<div id="statusMessage" class="status-message"></div>

<div class="table-card">

    <div class="table-toolbar">
        <div>
            <strong>Daftar Transaksi Service</strong>
            <p class="total-data" id="totalData">Memuat data...</p>
        </div>

        <input
            type="text"
            id="searchInput"
            class="search-input"
            placeholder="Cari pelanggan atau nomor plat..."
        >
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>NO</th>
                    <th>ID SERVICE</th>
                    <th>NAMA PELANGGAN</th>
                    <th>NO. PLAT</th>
                    <th>KELUHAN KENDARAAN</th>
                    <th>TANGGAL SERVICE</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody id="serviceTable">
                <tr>
                    <td colspan="7" class="empty-message">
                        Sedang mengambil data...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

<script>
    const API_URL = @json(url('/api/daftar-service'));
    const EDIT_URL = @json(url('/daftar-service'));

    let serviceData = [];

    const tableBody = document.getElementById('serviceTable');
    const searchInput = document.getElementById('searchInput');
    const totalData = document.getElementById('totalData');
    const statusMessage = document.getElementById('statusMessage');

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function showMessage(message, type = 'success') {
        statusMessage.textContent = message;
        statusMessage.className = 'status-message status-' + type;
        statusMessage.style.display = 'block';

        setTimeout(() => {
            statusMessage.style.display = 'none';
        }, 3500);
    }

    function formatTanggal(tanggal) {
        if (!tanggal) return '-';

        const date = new Date(tanggal);

        if (Number.isNaN(date.getTime())) return tanggal;

        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric',
            timeZone: 'UTC'
        });
    }

    async function loadService() {
        try {
            const response = await fetch(API_URL, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok || result.success === false) {
                throw new Error(result.message || 'Gagal mengambil daftar service.');
            }

            serviceData = Array.isArray(result.data) ? result.data : [];

            renderTable(serviceData);

        } catch (error) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="empty-message">
                        ${escapeHTML(error.message)}
                    </td>
                </tr>
            `;

            totalData.textContent = 'Data gagal dimuat';
        }
    }

    function renderTable(data) {
        totalData.textContent = `Total ${data.length} transaksi service`;

        if (data.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="empty-message">
                        Belum ada daftar service.
                    </td>
                </tr>
            `;
            return;
        }

        tableBody.innerHTML = data.map((service, index) => `
            <tr>
                <td>${index + 1}</td>
                <td><strong>${escapeHTML(service.id)}</strong></td>
                <td>${escapeHTML(service.pelanggan?.nama_lengkap ?? '-')}</td>
                <td>${escapeHTML(service.kendaraan?.no_plat ?? '-')}</td>
                <td>${escapeHTML(service.keluhan_kendaraan)}</td>
                <td>${escapeHTML(formatTanggal(service.tanggal_servis))}</td>
                <td>
                    <div class="action-group">
                        <a
                            href="${EDIT_URL}/${encodeURIComponent(service.id)}/edit"
                            class="btn-edit"
                        >Edit</a>

                        <button
                            class="btn-delete"
                            onclick="deleteService(${Number(service.id)})"
                        >Hapus</button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    searchInput.addEventListener('input', function() {
        const keyword = this.value.toLowerCase();

        const filteredData = serviceData.filter(service => {
            return (
                String(service.id ?? '').toLowerCase().includes(keyword) ||
                String(service.pelanggan?.nama_lengkap ?? '').toLowerCase().includes(keyword) ||
                String(service.kendaraan?.no_plat ?? '').toLowerCase().includes(keyword) ||
                String(service.keluhan_kendaraan ?? '').toLowerCase().includes(keyword)
            );
        });

        renderTable(filteredData);
    });

    async function deleteService(id) {
        if (!confirm('Yakin ingin menghapus daftar service ini?')) {
            return;
        }

        try {
            const response = await fetch(`${API_URL}/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok || result.success === false) {
                throw new Error(result.message || 'Gagal menghapus daftar service.');
            }

            showMessage(result.message || 'Daftar service berhasil dihapus.');
            await loadService();

        } catch (error) {
            showMessage(error.message, 'error');
        }
    }

    loadService();
</script>

@endsection
