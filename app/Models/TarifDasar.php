<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TarifDasar extends Model
{
    use HasFactory;

    protected $table = 'tarif_dasar';

    protected $fillable = [
        'nama_tarif',
        'nilai_tarif',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'nilai_tarif' => 'decimal:2',
    ];
}
