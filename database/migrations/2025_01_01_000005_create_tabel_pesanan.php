<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tabel_pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->unsignedBigInteger('id_pengguna');
            $table->unsignedBigInteger('id_kantin');
            $table->dateTime('waktu_pesan');
            $table->integer('total_harga');
            $table->enum('status_pesanan', ['Menunggu', 'Diproses', 'Siap Diambil', 'Selesai', 'Dibatalkan'])->default('Menunggu');
            $table->string('nomor_antrean', 3);
            $table->timestamps();

            $table->foreign('id_pengguna')->references('id_pengguna')->on('tabel_pengguna')->onDelete('cascade');
            $table->foreign('id_kantin')->references('id_kantin')->on('tabel_kantin')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabel_pesanan');
    }
};
