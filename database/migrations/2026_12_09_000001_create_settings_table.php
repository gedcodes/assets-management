<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pengaturan situs: identitas aplikasi, data perusahaan untuk kop dokumen,
 * dan logo.
 *
 * Satu baris per kunci. Nilainya JSON supaya satu kunci bisa menyimpan teks
 * biasa maupun struktur lain tanpa mengubah skema.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 120)->primary();
            $table->json('value');
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
