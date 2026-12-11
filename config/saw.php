<?php

/**
 * Konfigurasi konversi kriteria otomatis SAW.
 * CONTOH, MENUNGGU KONFIRMASI HR.
 *
 * Catatan:
 * - Pendidikan (C1, benefit): dikonversi ke skala 1-5 sesuai jenjang terakhir.
 *   Jenjang smp_below tidak berlaku karena gugur pada filter tahap 1.
 * - Usia (C4, cost): memakai usia sebenarnya dalam tahun saat tanggal pendaftaran.
 * - MCU (C5, benefit): dinilai manual oleh HR dari hasil MCU resmi di luar sistem.
 */
return [
    // CONTOH, MENUNGGU KONFIRMASI HR
    'education_scores' => [
        'paket_c' => 2,
        'sma' => 3,
        'smk' => 4,
        'd3' => 4,
        's1' => 5,
    ],

    // Pilihan hasil MCU resmi (dilakukan LPK di luar sistem)
    // CONTOH, MENUNGGU KONFIRMASI HR
    'mcu_options' => [
        '5' => '5 - Layak tanpa catatan',
        '4' => '4 - Catatan ringan',
        '3' => '3 - Layak dengan catatan',
        'unfit' => 'Tidak layak (Gugur)',
    ],
];
