<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengguna extends Model
{
    protected $table = 'pengguna';

    protected $fillable = [
        'nama',
        'email',
        'no_hp',
    ];

    public function laporanBarang(): HasMany
    {
        return $this->hasMany(LaporanBarang::class);
    }

    public function klaimBarang(): HasMany
    {
        return $this->hasMany(KlaimBarang::class);
    }
}