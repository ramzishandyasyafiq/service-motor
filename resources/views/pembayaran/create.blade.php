
@extends('layouts.app')

@section('title', 'Tambah Pembayaran')
@section('page-heading', 'Tambah Pembayaran')

@section('content')
<style>
    .form-card { background:white; padding:28px; border:1px solid #e8edf4; border-radius:12px; max-width:850px; }
    .form-card h1 { font-size:23px; margin-bottom:8px; }
    .muted { color:#8290a3; font-size:14px; margin-bottom:25px; }
    .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
    .form-group { margin-bottom:20px; }
    .form-group label { display:block; font-weight:600; font-size:14px; margin-bottom:9px; }
    .form-group input,.form-group select,.form-group textarea { width:100%; padding:12px; border:1px solid #dce3ed; border-radius:8px; font-size:14px; }
    .form-group input[readonly] { background:#f8fafc; color:#64748b; }
    .form-group textarea { min-height:100px; resize:vertical; }
    .radio-group { display:flex; gap:22px; padding:10px 0; }
    .radio-group label { font-weight:400; }
    .btn-save { background:#2563eb; color:white; border:0; padding:12px 20px; border-radius:8px; cursor:pointer; }
    .btn-back { background:#e2e8f0; color:#334155; padding:12px 20px; border-radius:8px; text-decoration:none; }
    .actions { display:flex; gap:10px; margin-top:10px; }
    .alert { display:none; background:#fee2e2; color:#991b1b; padding:12px; border-radius:8px; margin-bottom:18px; white-space:pre-line; }
    @media(max-width:600px) { .form-grid { grid-template-columns:1fr; gap:0; } }
</style>

<div class="form-card">
    <h1>Tambah Pembayaran</h1>
    <p class="muted">Masukkan informasi pembayaran service pelanggan.</p>

    <div id="alert" class="alert"></div>

    <form id="paymentForm">
        <div class="form-grid">
            <div class="form-group">
                <label>ID Data Service *</label>
                <select name="data_service_id" id="data_service_id" required>
                    <option value="">Pilih Data Service</option>
                </select>
            </div>

            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text" id="nama_pelanggan" readonly placeholder="Otomatis terisi">
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label>Nomor Plat</label>
                <input type="text" id="no_plat" readonly placeholder="Otomatis terisi">
            </div>

            <div class="form-group">
                <label>Jumlah Biaya Service (Rp) *</label>
                <input type="number" name="jumlah_biaya" min="0" step="0.01" placeholder="Contoh: 250000" required>
            </div>
        </div>

        <div class="form-group">
            <label>Jenis Pembayaran</label>
            <div class="radio-group">
                <label><input type="radio" name="jenis_pembayaran" value="Cash/Tunai"> Cash/Tunai</label>
                <label><input type="radio" name="jenis_pembayaran" value="Non Tunai"> Non Tunai</label>
            </div>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" placeholder="Masukkan keterangan pembayaran (opsional)"></textarea>
        </div>

        <div class="actions">
            <button type="submit" class="btn-save" id="saveButton">Simpan Pembayaran</button>
            <a href="{{ route('pembayaran.index') }}" class="btn-back">Kembali</a>
        </div>
    </form>
</div>

<script>
const PAYMENT_API = @json(url('/api/pembayaran-service'));
const SERVICE_API = @json(url('/api/data-service'));

const select = document.getElementById('data_service_id');
const form = document.getElementById('paymentForm');
const alertBox = document.getElementById('alert');

let availableServices = [];

function showError(message) {
    alertBox.textContent = message;
    alertBox.style.display = 'block';
}

async function loadServices() {
    try {
        const [serviceResponse, paymentResponse] = await Promise.all([
            fetch(SERVICE_API, { headers: { 'Accept': 'application/json' } }),
            fetch(PAYMENT_API, { headers: { 'Accept': 'application/json' } })
        ]);

        const [serviceResult, paymentResult] = await Promise.all([
            serviceResponse.json(), paymentResponse.json()
        ]);

        if (!serviceResponse.ok || !paymentResponse.ok ||
            serviceResult.success === false || paymentResult.success === false) {
            throw new Error('Gagal mengambil data service atau pembayaran.');
        }

        const paidIds = (paymentResult.data || []).map(
            item => String(item.data_service_id)
        );

        availableServices = (serviceResult.data || []).filter(
            item => !paidIds.includes(String(item.id))
        );

        availableServices.forEach(item => {
            const daftar = item.daftar_service;
            const option = document.createElement('option');

            option.value = item.id;
            option.textContent =
                `ID ${item.id} - ${daftar?.pelanggan?.nama_lengkap || 'Pelanggan'} - ${daftar?.kendaraan?.no_plat || 'Kendaraan'}`;

            select.appendChild(option);
        });

        if (!availableServices.length) {
            showError('Belum ada Data Service yang belum memiliki pembayaran.');
        }
    } catch (error) {
        showError(error.message);
    }
}

select.addEventListener('change', function() {
    const item = availableServices.find(
        service => String(service.id) === this.value
    );

    const daftar = item?.daftar_service;

    document.getElementById('nama_pelanggan').value =
        daftar?.pelanggan?.nama_lengkap || '';

    document.getElementById('no_plat').value =
        daftar?.kendaraan?.no_plat || '';
});

form.addEventListener('submit', async function(event) {
    event.preventDefault();

    const formData = new FormData(form);
    const data = {
        data_service_id: Number(formData.get('data_service_id')),
        jumlah_biaya: Number(formData.get('jumlah_biaya')),
        jenis_pembayaran: formData.get('jenis_pembayaran') || null,
        keterangan: formData.get('keterangan') || null
    };

    const button = document.getElementById('saveButton');
    button.disabled = true;
    button.textContent = 'Menyimpan...';

    try {
        const response = await fetch(PAYMENT_API, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!response.ok || result.success === false) {
            const errors = result.errors
                ? Object.values(result.errors).flat().join('\n')
                : result.message;

            throw new Error(errors || 'Gagal menyimpan pembayaran.');
        }

        alert(result.message || 'Pembayaran berhasil ditambahkan!');
        window.location.href = @json(route('pembayaran.index'));

    } catch (error) {
        showError(error.message);
    } finally {
        button.disabled = false;
        button.textContent = 'Simpan Pembayaran';
    }
});

loadServices();
</script>
@endsection
