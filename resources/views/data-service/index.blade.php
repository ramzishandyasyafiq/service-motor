
@extends('layouts.app')

@section('title', 'Data Service')
@section('page-heading', 'Data Service')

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
        min-width: 1050px;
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

    .empty-message {
        text-align: center;
        padding: 35px;
        color: #94a3b8;
    }

    .total-data {
        color: #64748b;
        font-size: 13px;
    }

    .status-message {
        display: none;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 18px;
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
        <h1>Data Service</h1>
        <p>Kelola informasi pengerjaan service kendaraan pelanggan.</p>
    </div>

    <a href="{{ route('data-service.create') }}" class="btn-primary">
        + Tambah Data Service
    </a>
</div>

<div id="statusMessage" class="status-message"></div>

<div class="table-card">

    <div class="table-toolbar">
        <div>
            <strong>Daftar Data Service</strong>
            <p class="total-data" id="totalData">Memuat data...</p>
        </div>

        <input
            type="text"
            id="searchInput"
            class="search-input"
            placeholder="Cari mekanik atau pelanggan..."
        >
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>NO</th>
                    <th>ID SERVICE</th>
                    <th>PELANGGAN</th>
                    <th>NO. PLAT</th>
                    <th>KELUHAN</th>
                    <th>ESTIMASI SERVICE</th>
                    <th>MEKANIK</th>
                    <th>SPAREPART</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody id="serviceTable">
                <tr>
                    <td colspan="9" class="empty-message">
                        Sedang mengambil data...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    const API_URL = @json(url('/api/data-service'));
    const EDIT_URL = @json(url('/data-service'));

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

    function formatRupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(Number(value) || 0);
    }

    function showMessage(message, type = 'success') {
        statusMessage.textContent = message;
        statusMessage.className = 'status-message status-' + type;
        statusMessage.style.display = 'block';

        setTimeout(() => {
            statusMessage.style.display = 'none';
        }, 3500);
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
                throw new Error(result.message || 'Gagal mengambil data service.');
            }

            serviceData = Array.isArray(result.data) ? result.data : [];
            renderTable(serviceData);

        } catch (error) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="9" class="empty-message">
                        ${escapeHTML(error.message)}
                    </td>
                </tr>
            `;

            totalData.textContent = 'Data gagal dimuat';
        }
    }

    function renderTable(data) {
        totalData.textContent = `Total ${data.length} data service`;

        if (data.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="9" class="empty-message">
                        Belum ada data service.
                    </td>
                </tr>
            `;
            return;
        }

        tableBody.innerHTML = data.map((item, index) => {
            const daftar = item.daftar_service || {};

            return `
                <tr>
                    <td>${index + 1}</td>
                    <td><strong>${escapeHTML(item.id)}</strong></td>
                    <td>${escapeHTML(daftar.pelanggan?.nama_lengkap ?? '-')}</td>
                    <td>${escapeHTML(daftar.kendaraan?.no_plat ?? '-')}</td>
                    <td>${escapeHTML(item.keluhan ?? '-')}</td>
                    <td>${escapeHTML(formatRupiah(item.estimasi_service))}</td>
                    <td>${escapeHTML(item.nama_mekanik)}</td>
                    <td>${escapeHTML(item.sparepart_pengganti || '-')}</td>
                    <td>
                        <div class="action-group">
                            <a
                                href="${EDIT_URL}/${encodeURIComponent(item.id)}/edit"
                                class="btn-edit"
                            >Edit</a>

                            <button
                                class="btn-delete"
                                onclick="deleteService(${Number(item.id)})"
                            >Hapus</button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    searchInput.addEventListener('input', function() {
        const keyword = this.value.toLowerCase();

        const filteredData = serviceData.filter(item => {
            const pelanggan =
                item.daftar_service?.pelanggan?.nama_lengkap ?? '';

            const plat =
                item.daftar_service?.kendaraan?.no_plat ?? '';

            return (
                String(item.id ?? '').toLowerCase().includes(keyword) ||
                String(pelanggan).toLowerCase().includes(keyword) ||
                String(plat).toLowerCase().includes(keyword) ||
                String(item.nama_mekanik ?? '').toLowerCase().includes(keyword) ||
                String(item.keluhan ?? '').toLowerCase().includes(keyword)
            );
        });

        renderTable(filteredData);
    });

    async function deleteService(id) {
        if (!confirm('Yakin ingin menghapus data service ini?')) {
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
                throw new Error(result.message || 'Gagal menghapus data service.');
            }

            showMessage(result.message || 'Data service berhasil dihapus.');
            await loadService();

        } catch (error) {
            showMessage(error.message, 'error');
        }
    }

    loadService();
</script>

@endsection
