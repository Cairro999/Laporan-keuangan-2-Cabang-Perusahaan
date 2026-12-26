<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('target_omzet', function (Blueprint $table) {
            $table->id();
            $table->string('cabang');
            $table->integer('bulan');
            $table->integer('tahun');
            $table->decimal('target', 15, 2);
            $table->timestamps();

            $table->unique(['cabang', 'bulan', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('target_omzet');
    }
};