<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanImb extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_imb';

    protected $fillable = [
        'user_id',
        'fungsi_bangunan_id',
        'zona_wilayah_id',
        'luas_bangunan',
        'tarif_dasar',
        'total_biaya',
        'status',
    ];

    protected $casts = [
        'luas_bangunan' => 'decimal:2',
        'tarif_dasar'   => 'decimal:2',
        'total_biaya'   => 'decimal:2',
    ];

    // 🔗 RELATIONSHIP
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fungsiBangunan()
    {
        return $this->belongsTo(FungsiBangunan::class);
    }

    public function zonaWilayah()
    {
        return $this->belongsTo(ZonaWilayah::class);
    }
}
