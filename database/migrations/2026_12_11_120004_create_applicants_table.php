<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel applicants (data pendaftar peserta).
     * Pendaftar yang gugur filter tahap 1 tetap disimpan dengan status 'ineligible'
     * beserta alasannya di filter_reason, dan tidak masuk perankingan SAW.
     */
    public function up(): void
    {
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->string('registration_code', 30)->unique();
            $table->foreignId('batch_id')->constrained('batches')->restrictOnDelete();
            $table->foreignId('program_id')->constrained('programs')->restrictOnDelete();

            // Data diri
            $table->string('full_name', 150);
            $table->string('nik', 16); // wajib diisi; unique bersama batch_id untuk cegah daftar ganda
            $table->enum('gender', ['male', 'female']);
            $table->string('birth_place', 100);
            $table->date('birth_date');
            $table->string('whatsapp_number', 20);
            $table->string('email', 150)->nullable();
            $table->string('domicile', 150);
            $table->text('address');

            // Pendidikan
            $table->enum('education_level', ['smp_below', 'sma', 'smk', 'paket_c', 'd3', 's1']);
            $table->string('major', 100)->nullable();
            $table->string('school_name', 150);
            $table->unsignedSmallInteger('graduation_year')->nullable();

            // Pernyataan kesehatan awal (MCU resmi tetap dilakukan LPK di luar sistem)
            $table->boolean('has_incurable_infectious_disease')->default(false);
            $table->boolean('has_severe_disease')->default(false);
            $table->boolean('has_unhealed_fracture')->default(false);
            $table->boolean('has_color_blindness')->default(false);
            $table->text('health_notes')->nullable();

            // Persetujuan penggunaan data pribadi
            $table->timestamp('data_consent_at')->nullable();

            // Status seleksi dan hasil ranking SAW
            $table->enum('status', ['registered', 'passed_filter', 'ineligible', 'accepted', 'rejected'])
                ->default('registered');
            $table->text('filter_reason')->nullable(); // alasan gugur filter otomatis tahap 1
            $table->text('admin_notes')->nullable(); // catatan dari HR/Admin
            $table->decimal('saw_score', 8, 6)->nullable();
            $table->unsignedSmallInteger('saw_rank')->nullable();

            $table->timestamps();

            // Mencegah pendaftaran ganda dengan NIK yang sama pada angkatan yang sama
            $table->unique(['nik', 'batch_id']);
            $table->index(['batch_id', 'status']);
        });
    }

    /**
     * Menghapus tabel applicants.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
