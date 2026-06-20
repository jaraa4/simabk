<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_belajars', function (Blueprint $table) {
            $table->string('program_studi')->nullable()->after('hari');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal_belajars', function (Blueprint $table) {
            $table->dropColumn('program_studi');
        });
    }
};
