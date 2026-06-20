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
        Schema::table('quiz_questions', function (Blueprint $table) {
            $table->enum('jenis_soal', ['ganda', 'esai'])->default('ganda')->after('pertanyaan');
            $table->text('opsi_a')->nullable()->change();
            $table->text('opsi_b')->nullable()->change();
            $table->text('opsi_c')->nullable()->change();
            $table->text('opsi_d')->nullable()->change();
            $table->enum('jawaban_benar', ['A', 'B', 'C', 'D'])->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quiz_questions', function (Blueprint $table) {
            $table->dropColumn('jenis_soal');
            $table->text('opsi_a')->nullable(false)->change();
            $table->text('opsi_b')->nullable(false)->change();
            $table->text('opsi_c')->nullable(false)->change();
            $table->text('opsi_d')->nullable(false)->change();
            $table->enum('jawaban_benar', ['A', 'B', 'C', 'D'])->nullable(false)->change();
        });
    }
};
