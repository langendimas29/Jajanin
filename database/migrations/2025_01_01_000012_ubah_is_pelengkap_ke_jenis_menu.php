<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tabel_menu', function (Blueprint $table) {
            $table->string('jenis_menu', 20)->default('Makanan')->after('is_pelengkap');
        });

        // Migrasi data: is_pelengkap = true → Minuman, false → Makanan
        DB::table('tabel_menu')->where('is_pelengkap', true)->update(['jenis_menu' => 'Minuman']);
        DB::table('tabel_menu')->where('is_pelengkap', false)->update(['jenis_menu' => 'Makanan']);

        Schema::table('tabel_menu', function (Blueprint $table) {
            $table->dropColumn('is_pelengkap');
        });
    }

    public function down(): void
    {
        Schema::table('tabel_menu', function (Blueprint $table) {
            $table->boolean('is_pelengkap')->default(false)->after('status_tersedia');
        });

        DB::table('tabel_menu')->where('jenis_menu', 'Minuman')->update(['is_pelengkap' => true]);

        Schema::table('tabel_menu', function (Blueprint $table) {
            $table->dropColumn('jenis_menu');
        });
    }
};
