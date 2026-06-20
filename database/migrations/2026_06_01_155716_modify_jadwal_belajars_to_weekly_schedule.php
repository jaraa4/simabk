<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('jadwal_belajars', function (Blueprint $table) {
            $table->dropColumn('tanggal');
            $table->string('hari')->after('nama_program')->nullable(); // Senin, Selasa, etc.
        });

        Schema::table('presensis', function (Blueprint $table) {
            $table->date('tanggal')->after('jadwal_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('presensis', function (Blueprint $table) {
            $table->dropColumn('tanggal');
        });

        Schema::table('jadwal_belajars', function (Blueprint $table) {
            $table->dropColumn('hari');
            $table->date('tanggal')->nullable();
        });
    }
};
