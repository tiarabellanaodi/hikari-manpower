<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel programs (Magang, Tokutei Ginou, Engineering, Job Matching).
     */
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->string('short_description', 255)->nullable();
            $table->text('description');
            $table->text('requirements')->nullable();
            $table->string('duration', 100)->nullable();
            $table->boolean('is_registrable')->default(true); // false untuk Job Matching (hanya halaman info)
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel programs.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
