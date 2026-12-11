<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan penanda waktu hitung ranking dan status "perlu dihitung ulang" pada tabel batches.
     */
    public function up(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            $table->timestamp('saw_calculated_at')->nullable()->after('description');
            $table->boolean('saw_needs_recalculation')->default(false)->after('saw_calculated_at');
        });
    }

    /**
     * Menghapus kolom penanda perhitungan SAW dari tabel batches.
     */
    public function down(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            $table->dropColumn(['saw_calculated_at', 'saw_needs_recalculation']);
        });
    }
};
