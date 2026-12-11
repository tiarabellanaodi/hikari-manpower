@php
    $documents = $getRecord()->documents;
    $typeLabels = [
        'cv' => 'CV / Daftar Riwayat Hidup',
        'ktp' => 'KTP',
        'kk' => 'Kartu Keluarga (KK)',
        'diploma' => 'Ijazah Terakhir',
        'transcript' => 'Transkrip Nilai',
    ];
@endphp

@if ($documents->isEmpty())
    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada berkas yang diunggah oleh pendaftar ini.</p>
@else
    <div class="divide-y divide-gray-200 rounded-lg border border-gray-200 dark:divide-gray-700 dark:border-gray-700">
        @foreach ($documents as $document)
            <div class="flex flex-col gap-3 p-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                        {{ $typeLabels[$document->document_type] ?? strtoupper($document->document_type) }}
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        {{ $document->original_name }} ({{ number_format($document->file_size / 1024, 1) }} KB)
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <a
                        href="{{ route('admin.documents.preview', $document) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
                    >
                        Lihat
                    </a>
                    <a
                        href="{{ route('admin.documents.download', $document) }}"
                        class="inline-flex items-center rounded-lg bg-primary-600 px-3 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-primary-500"
                    >
                        Unduh
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endif
