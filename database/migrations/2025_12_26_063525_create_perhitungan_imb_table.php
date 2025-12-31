<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perhitungan_imb', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')
                  ->constrained('pengajuan_imb')
                  ->cascadeOnDelete();

            $table->decimal('luas_bangunan', 10, 2);
            $table->decimal('tarif_dasar', 12, 2);
            $table->decimal('koefisien_zona', 5, 2);
            $table->decimal('koefisien_fungsi', 5, 2);
            $table->decimal('hasil_akhir', 15, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perhitungan_imb');
    }
};
