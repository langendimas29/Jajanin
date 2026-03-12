<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tabel_pengaturan_sistem', function (Blueprint $table) {
            $table->id('id_pengaturan');
            $table->string('nama_pengaturan')->unique();
            $table->string('nilai_pengaturan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabel_pengaturan_sistem');
    }
};
