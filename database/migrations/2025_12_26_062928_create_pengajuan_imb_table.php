<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_imb', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nomor_pengajuan')->unique();
            $table->enum('status', [
                'draft',
                'menunggu_verifikasi',
                'dihitung_otomatis',
                'revisi',
                'disetujui',
                'ditolak'
            ])->default('draft');
            $table->decimal('total_biaya', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_imb');
    }
};
