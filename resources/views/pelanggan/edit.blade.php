
@extends('layouts.app')

@section('title', 'Edit Pelanggan')
@section('page-heading', 'Edit Pelanggan')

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
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        outline: none;
        font-size: 14px;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #2563eb;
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

    <h1 class="form-title">Edit Pelanggan</h1>

    <p class="form-description">
        Perbarui informasi pelanggan yang tersimpan di sistem.
    </p>

    <div id="alertMessage" class="alert alert-error"></div>

    <div id="loadingMessage" class="loading">
        Mengambil data pelanggan...
    </div>

    <form id="pelangganForm" style="display:none;">

        <div class="form-grid">

            <div class="form-group">
                <label>Nama Lengkap *</label>
                <input type="text" name="nama_lengkap" required>
            </div>

            <div class="form-group">
                <label>Nomor HP *</label>
                <input type="tel" name="no_hp" required>
            </div>

        </div>

        <div class="form-group">
            <label>Alamat *</label>
            <textarea name="alamat" required></textarea>
        </div>

        <div class="form-group">
            <label>Pekerjaan *</label>
            <input type="text" name="pekerjaan" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save" id="saveButton">
                Simpan Perubahan
            </button>

            <a href="{{ route('pelanggan.index') }}" class="btn-back">
                Kembali
            </a>
        </div>

    </form>
</div>

<script>
    const ID = @json($id);
    const API_URL = @json(url('/api/pelanggan'));

    const form = document.getElementById('pelangganForm');
    const alertMessage = document.getElementById('alertMessage');
    const loadingMessage = document.getElementById('loadingMessage');
    const saveButton = document.getElementById('saveButton');

    function showError(message) {
        alertMessage.textContent = message;
        alertMessage.style.display = 'block';
    }

    async function loadPelanggan() {
        try {
            const response = await fetch(`${API_URL}/${ID}`, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok || result.success === false) {
                throw new Error(result.message || 'Data pelanggan gagal dimuat.');
            }

            const pelanggan = result.data;

            form.nama_lengkap.value = pelanggan.nama_lengkap ?? '';
            form.no_hp.value = pelanggan.no_hp ?? '';
            form.alamat.value = pelanggan.alamat ?? '';
            form.pekerjaan.value = pelanggan.pekerjaan ?? '';

            loadingMessage.style.display = 'none';
            form.style.display = 'block';

        } catch (error) {
            loadingMessage.style.display = 'none';
            showError(error.message);
        }
    }

    form.addEventListener('submit', async function(event) {
        event.preventDefault();

        const data = {
            nama_lengkap: form.nama_lengkap.value,
            no_hp: form.no_hp.value,
            alamat: form.alamat.value,
            pekerjaan: form.pekerjaan.value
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

                throw new Error(errors || 'Gagal memperbarui pelanggan.');
            }

            alert(result.message || 'Pelanggan berhasil diperbarui!');

            window.location.href = @json(route('pelanggan.index'));

        } catch (error) {
            showError(error.message);
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'Simpan Perubahan';
        }
    });

    loadPelanggan();
</script>

@endsection
