<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('status_log', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengajuan_id')
                  ->constrained('pengajuan_imb')
                  ->cascadeOnDelete();

            $table->string('status');
            $table->string('changed_by');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_log');
    }
};
