<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KlaimBarang extends Model
{
    protected $table = 'klaim_barang';

    protected $fillable = [
        'laporan_barang_id',
        'pengguna_id',
        'keterangan',
        'status_klaim',
    ];

    public function laporanBarang(): BelongsTo
    {
        return $this->belongsTo(LaporanBarang::class);
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class);
    }
}