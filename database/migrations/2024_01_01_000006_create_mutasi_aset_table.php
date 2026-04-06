<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mutasi_aset', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('aset_id');
            $table->uuid('dari_lokasi_id');
            $table->uuid('ke_lokasi_id');
            $table->uuid('pic_id')->nullable();
            $table->enum('jenis_mutasi', ['relokasi', 'serah_terima', 'peminjaman', 'pengembalian'])
                  ->default('relokasi');
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->string('dokumen_berita_acara', 255)->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('aset_id');
            $table->index('tanggal');

            $table->foreign('aset_id')->references('id')->on('aset')->cascadeOnDelete();
            $table->foreign('dari_lokasi_id')->references('id')->on('lokasi')->restrictOnDelete();
            $table->foreign('ke_lokasi_id')->references('id')->on('lokasi')->restrictOnDelete();
            $table->foreign('pic_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mutasi_aset');
    }
};
