<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DataService extends Model
{
    protected $table = 'data_services';

    protected $fillable = [
        'daftar_service_id',
        'keluhan',
        'estimasi_service',
        'nama_mekanik',
        'sparepart_pengganti',
    ];

    public function daftarService(): BelongsTo
    {
        return $this->belongsTo(DaftarService::class, 'daftar_service_id');
    }

    public function pembayaranService(): HasOne
    {
        return $this->hasOne(PembayaranService::class, 'data_service_id');
    }
}
