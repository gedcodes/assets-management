<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('depresiasi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('aset_id');
            $table->smallInteger('tahun');
            $table->enum('metode', ['garis_lurus', 'saldo_menurun']);
            $table->decimal('nilai_awal', 18, 2);
            $table->decimal('beban_depresiasi', 18, 2);
            $table->decimal('akumulasi_depresiasi', 18, 2);
            $table->decimal('nilai_buku', 18, 2);
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['aset_id', 'tahun']);
            $table->index('tahun');

            $table->foreign('aset_id')->references('id')->on('aset')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('depresiasi');
    }
};
