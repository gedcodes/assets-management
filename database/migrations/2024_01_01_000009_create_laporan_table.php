<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('judul', 200);
            $table->enum('tipe', ['Inventaris', 'Maintenance', 'Depresiasi', 'Mutasi']);
            $table->enum('format', ['PDF', 'XLSX', 'CSV']);
            $table->string('file_path', 255)->nullable();
            $table->integer('ukuran_file')->nullable()->comment('dalam bytes');
            $table->json('parameter')->nullable()->comment('filter/parameter saat generate');
            $table->uuid('dibuat_oleh')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('tipe');
            $table->index('dibuat_oleh');
            $table->index('created_at');

            $table->foreign('dibuat_oleh')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
