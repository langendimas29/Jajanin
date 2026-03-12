<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tabel_peran', function (Blueprint $table) {
            $table->id('id_peran');
            $table->string('nama_peran')->unique();
            $table->timestamps();
        });

        Schema::create('tabel_pengguna', function (Blueprint $table) {
            $table->id('id_pengguna');
            $table->unsignedBigInteger('id_peran');
            $table->string('nama_lengkap');
            $table->string('email')->unique();
            $table->string('kata_sandi');
            $table->integer('saldo')->default(0);
            $table->integer('limit_harian')->default(0);
            $table->string('kelas')->nullable();
            $table->string('jurusan')->nullable();
            $table->boolean('terkunci')->default(false);
            $table->rememberToken();
            $table->timestamps();

            $table->foreign('id_peran')->references('id_peran')->on('tabel_peran')->onDelete('cascade');
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('tabel_pengguna');
        Schema::dropIfExists('tabel_peran');
    }
};
