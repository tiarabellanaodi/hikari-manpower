<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel applicant_documents (berkas pendaftar di storage privat).
     */
    public function up(): void
    {
        Schema::create('applicant_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained('applicants')->cascadeOnDelete();
            $table->enum('document_type', ['cv', 'ktp', 'kk', 'diploma', 'transcript']);
            $table->string('file_path', 255); // path relatif di disk storage privat
            $table->string('original_name', 255);
            $table->string('mime_type', 100);
            $table->unsignedInteger('file_size');
            $table->timestamps();

            $table->unique(['applicant_id', 'document_type']);
        });
    }

    /**
     * Menghapus tabel applicant_documents.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_documents');
    }
};
