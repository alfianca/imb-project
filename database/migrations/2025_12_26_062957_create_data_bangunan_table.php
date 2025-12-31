<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_bangunan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')
                  ->constrained('pengajuan_imb')
                  ->cascadeOnDelete();

            $table->string('alamat');
            $table->decimal('luas_bangunan', 10, 2);
            $table->integer('jumlah_lantai');

            $table->foreignId('fungsi_bangunan_id')
                  ->constrained('fungsi_bangunan');

            $table->foreignId('zona_id')
                  ->constrained('zona_wilayah');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_bangunan');
    }
};
