<x-layouts.public
    title="Pendaftaran Peserta"
    description="Formulir pendaftaran peserta daring LPK Hikari Man Power Purwakarta."
>
    <section class="bg-navy-dark py-14 text-white">
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6">
            <x-ui.batch-status :open-batch="$openBatch" theme="dark" />
            <h1 class="mt-4 text-3xl font-extrabold text-white sm:text-4xl">Formulir Pendaftaran Online</h1>
        </div>
    </section>

    <section class="bg-white py-16">
        <div class="mx-auto max-w-2xl px-4 text-center sm:px-6">
            <x-ui.alert variant="info" title="Segera Hadir">
                Formulir pendaftaran peserta multi-langkah beserta unggah berkas dan filter otomatis tahap 1 sedang disiapkan dan akan segera hadir pada tahap berikutnya.
            </x-ui.alert>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <x-ui.button :href="route('requirements')" variant="secondary">
                    Baca Syarat Pendaftaran
                </x-ui.button>
                <x-ui.button :href="route('programs.index')" variant="outline">
                    Lihat Daftar Program
                </x-ui.button>
                @if ($whatsappUrl)
                    <x-ui.button :href="$whatsappUrl" target="_blank" rel="noopener noreferrer" variant="primary">
                        Hubungi via WhatsApp
                    </x-ui.button>
                @endif
            </div>
        </div>
    </section>
</x-layouts.public>
