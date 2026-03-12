<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tabel_pengguna', function (Blueprint $table) {
            // Change kelas and jurusan to be nullable if they're not already
            $table->unsignedBigInteger('id_kelas')->nullable()->after('limit_harian');
            $table->unsignedBigInteger('id_jurusan')->nullable()->after('id_kelas');
            $table->boolean('profil_sudah_diisi')->default(false)->after('terkunci');

            // Add foreign key constraints
            $table->foreign('id_kelas')->references('id_kelas')->on('tabel_kelas')->onDelete('set null');
            $table->foreign('id_jurusan')->references('id_jurusan')->on('tabel_jurusan')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('tabel_pengguna', function (Blueprint $table) {
            $table->dropForeign(['id_kelas']);
            $table->dropForeign(['id_jurusan']);
            $table->dropColumn(['id_kelas', 'id_jurusan', 'profil_sudah_diisi']);
        });
    }
};
