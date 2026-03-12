<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tabel_penarikan_saldo', function (Blueprint $table) {
            $table->id('id_penarikan');
            $table->unsignedBigInteger('id_kantin');
            $table->integer('jumlah_penarikan');
            $table->integer('biaya_layanan');
            $table->integer('saldo_diterima');
            $table->enum('status', ['Pending', 'Disetujui', 'Ditolak'])->default('Pending');
            $table->timestamp('tanggal_pengajuan')->useCurrent();
            $table->timestamp('tanggal_disetujui')->nullable();
            $table->string('bukti_transfer')->nullable();
            
            $table->foreign('id_kantin')->references('id_kantin')->on('tabel_kantin')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabel_penarikan_saldo');
    }
};