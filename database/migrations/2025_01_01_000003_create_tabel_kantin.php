<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tabel_kantin', function (Blueprint $table) {
            $table->id('id_kantin');
            $table->unsignedBigInteger('id_pengguna');
            $table->string('nama_kantin');
            $table->text('deskripsi')->nullable();
            $table->boolean('status_buka')->default(true);
            $table->timestamps();

            $table->foreign('id_pengguna')->references('id_pengguna')->on('tabel_pengguna')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabel_kantin');
    }
};
