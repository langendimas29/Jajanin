<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tabel_permohonan_topup', function (Blueprint $table) {
            $table->id('id_permohonan');
            $table->unsignedBigInteger('id_pengguna');
            $table->integer('jumlah_topup');
            $table->string('bukti_transfer')->nullable();
            $table->enum('status', ['Pending', 'Disetujui', 'Ditolak'])->default('Pending');
            $table->text('keterangan_tolak')->nullable();
            $table->timestamp('tanggal_permohonan')->useCurrent();
            $table->timestamp('tanggal_diproses')->nullable();
            $table->timestamps();

            $table->foreign('id_pengguna')->references('id_pengguna')->on('tabel_pengguna')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabel_permohonan_topup');
    }
};
