<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('aset_id');
            $table->uuid('teknisi_id')->nullable();
            $table->string('jenis', 150);
            $table->text('deskripsi')->nullable();
            $table->date('jadwal');
            $table->date('selesai_pada')->nullable();
            $table->decimal('estimasi_biaya', 18, 2)->default(0);
            $table->decimal('realisasi_biaya', 18, 2)->nullable();
            $table->enum('status', ['Upcoming', 'Dalam Proses', 'Selesai', 'Dibatalkan'])
                  ->default('Upcoming');
            $table->text('catatan')->nullable();
            $table->string('dokumen', 255)->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();

            $table->index('aset_id');
            $table->index('status');
            $table->index('jadwal');

            $table->foreign('aset_id')->references('id')->on('aset')->cascadeOnDelete();
            $table->foreign('teknisi_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance');
    }
};
