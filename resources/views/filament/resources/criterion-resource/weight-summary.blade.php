<div>
    @if ($header)
        {{ $header }}
    @endif

    @if ($isExact100)
        <div class="mt-4 rounded-xl border border-success-300 bg-success-50 p-4 text-sm text-success-800 dark:border-success-700 dark:bg-success-950/50 dark:text-success-200">
            <p class="font-semibold">Total Bobot Kriteria Aktif Saat Ini: {{ number_format($totalActiveWeight, 2) }}%</p>
            <p class="mt-1">Total bobot sudah tepat 100% dan siap digunakan untuk proses Hitung Ranking SAW.</p>
        </div>
    @else
        <div class="mt-4 rounded-xl border border-danger-300 bg-danger-50 p-4 text-sm text-danger-800 dark:border-danger-700 dark:bg-danger-950/50 dark:text-danger-200">
            <p class="font-semibold">Peringatan — Total Bobot Kriteria Aktif Saat Ini: {{ number_format($totalActiveWeight, 2) }}%</p>
            <p class="mt-1">Total bobot kriteria aktif belum 100%. Anda tetap dapat menyimpan perubahan tiap kriteria, namun proses <strong>Hitung Ranking SAW</strong> nanti hanya bisa dijalankan jika total bobot aktif tepat 100%.</p>
        </div>
    @endif
</div>
