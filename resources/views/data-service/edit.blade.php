
@extends('layouts.app')

@section('title', 'Edit Data Service')
@section('page-heading', 'Edit Data Service')

@section('content')

<style>
    .form-card {
        background: white;
        padding: 28px;
        border-radius: 12px;
        border: 1px solid #e8edf4;
        max-width: 850px;
    }

    .form-title {
        font-size: 23px;
        margin-bottom: 8px;
    }

    .form-description {
        color: #8290a3;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        outline: none;
        font-size: 14px;
        background: white;
    }

    .form-group input[readonly],
    .form-group textarea[readonly] {
        background: #f8fafc;
        color: #64748b;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }

    .btn-save {
        background: #2563eb;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        cursor: pointer;
    }

    .btn-back {
        background: #e2e8f0;
        color: #334155;
        padding: 12px 20px;
        border-radius: 8px;
        text-decoration: none;
    }

    .alert {
        display: none;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
        white-space: pre-line;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
    }

    .loading {
        color: #64748b;
        padding: 10px 0;
    }

    @media(max-width: 600px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }
</style>

<div class="form-card">

    <h1 class="form-title">Edit Data Service</h1>

    <p class="form-description">
        Perbarui informasi pengerjaan service kendaraan pelanggan.
    </p>

    <div id="alertMessage" class="alert alert-error"></div>

    <div id="loadingMessage" class="loading">
        Mengambil data service...
    </div>

    <form id="serviceForm" style="display:none;">

        <div class="form-grid">

            <div class="form-group">
                <label>ID Daftar Service *</label>
                <select name="daftar_service_id" id="daftar_service_id" required>
                    <option value="">Pilih ID Daftar Service</option>
                </select>
            </div>

            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text" id="nama_pelanggan" readonly>
            </div>

        </div>

        <div class="form-group">
            <label>Keluhan Kendaraan</label>
            <textarea id="keluhan" readonly></textarea>
        </div>

        <div class="form-grid">

            <div class="form-group">
                <label>Estimasi Service (Rp) *</label>
                <input
                    type="number"
                    name="estimasi_service"
                    min="0"
                    step="0.01"
                    required
                >
            </div>

            <div class="form-group">
                <label>Nama Mekanik *</label>
                <input type="text" name="nama_mekanik" required>
            </div>

        </div>

        <div class="form-group">
            <label>Sparepart Pengganti</label>
            <textarea name="sparepart_pengganti"></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save" id="saveButton">
                Simpan Perubahan
            </button>

            <a href="{{ route('data-service.index') }}" class="btn-back">
                Kembali
            </a>
        </div>

    </form>
</div>

<script>
    const ID = @json($id);

    const SERVICE_API = @json(url('/api/data-service'));
    const DAFTAR_API = @json(url('/api/daftar-service'));

    const form = document.getElementById('serviceForm');
    const alertMessage = document.getElementById('alertMessage');
    const loadingMessage = document.getElementById('loadingMessage');
    const saveButton = document.getElementById('saveButton');

    const daftarSelect = document.getElementById('daftar_service_id');
    const namaPelanggan = document.getElementById('nama_pelanggan');
    const keluhan = document.getElementById('keluhan');

    let daftarData = [];
    let currentService = null;

    function showError(message) {
        alertMessage.textContent = message;
        alertMessage.style.display = 'block';
    }

    async function loadData() {
        try {
            const [serviceResponse, daftarResponse] = await Promise.all([
                fetch(`${SERVICE_API}/${ID}`, {
                    headers: { 'Accept': 'application/json' }
                }),
                fetch(DAFTAR_API, {
                    headers: { 'Accept': 'application/json' }
                })
            ]);

            const [serviceResult, daftarResult] = await Promise.all([
                serviceResponse.json(),
                daftarResponse.json()
            ]);

            if (!serviceResponse.ok || !daftarResponse.ok ||
                serviceResult.success === false ||
                daftarResult.success === false) {
                throw new Error('Gagal mengambil data service.');
            }

            currentService = serviceResult.data;
            daftarData = daftarResult.data || [];

            daftarData.forEach(item => {
                const option = document.createElement('option');

                option.value = item.id;
                option.textContent =
                    `ID ${item.id} - ${item.pelanggan?.nama_lengkap ?? 'Pelanggan'} - ${item.kendaraan?.no_plat ?? 'Kendaraan'}`;

                daftarSelect.appendChild(option);
            });

            daftarSelect.value = currentService.daftar_service_id;

            form.estimasi_service.value =
                currentService.estimasi_service ?? '';

            form.nama_mekanik.value =
                currentService.nama_mekanik ?? '';

            form.sparepart_pengganti.value =
                currentService.sparepart_pengganti ?? '';

            updateDaftarService();

            loadingMessage.style.display = 'none';
            form.style.display = 'block';

        } catch (error) {
            loadingMessage.style.display = 'none';
            showError(error.message);
        }
    }

    function updateDaftarService() {
        const item = daftarData.find(
            data => String(data.id) === daftarSelect.value
        );

        namaPelanggan.value =
            item?.pelanggan?.nama_lengkap ?? '';

        keluhan.value =
            item?.keluhan_kendaraan ?? '';
    }

    daftarSelect.addEventListener('change', updateDaftarService);

    form.addEventListener('submit', async function(event) {
        event.preventDefault();

        const formData = new FormData(form);

        const data = {
            daftar_service_id: Number(formData.get('daftar_service_id')),
            estimasi_service: Number(formData.get('estimasi_service')),
            nama_mekanik: formData.get('nama_mekanik'),
            sparepart_pengganti: formData.get('sparepart_pengganti') || null
        };

        saveButton.disabled = true;
        saveButton.textContent = 'Menyimpan...';

        try {
            const response = await fetch(`${SERVICE_API}/${ID}`, {
                method: 'PUT',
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

                throw new Error(errors || 'Gagal memperbarui data service.');
            }

            alert(result.message || 'Data service berhasil diperbarui!');

            window.location.href = @json(route('data-service.index'));

        } catch (error) {
            showError(error.message);
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'Simpan Perubahan';
        }
    });

    loadData();
</script>

@endsection
