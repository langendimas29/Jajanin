<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tabel_menu', function (Blueprint $table) {
            $table->integer('margin_keuntungan')->default(0)->after('harga');
        });

        Schema::table('tabel_kantin', function (Blueprint $table) {
            $table->integer('tagihan_margin')->default(0)->after('status_buka');
        });
    }

    public function down(): void
    {
        Schema::table('tabel_menu', function (Blueprint $table) {
            $table->dropColumn('margin_keuntungan');
        });

        Schema::table('tabel_kantin', function (Blueprint $table) {
            $table->dropColumn('tagihan_margin');
        });
    }
};