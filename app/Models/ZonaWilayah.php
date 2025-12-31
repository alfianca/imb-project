<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZonaWilayah extends Model
{
    use HasFactory;

    protected $table = 'zona_wilayah';

    protected $fillable = [
        'nama_zona',
        'koefisien',
    ];

    // Relasi: 1 zona → banyak pengajuan IMB
    public function pengajuanImb()
    {
        return $this->hasMany(PengajuanImb::class);
    }
}
