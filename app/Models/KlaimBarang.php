<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KlaimBarang extends Model
{
    use HasFactory;

    protected $table = 'klaim_barang';

    protected $fillable = [
        'laporan_barang_id',
        'pengguna_id',
        'deskripsi_klaim',
        'kontak_pengklaim',
        'status_klaim',
    ];

    public function laporanBarang(): BelongsTo
    {
        return $this->belongsTo(LaporanBarang::class, 'laporan_barang_id');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }
}