<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aset', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode', 20)->unique();
            $table->string('nama', 200);
            $table->text('deskripsi')->nullable();

            // Foreign keys — pakai uuid() bukan foreignUuid() agar kompatibel MySQL
            $table->uuid('kategori_id');
            $table->uuid('lokasi_id');
            $table->uuid('kondisi_id');
            $table->uuid('pic_id')->nullable();

            $table->decimal('nilai_perolehan', 18, 2)->default(0);
            $table->decimal('nilai_sisa', 18, 2)->default(0);
            $table->date('tanggal_perolehan');
            $table->smallInteger('umur_manfaat')->default(4);

            $table->string('nomor_seri', 100)->nullable();
            $table->string('merek', 100)->nullable();
            $table->text('spesifikasi')->nullable();
            $table->string('foto', 255)->nullable();
            $table->string('qr_code', 255)->nullable();
            $table->boolean('is_aktif')->default(true);

            $table->uuid('created_by')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('kategori_id');
            $table->index('lokasi_id');
            $table->index('kondisi_id');
            $table->index('pic_id');
            $table->index('is_aktif');

            // Foreign key constraints
            $table->foreign('kategori_id')->references('id')->on('kategori_aset')->restrictOnDelete();
            $table->foreign('lokasi_id')->references('id')->on('lokasi')->restrictOnDelete();
            $table->foreign('kondisi_id')->references('id')->on('master_kondisi')->restrictOnDelete();
            $table->foreign('pic_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aset');
    }
};
