<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemasukan', function (Blueprint $table) {
            $table->index(['cabang', 'tanggal'], 'idx_pemasukan_cabang_tanggal');
        });

        Schema::table('pengeluaran', function (Blueprint $table) {
            $table->index(['cabang', 'tanggal'], 'idx_pengeluaran_cabang_tanggal');
            $table->index(['cabang', 'tanggal', 'kategori'], 'idx_pengeluaran_cabang_tanggal_kategori');
        });
    }

    public function down(): void
    {
        Schema::table('pemasukan', function (Blueprint $table) {
            $table->dropIndex('idx_pemasukan_cabang_tanggal');
        });

        Schema::table('pengeluaran', function (Blueprint $table) {
            $table->dropIndex('idx_pengeluaran_cabang_tanggal');
            $table->dropIndex('idx_pengeluaran_cabang_tanggal_kategori');
        });
    }
};