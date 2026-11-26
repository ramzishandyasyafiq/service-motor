
@extends('layouts.app')

@section('title', 'Pembayaran Service')
@section('page-heading', 'Pembayaran Service')

@section('content')
<style>
    .page-heading { display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; gap:15px; }
    .page-heading h1 { font-size:25px; margin:0 0 7px; }
    .muted { color:#8290a3; font-size:14px; }
    .btn-primary { background:#2563eb; color:white; padding:12px 18px; border-radius:8px; text-decoration:none; border:0; cursor:pointer; }
    .table-card { background:white; padding:22px; border:1px solid #e8edf4; border-radius:12px; }
    .table-tools { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; gap:15px; }
    .table-tools input { padding:11px 14px; border:1px solid #dce3ed; border-radius:8px; width:280px; }
    .table-wrap { overflow-x:auto; }
    table { width:100%; border-collapse:collapse; white-space:nowrap; }
    th { background:#f8fafc; color:#64748b; text-align:left; padding:15px 12px; font-size:12px; }
    td { padding:15px 12px; border-bottom:1px solid #e8edf4; font-size:13px; }
    .btn-edit,.btn-delete { padding:8px 12px; border:0; border-radius:6px; cursor:pointer; text-decoration:none; font-size:12px; }
    .btn-edit { background:#dbeafe; color:#2563eb; }
    .btn-delete { background:#fee2e2; color:#dc2626; }
    .empty { text-align:center; padding:25px; color:#8290a3; }
    @media(max-width:600px) { .page-heading,.table-tools { align-items:flex-start; flex-direction:column; } .table-tools input { width:100%; } }
</style>

<div class="page-heading">
    <div>
        <h1>Pembayaran Service</h1>
        <div class="muted">Kelola transaksi pembayaran service kendaraan.</div>
    </div>
    <a href="{{ route('pembayaran.create') }}" class="btn-primary">+ Tambah Pembayaran</a>
</div>

<div class="table-card">
    <div class="table-tools">
        <div>
            <strong>Daftar Pembayaran</strong>
            <div class="muted" id="totalData">Memuat data...</div>
        </div>
        <input type="text" id="search" placeholder="Cari pelanggan atau nomor plat...">
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NO</th>
                    <th>ID PEMBAYARAN</th>
                    <th>PELANGGAN</th>
                    <th>NO. PLAT</th>
                    <th>JUMLAH BIAYA</th>
                    <th>METODE</th>
                    <th>KETERANGAN</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody id="paymentTable">
                <tr><td colspan="8" class="empty">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<script>
const API = @json(url('/api/pembayaran-service'));
const table = document.getElementById('paymentTable');
let payments = [];

function rupiah(value) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(value || 0);
}

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&':'&amp;', '<':'&lt;', '>':'&gt;',
        '"':'&quot;', "'":'&#039;'
    })[char]);
}

function renderPayments(data) {
    document.getElementById('totalData').textContent =
        `Total ${data.length} pembayaran`;

    if (!data.length) {
        table.innerHTML = '<tr><td colspan="8" class="empty">Belum ada data pembayaran.</td></tr>';
        return;
    }

    table.innerHTML = data.map((item, index) => {
        const daftar = item.data_service?.daftar_service;
        const pelanggan = daftar?.pelanggan;
        const kendaraan = daftar?.kendaraan;

        return `
        <tr>
            <td>${index + 1}</td>
            <td><strong>${item.id}</strong></td>
            <td>${escapeHTML(pelanggan?.nama_lengkap || '-')}</td>
            <td>${escapeHTML(kendaraan?.no_plat || '-')}</td>
            <td>${rupiah(item.jumlah_biaya)}</td>
            <td>${escapeHTML(item.jenis_pembayaran || '-')}</td>
            <td>${escapeHTML(item.keterangan || '-')}</td>
            <td>
                <a class="btn-edit" href="/pembayaran/${item.id}/edit">Edit</a>
                <button class="btn-delete" onclick="deletePayment(${item.id})">Hapus</button>
            </td>
        </tr>`;
    }).join('');
}

async function loadPayments() {
    try {
        const response = await fetch(API, {
            headers: { 'Accept': 'application/json' }
        });
        const result = await response.json();

        if (!response.ok || result.success === false) {
            throw new Error(result.message || 'Gagal mengambil pembayaran.');
        }

        payments = result.data || [];
        renderPayments(payments);
    } catch (error) {
        table.innerHTML = `<tr><td colspan="8" class="empty">${escapeHTML(error.message)}</td></tr>`;
    }
}

document.getElementById('search').addEventListener('input', function() {
    const keyword = this.value.toLowerCase();

    const filtered = payments.filter(item => {
        const daftar = item.data_service?.daftar_service;
        const nama = daftar?.pelanggan?.nama_lengkap || '';
        const plat = daftar?.kendaraan?.no_plat || '';

        return nama.toLowerCase().includes(keyword) ||
               plat.toLowerCase().includes(keyword);
    });

    renderPayments(filtered);
});

async function deletePayment(id) {
    if (!confirm('Yakin ingin menghapus pembayaran ini?')) return;

    try {
        const response = await fetch(`${API}/${id}`, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json' }
        });

        const result = await response.json();

        if (!response.ok || result.success === false) {
            throw new Error(result.message || 'Gagal menghapus pembayaran.');
        }

        alert(result.message);
        loadPayments();
    } catch (error) {
        alert(error.message);
    }
}

loadPayments();
</script>
@endsection
