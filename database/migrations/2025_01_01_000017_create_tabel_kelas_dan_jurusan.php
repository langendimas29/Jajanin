<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tabel_kelas', function (Blueprint $table) {
            $table->id('id_kelas');
            $table->string('nama_kelas')->unique();
            $table->timestamps();
        });

        Schema::create('tabel_jurusan', function (Blueprint $table) {
            $table->id('id_jurusan');
            $table->string('nama_jurusan')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabel_jurusan');
        Schema::dropIfExists('tabel_kelas');
    }
};
