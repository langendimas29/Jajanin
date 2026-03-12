<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tabel_pengguna', function (Blueprint $table) {
            $table->string('foto_profil')->nullable()->after('jurusan');
        });

        Schema::create('tabel_foto_menu', function (Blueprint $table) {
            $table->id('id_foto');
            $table->unsignedBigInteger('id_menu');
            $table->string('path_foto');
            $table->integer('urutan')->default(0);
            $table->timestamps();

            $table->foreign('id_menu')->references('id_menu')->on('tabel_menu')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabel_foto_menu');

        Schema::table('tabel_pengguna', function (Blueprint $table) {
            $table->dropColumn('foto_profil');
        });
    }
};
