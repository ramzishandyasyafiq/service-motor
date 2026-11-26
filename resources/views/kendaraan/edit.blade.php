
@extends('layouts.app')

@section('title', 'Edit Kendaraan')
@section('page-heading', 'Edit Kendaraan')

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

    .form-group input {
        width: 100%;
        padding: 12px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        outline: none;
        font-size: 14px;
    }

    .form-group input:focus {
        border-color: #2563eb;
    }

    .radio-group {
        display: flex;
        gap: 20px;
        margin-top: 12px;
    }

    .radio-option {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }

    .radio-option input {
        width: auto;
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
        padding: 20px 0;
    }

    @media(max-width: 600px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }
</style>

<div class="form-card">

    <h1 class="form-title">Edit Kendaraan</h1>

    <p class="form-description">
        Perbarui informasi kendaraan pelanggan.
    </p>

    <div id="alertMessage" class="alert alert-error"></div>

    <div id="loadingMessage" class="loading">
        Mengambil data kendaraan...
    </div>

    <form id="kendaraanForm" style="display:none;">

        <div class="form-grid">

            <div class="form-group">
                <label>Nomor Plat *</label>
                <input type="text" name="no_plat" required>
            </div>

            <div class="form-group">
                <label>Nomor STNK *</label>
                <input type="text" name="no_stnk" required>
            </div>

            <div class="form-group">
                <label>Tahun Pembuatan *</label>
                <input type="number" name="tahun_pembuatan"
                    min="1900" max="{{ date('Y') + 1 }}" required>
            </div>

            <div class="form-group">
                <label>Nama Pemilik *</label>
                <input type="text" name="nama_pemilik" required>
            </div>

            <div class="form-group">
                <label>Warna Kendaraan *</label>
                <input type="text" name="warna" required>
            </div>

        </div>

        <div class="form-group">
            <label>Jenis Kendaraan *</label>

            <div class="radio-group">
                <label class="radio-option">
                    <input type="radio" name="jenis_kendaraan"
                        value="Matic" required>
                    Matic
                </label>

                <label class="radio-option">
                    <input type="radio" name="jenis_kendaraan"
                        value="Manual Transmisi" required>
                    Manual Transmisi
                </label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save" id="saveButton">
                Simpan Perubahan
            </button>

            <a href="{{ route('kendaraan.index') }}" class="btn-back">
                Kembali
            </a>
        </div>

    </form>
</div>

<script>
    const ID = @json($id);
    const API_URL = @json(url('/api/kendaraan'));

    const form = document.getElementById('kendaraanForm');
    const alertMessage = document.getElementById('alertMessage');
    const loadingMessage = document.getElementById('loadingMessage');
    const saveButton = document.getElementById('saveButton');

    function showError(message) {
        alertMessage.textContent = message;
        alertMessage.style.display = 'block';
    }

    async function loadKendaraan() {
        try {
            const response = await fetch(`${API_URL}/${ID}`, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok || result.success === false) {
                throw new Error(result.message || 'Data kendaraan gagal dimuat.');
            }

            const kendaraan = result.data;

            form.no_plat.value = kendaraan.no_plat ?? '';
            form.no_stnk.value = kendaraan.no_stnk ?? '';
            form.tahun_pembuatan.value = kendaraan.tahun_pembuatan ?? '';
            form.nama_pemilik.value = kendaraan.nama_pemilik ?? '';
            form.warna.value = kendaraan.warna ?? '';

            const selectedRadio = form.querySelector(
                `input[name="jenis_kendaraan"][value="${kendaraan.jenis_kendaraan}"]`
            );

            if (selectedRadio) {
                selectedRadio.checked = true;
            }

            loadingMessage.style.display = 'none';
            form.style.display = 'block';

        } catch (error) {
            loadingMessage.style.display = 'none';
            showError(error.message);
        }
    }

    form.addEventListener('submit', async function(event) {
        event.preventDefault();

        const formData = new FormData(form);

        const data = {
            no_plat: formData.get('no_plat'),
            jenis_kendaraan: formData.get('jenis_kendaraan'),
            no_stnk: formData.get('no_stnk'),
            tahun_pembuatan: Number(formData.get('tahun_pembuatan')),
            nama_pemilik: formData.get('nama_pemilik'),
            warna: formData.get('warna')
        };

        saveButton.disabled = true;
        saveButton.textContent = 'Menyimpan...';

        try {
            const response = await fetch(`${API_URL}/${ID}`, {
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

                throw new Error(errors || 'Gagal memperbarui kendaraan.');
            }

            alert(result.message || 'Kendaraan berhasil diperbarui!');

            window.location.href = @json(route('kendaraan.index'));

        } catch (error) {
            showError(error.message);
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'Simpan Perubahan';
        }
    });

    loadKendaraan();
</script>

@endsection
