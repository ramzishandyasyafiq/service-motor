
@extends('layouts.app')

@section('title', 'Tambah Pelanggan')
@section('page-heading', 'Tambah Pelanggan')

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

    .error-message {
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .alert {
        display: none;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
    }

    @media(max-width: 600px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }
</style>

<div class="form-card">

    <h1 class="form-title">Tambah Pelanggan</h1>

    <p class="form-description">
        Masukkan informasi pelanggan baru ke dalam sistem.
    </p>

    <div id="alertMessage" class="alert alert-error"></div>

    <form id="pelangganForm">

        <div class="form-grid">

            <div class="form-group">
                <label>Nama Lengkap *</label>
                <input
                    type="text"
                    name="nama_lengkap"
                    placeholder="Masukkan nama lengkap"
                    required
                >
            </div>

            <div class="form-group">
                <label>Nomor HP *</label>
                <input
                    type="tel"
                    name="no_hp"
                    placeholder="Contoh: 081234567890"
                    required
                >
            </div>

        </div>

        <div class="form-group">
            <label>Alamat *</label>
            <textarea
                name="alamat"
                placeholder="Masukkan alamat pelanggan"
                required
            ></textarea>
        </div>

        <div class="form-group">
            <label>Pekerjaan *</label>
            <input
                type="text"
                name="pekerjaan"
                placeholder="Masukkan pekerjaan"
                required
            >
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save" id="saveButton">
                Simpan Pelanggan
            </button>

            <a href="{{ route('pelanggan.index') }}" class="btn-back">
                Kembali
            </a>
        </div>

    </form>
</div>

<script>
    const API_URL = @json(url('/api/pelanggan'));

    const form = document.getElementById('pelangganForm');
    const alertMessage = document.getElementById('alertMessage');
    const saveButton = document.getElementById('saveButton');

    form.addEventListener('submit', async function(event) {
        event.preventDefault();

        const formData = new FormData(form);

        const data = {
            nama_lengkap: formData.get('nama_lengkap'),
            no_hp: formData.get('no_hp'),
            alamat: formData.get('alamat'),
            pekerjaan: formData.get('pekerjaan')
        };

        saveButton.disabled = true;
        saveButton.textContent = 'Menyimpan...';

        try {
            const response = await fetch(API_URL, {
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

                throw new Error(errors || 'Gagal menyimpan pelanggan.');
            }

            alert('Pelanggan berhasil ditambahkan!');
            window.location.href = @json(route('pelanggan.index'));

        } catch (error) {
            alertMessage.textContent = error.message;
            alertMessage.style.display = 'block';
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'Simpan Pelanggan';
        }
    });
</script>

@endsection
