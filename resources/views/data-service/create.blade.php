
@extends('layouts.app')

@section('title', 'Tambah Data Service')
@section('page-heading', 'Tambah Data Service')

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

    <h1 class="form-title">Tambah Data Service</h1>

    <p class="form-description">
        Masukkan informasi pengerjaan service kendaraan pelanggan.
    </p>

    <div id="alertMessage" class="alert alert-error"></div>

    <div id="loadingMessage" class="loading">
        Mengambil data daftar service...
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
                <input type="text" id="nama_pelanggan" readonly
                    placeholder="Otomatis terisi">
            </div>

        </div>

        <div class="form-group">
            <label>Keluhan Kendaraan</label>
            <textarea id="keluhan" readonly
                placeholder="Keluhan otomatis terisi berdasarkan ID Service"></textarea>
        </div>

        <div class="form-grid">

            <div class="form-group">
                <label>Estimasi Service (Rp) *</label>
                <input
                    type="number"
                    name="estimasi_service"
                    min="0"
                    step="0.01"
                    placeholder="Contoh: 250000"
                    required
                >
            </div>

            <div class="form-group">
                <label>Nama Mekanik *</label>
                <input
                    type="text"
                    name="nama_mekanik"
                    placeholder="Masukkan nama mekanik"
                    required
                >
            </div>

        </div>

        <div class="form-group">
            <label>Sparepart Pengganti</label>
            <textarea
                name="sparepart_pengganti"
                placeholder="Contoh: Busi dan Oli Mesin"
            ></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save" id="saveButton">
                Simpan Data Service
            </button>

            <a href="{{ route('data-service.index') }}" class="btn-back">
                Kembali
            </a>
        </div>

    </form>
</div>

<script>
    const DAFTAR_API = @json(url('/api/daftar-service'));
    const DATA_SERVICE_API = @json(url('/api/data-service'));

    const form = document.getElementById('serviceForm');
    const alertMessage = document.getElementById('alertMessage');
    const loadingMessage = document.getElementById('loadingMessage');
    const saveButton = document.getElementById('saveButton');

    const daftarSelect = document.getElementById('daftar_service_id');
    const namaPelanggan = document.getElementById('nama_pelanggan');
    const keluhan = document.getElementById('keluhan');

    let daftarData = [];

    function showError(message) {
        alertMessage.textContent = message;
        alertMessage.style.display = 'block';
    }

    async function loadDaftarService() {
        try {
            const [daftarResponse, serviceResponse] = await Promise.all([
                fetch(DAFTAR_API, {
                    headers: { 'Accept': 'application/json' }
                }),
                fetch(DATA_SERVICE_API, {
                    headers: { 'Accept': 'application/json' }
                })
            ]);

            const daftarResult = await daftarResponse.json();
            const serviceResult = await serviceResponse.json();

            if (!daftarResponse.ok || daftarResult.success === false) {
                throw new Error('Gagal mengambil daftar service.');
            }

            if (!serviceResponse.ok || serviceResult.success === false) {
                throw new Error('Gagal memeriksa data service.');
            }

            const existingIds = (serviceResult.data || []).map(
                item => String(item.daftar_service_id)
            );

            daftarData = (daftarResult.data || []).filter(
                item => !existingIds.includes(String(item.id))
            );

            daftarData.forEach(item => {
                const option = document.createElement('option');

                option.value = item.id;
                option.textContent =
                    `ID ${item.id} - ${item.pelanggan?.nama_lengkap ?? 'Pelanggan'} - ${item.kendaraan?.no_plat ?? 'Kendaraan'}`;

                daftarSelect.appendChild(option);
            });

            loadingMessage.style.display = 'none';
            form.style.display = 'block';

            if (daftarData.length === 0) {
                showError('Belum ada daftar service yang belum memiliki data service.');
                saveButton.disabled = true;
            }

        } catch (error) {
            loadingMessage.style.display = 'none';
            showError(error.message);
        }
    }

    daftarSelect.addEventListener('change', function() {
        const item = daftarData.find(
            data => String(data.id) === this.value
        );

        namaPelanggan.value =
            item?.pelanggan?.nama_lengkap ?? '';

        keluhan.value =
            item?.keluhan_kendaraan ?? '';
    });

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
            const response = await fetch(DATA_SERVICE_API, {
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

                throw new Error(errors || 'Gagal menyimpan data service.');
            }

            alert(result.message || 'Data service berhasil ditambahkan!');

            window.location.href = @json(route('data-service.index'));

        } catch (error) {
            showError(error.message);
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'Simpan Data Service';
        }
    });

    loadDaftarService();
</script>

@endsection
