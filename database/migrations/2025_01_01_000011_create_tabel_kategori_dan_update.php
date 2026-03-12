<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tabel_kategori', function (Blueprint $table) {
            $table->id('id_kategori');
            $table->string('nama_kategori');
            $table->string('ikon')->nullable();
            $table->timestamps();
        });

        Schema::table('tabel_menu', function (Blueprint $table) {
            $table->unsignedBigInteger('id_kategori')->nullable()->after('id_kantin');
            $table->foreign('id_kategori')->references('id_kategori')->on('tabel_kategori')->onDelete('set null');
        });

        Schema::table('tabel_pengguna', function (Blueprint $table) {
            $table->timestamp('limit_terakhir_diubah')->nullable()->after('limit_harian');
        });
    }

    public function down(): void
    {
        Schema::table('tabel_menu', function (Blueprint $table) {
            $table->dropForeign(['id_kategori']);
            $table->dropColumn('id_kategori');
        });

        Schema::table('tabel_pengguna', function (Blueprint $table) {
            $table->dropColumn('limit_terakhir_diubah');
        });

        Schema::dropIfExists('tabel_kategori');
    }
};
