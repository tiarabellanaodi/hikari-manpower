<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel site_settings (kontak, alamat, medsos, profil LPK, dan informasi biaya).
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->string('label', 150);
            $table->string('group', 50)->default('general');
            $table->enum('type', ['text', 'textarea', 'richtext', 'url'])->default('text');
            $table->longText('value')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel site_settings.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
