<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('user_id'); // guru yang membuat
            $table->string('judul');
            $table->text('isi');
            $table->string('jenis')->default('info'); // info, warning, penting
            $table->timestamps();
        });

        // Tambah kolom foto_profil ke warga_belajars
        Schema::table('warga_belajars', function (Blueprint $table) {
            $table->string('foto_profil')->nullable()->after('program_studi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
        Schema::table('warga_belajars', function (Blueprint $table) {
            $table->dropColumn('foto_profil');
        });
    }
};
