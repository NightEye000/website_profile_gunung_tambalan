<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('potensi_desas', function (Blueprint $table) {
            $table->id();
            $table->string('kategori')->nullable();
            $table->string('judul');
            $table->string('slug')->unique(); // Kolom untuk slug unik
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('potensi_desas');
    }
};