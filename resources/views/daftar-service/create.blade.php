
@extends('layouts.app')

@section('title', 'Tambah Daftar Service')
@section('page-heading', 'Tambah Daftar Service')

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

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #2563eb;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .form-group input[readonly] {
        background: #f8fafc;
        color: #64748b;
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
        font-size: 13px;
    }

    @media(max-width: 600px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }
</style>

<div class="form-card">

    <h1 class="form-title">Tambah Daftar Service</h1>

    <p class="form-description">
        Masukkan informasi pendaftaran service kendaraan pelanggan.
    </p>

    <div id="alertMessage" class="alert alert-error"></div>

    <div id="loadingMessage" class="loading">
        Mengambil data pelanggan dan kendaraan...
    </div>

    <form id="serviceForm" style="display:none;">

        <div class="form-grid">

            <div class="form-group">
                <label>ID Pelanggan *</label>
                <select name="pelanggan_id" id="pelanggan_id" required>
                    <option value="">Pilih pelanggan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input
                    type="text"
                    id="nama_pelanggan"
                    placeholder="Otomatis terisi"
                    readonly
                >
            </div>

            <div class="form-group">
                <label>Nomor Plat Kendaraan *</label>
                <select name="kendaraan_id" id="kendaraan_id" required>
                    <option value="">Pilih kendaraan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Nama Pemilik Kendaraan</label>
                <input
                    type="text"
                    id="nama_pemilik"
                    placeholder="Otomatis terisi"
                    readonly
                >
            </div>

        </div>

        <div class="form-group">
            <label>Keluhan Kendaraan *</label>
            <textarea
                name="keluhan_kendaraan"
                placeholder="Contoh: Mesin sulit dihidupkan"
                required
            ></textarea>
        </div>

        <div class="form-group">
            <label>Tanggal Service *</label>
            <input
                type="date"
                name="tanggal_servis"
                required
            >
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save" id="saveButton">
                Simpan Daftar Service
            </button>

            <a href="{{ route('daftar-service.index') }}" class="btn-back">
                Kembali
            </a>
        </div>

    </form>
</div>

<script>
    const PELANGGAN_API = @json(url('/api/pelanggan'));
    const KENDARAAN_API = @json(url('/api/kendaraan'));
    const SERVICE_API = @json(url('/api/daftar-service'));

    const form = document.getElementById('serviceForm');
    const alertMessage = document.getElementById('alertMessage');
    const loadingMessage = document.getElementById('loadingMessage');
    const saveButton = document.getElementById('saveButton');

    const pelangganSelect = document.getElementById('pelanggan_id');
    const kendaraanSelect = document.getElementById('kendaraan_id');

    const namaPelanggan = document.getElementById('nama_pelanggan');
    const namaPemilik = document.getElementById('nama_pemilik');

    let pelangganData = [];
    let kendaraanData = [];

    function showError(message) {
        alertMessage.textContent = message;
        alertMessage.style.display = 'block';
    }

    async function loadOptions() {
        try {
            const [pelangganResponse, kendaraanResponse] = await Promise.all([
                fetch(PELANGGAN_API, {
                    headers: { 'Accept': 'application/json' }
                }),
                fetch(KENDARAAN_API, {
                    headers: { 'Accept': 'application/json' }
                })
            ]);

            const pelangganResult = await pelangganResponse.json();
            const kendaraanResult = await kendaraanResponse.json();

            if (!pelangganResponse.ok || pelangganResult.success === false) {
                throw new Error('Gagal mengambil data pelanggan.');
            }

            if (!kendaraanResponse.ok || kendaraanResult.success === false) {
                throw new Error('Gagal mengambil data kendaraan.');
            }

            pelangganData = pelangganResult.data || [];
            kendaraanData = kendaraanResult.data || [];

            pelangganData.forEach(pelanggan => {
                const option = document.createElement('option');
                option.value = pelanggan.id;
                option.textContent =
                    `ID ${pelanggan.id} - ${pelanggan.nama_lengkap}`;

                pelangganSelect.appendChild(option);
            });

            kendaraanData.forEach(kendaraan => {
                const option = document.createElement('option');
                option.value = kendaraan.id;
                option.textContent =
                    `${kendaraan.no_plat} - ${kendaraan.nama_pemilik}`;

                kendaraanSelect.appendChild(option);
            });

            loadingMessage.style.display = 'none';
            form.style.display = 'block';

        } catch (error) {
            loadingMessage.style.display = 'none';
            showError(error.message);
        }
    }

    pelangganSelect.addEventListener('change', function() {
        const pelanggan = pelangganData.find(
            item => String(item.id) === this.value
        );

        namaPelanggan.value = pelanggan
            ? pelanggan.nama_lengkap
            : '';
    });

    kendaraanSelect.addEventListener('change', function() {
        const kendaraan = kendaraanData.find(
            item => String(item.id) === this.value
        );

        namaPemilik.value = kendaraan
            ? kendaraan.nama_pemilik
            : '';
    });

    form.addEventListener('submit', async function(event) {
        event.preventDefault();

        const formData = new FormData(form);

        const data = {
            pelanggan_id: Number(formData.get('pelanggan_id')),
            kendaraan_id: Number(formData.get('kendaraan_id')),
            keluhan_kendaraan: formData.get('keluhan_kendaraan'),
            tanggal_servis: formData.get('tanggal_servis')
        };

        saveButton.disabled = true;
        saveButton.textContent = 'Menyimpan...';

        try {
            const response = await fetch(SERVICE_API, {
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

                throw new Error(errors || 'Gagal menyimpan daftar service.');
            }

            alert(result.message || 'Daftar service berhasil ditambahkan!');

            window.location.href = @json(route('daftar-service.index'));

        } catch (error) {
            showError(error.message);
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'Simpan Daftar Service';
        }
    });

    loadOptions();
</script>

@endsection
