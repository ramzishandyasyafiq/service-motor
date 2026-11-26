
@extends('layouts.app')

@section('title', 'Data Kendaraan')
@section('page-heading', 'Data Kendaraan')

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
        min-width: 950px;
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

    .badge-type {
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
        <h1>Data Kendaraan</h1>
        <p>Kelola informasi kendaraan pelanggan.</p>
    </div>

    <a href="{{ route('kendaraan.create') }}" class="btn-primary">
        + Tambah Kendaraan
    </a>
</div>

<div id="statusMessage" class="status-message"></div>

<div class="table-card">

    <div class="table-toolbar">
        <div>
            <strong>Daftar Kendaraan</strong>
            <p class="total-data" id="totalData">Memuat data...</p>
        </div>

        <input
            type="text"
            id="searchInput"
            class="search-input"
            placeholder="Cari plat atau nama pemilik..."
        >
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>NO</th>
                    <th>NO. PLAT</th>
                    <th>JENIS KENDARAAN</th>
                    <th>NO. STNK</th>
                    <th>TAHUN</th>
                    <th>NAMA PEMILIK</th>
                    <th>WARNA</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody id="kendaraanTable">
                <tr>
                    <td colspan="8" class="empty-message">
                        Sedang mengambil data kendaraan...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

<script>
    const API_URL = @json(url('/api/kendaraan'));
    const EDIT_URL = @json(url('/kendaraan'));

    let kendaraanData = [];

    const tableBody = document.getElementById('kendaraanTable');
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

    async function loadKendaraan() {
        try {
            const response = await fetch(API_URL, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok || result.success === false) {
                throw new Error(result.message || 'Gagal mengambil data kendaraan.');
            }

            kendaraanData = Array.isArray(result.data) ? result.data : [];

            renderTable(kendaraanData);

        } catch (error) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="8" class="empty-message">
                        ${escapeHTML(error.message)}
                    </td>
                </tr>
            `;

            totalData.textContent = 'Data gagal dimuat';
        }
    }

    function renderTable(data) {
        totalData.textContent = `Total ${data.length} kendaraan`;

        if (data.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="8" class="empty-message">
                        Belum ada data kendaraan.
                    </td>
                </tr>
            `;
            return;
        }

        tableBody.innerHTML = data.map((kendaraan, index) => `
            <tr>
                <td>${index + 1}</td>
                <td><strong>${escapeHTML(kendaraan.no_plat)}</strong></td>
                <td>
                    <span class="badge-type">
                        ${escapeHTML(kendaraan.jenis_kendaraan)}
                    </span>
                </td>
                <td>${escapeHTML(kendaraan.no_stnk)}</td>
                <td>${escapeHTML(kendaraan.tahun_pembuatan)}</td>
                <td>${escapeHTML(kendaraan.nama_pemilik)}</td>
                <td>${escapeHTML(kendaraan.warna)}</td>
                <td>
                    <div class="action-group">
                        <a
                            href="${EDIT_URL}/${encodeURIComponent(kendaraan.id)}/edit"
                            class="btn-edit"
                        >Edit</a>

                        <button
                            class="btn-delete"
                            onclick="deleteKendaraan(${Number(kendaraan.id)})"
                        >Hapus</button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();

        const filteredData = kendaraanData.filter(kendaraan => {
            return (
                String(kendaraan.no_plat ?? '').toLowerCase().includes(keyword) ||
                String(kendaraan.nama_pemilik ?? '').toLowerCase().includes(keyword)
            );
        });

        renderTable(filteredData);
    });

    async function deleteKendaraan(id) {
        if (!confirm('Yakin ingin menghapus kendaraan ini?')) {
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
                throw new Error(result.message || 'Gagal menghapus kendaraan.');
            }

            showMessage(result.message || 'Kendaraan berhasil dihapus.');
            await loadKendaraan();

        } catch (error) {
            showMessage(error.message, 'error');
        }
    }

    loadKendaraan();
</script>

@endsection
