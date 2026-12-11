<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel criteria (kriteria SAW yang dapat diubah dari panel admin).
     * Catatan:
     * - weight disimpan dalam persen (total kriteria aktif = 100%) dan dibagi 100 saat perhitungan SAW.
     * - min_score dan max_score hanya untuk validasi input; normalisasi SAW memakai nilai min/maks aktual kandidat.
     */
    public function up(): void
    {
        Schema::create('criteria', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name', 100);
            $table->enum('type', ['benefit', 'cost']);
            $table->enum('input_source', ['auto', 'manual'])->default('manual'); // auto: dari data pendaftar, manual: diinput HR
            $table->decimal('weight', 5, 2); // persen, misal 20.00 (dibagi 100 saat dihitung)
            $table->decimal('min_score', 8, 2)->default(1); // hanya untuk validasi input
            $table->decimal('max_score', 8, 2)->default(5); // hanya untuk validasi input
            $table->text('scale_description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel criteria.
     */
    public function down(): void
    {
        Schema::dropIfExists('criteria');
    }
};
