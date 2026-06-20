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
        Schema::create('quiz_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_result_id')->constrained()->onDelete('cascade');
            $table->foreignId('quiz_question_id')->constrained()->onDelete('cascade');
            $table->text('jawaban_teks')->nullable();
            $table->integer('skor')->default(0);
            $table->timestamps();
        });

        // Tambahkan kolom status pada quiz_results untuk menandai jika butuh manual grading
        Schema::table('quiz_results', function (Blueprint $table) {
            $table->enum('status', ['graded', 'pending'])->default('graded')->after('nilai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quiz_results', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::dropIfExists('quiz_answers');
    }
};
