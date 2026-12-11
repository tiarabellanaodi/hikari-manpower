<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel testimonials (alumni dan testimoni peserta).
     */
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('program_name', 100)->nullable();
            $table->string('batch_year', 20)->nullable();
            $table->string('placement', 150)->nullable();
            $table->text('quote');
            $table->string('photo_path', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel testimonials.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
