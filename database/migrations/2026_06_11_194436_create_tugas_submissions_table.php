<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')->constrained('tugas')->onDelete('cascade');
            $table->foreignId('warga_belajar_id')->constrained('warga_belajars')->onDelete('cascade');
            $table->string('file_path');         // path to uploaded file
            $table->string('file_name');         // original filename
            $table->string('file_type');         // mime/extension
            $table->text('catatan')->nullable(); // student note
            $table->integer('nilai')->nullable(); // guru grade 0-100
            $table->text('feedback')->nullable(); // guru feedback/komentar
            $table->enum('status', ['submitted','graded'])->default('submitted');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas_submissions');
    }
};
