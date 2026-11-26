
@extends('layouts.app')

@section('title', 'Tambah Kendaraan')
@section('page-heading', 'Tambah Kendaraan')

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

    @media(max-width: 600px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }
</style>

<div class="form-card">

    <h1 class="form-title">Tambah Kendaraan</h1>

    <p class="form-description">
        Masukkan informasi kendaraan pelanggan.
    </p>

    <div id="alertMessage" class="alert alert-error"></div>

    <form id="kendaraanForm">

        <div class="form-grid">

            <div class="form-group">
                <label>Nomor Plat *</label>
                <input type="text" name="no_plat"
                    placeholder="Contoh: BL 1234 AB" required>
            </div>

            <div class="form-group">
                <label>Nomor STNK *</label>
                <input type="text" name="no_stnk"
                    placeholder="Masukkan nomor STNK" required>
            </div>

            <div class="form-group">
                <label>Tahun Pembuatan *</label>
                <input type="number" name="tahun_pembuatan"
                    min="1900" max="{{ date('Y') + 1 }}"
                    placeholder="Contoh: 2023" required>
            </div>

            <div class="form-group">
                <label>Nama Pemilik *</label>
                <input type="text" name="nama_pemilik"
                    placeholder="Masukkan nama pemilik" required>
            </div>

            <div class="form-group">
                <label>Warna Kendaraan *</label>
                <input type="text" name="warna"
                    placeholder="Contoh: Hitam" required>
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
                Simpan Kendaraan
            </button>

            <a href="{{ route('kendaraan.index') }}" class="btn-back">
                Kembali
            </a>
        </div>

    </form>
</div>

<script>
    const API_URL = @json(url('/api/kendaraan'));

    const form = document.getElementById('kendaraanForm');
    const alertMessage = document.getElementById('alertMessage');
    const saveButton = document.getElementById('saveButton');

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

                throw new Error(errors || 'Gagal menyimpan kendaraan.');
            }

            alert(result.message || 'Kendaraan berhasil ditambahkan!');

            window.location.href = @json(route('kendaraan.index'));

        } catch (error) {
            alertMessage.textContent = error.message;
            alertMessage.style.display = 'block';
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'Simpan Kendaraan';
        }
    });
</script>

@endsection
