<?php

use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', function () {
    return view('dashboard.index');
})->name('dashboard');

// Data Pelanggan
Route::prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/', function () {
        return view('pelanggan.index');
    })->name('index');

    Route::get('/create', function () {
        return view('pelanggan.create');
    })->name('create');

    Route::get('/{id}/edit', function ($id) {
        return view('pelanggan.edit', compact('id'));
    })->name('edit');
});


// Data Kendaraan
Route::prefix('kendaraan')->name('kendaraan.')->group(function () {
    Route::get('/', function () {
        return view('kendaraan.index');
    })->name('index');

    Route::get('/create', function () {
        return view('kendaraan.create');
    })->name('create');

    Route::get('/{id}/edit', function ($id) {
        return view('kendaraan.edit', compact('id'));
    })->name('edit');
});


// Daftar Service
Route::prefix('daftar-service')->name('daftar-service.')->group(function () {
    Route::get('/', function () {
        return view('daftar-service.index');
    })->name('index');

    Route::get('/create', function () {
        return view('daftar-service.create');
    })->name('create');

    Route::get('/{id}/edit', function ($id) {
        return view('daftar-service.edit', compact('id'));
    })->name('edit');
});

// Data Service
Route::prefix('data-service')->name('data-service.')->group(function () {
    Route::get('/', function () {
        return view('data-service.index');
    })->name('index');

    Route::get('/create', function () {
        return view('data-service.create');
    })->name('create');

    Route::get('/{id}/edit', function ($id) {
        return view('data-service.edit', compact('id'));
    })->name('edit');
});

// Data Pembayaran
Route::get('/pembayaran', function () {
    return view('pembayaran.index');
})->name('pembayaran.index');

Route::get('/pembayaran/create', function () {
    return view('pembayaran.create');
})->name('pembayaran.create');

Route::get('/pembayaran/{id}/edit', function ($id) {
    return view('pembayaran.edit', compact('id'));
})->name('pembayaran.edit');