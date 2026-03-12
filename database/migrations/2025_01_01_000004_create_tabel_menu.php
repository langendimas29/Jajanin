<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tabel_menu', function (Blueprint $table) {
            $table->id('id_menu');
            $table->unsignedBigInteger('id_kantin');
            $table->string('nama_menu');
            $table->text('deskripsi')->nullable();
            $table->integer('harga');
            $table->string('foto_menu')->nullable();
            $table->boolean('status_tersedia')->default(true);
            $table->boolean('is_pelengkap')->default(false);
            $table->timestamps();

            $table->foreign('id_kantin')->references('id_kantin')->on('tabel_kantin')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabel_menu');
    }
};
