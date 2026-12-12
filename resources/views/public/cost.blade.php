<x-layouts.public
    title="Informasi Biaya"
    description="Informasi resmi biaya pelatihan, asrama, dokumen, dan pemberangkatan ke Jepang di LPK Hikari Man Power Purwakarta."
    :breadcrumbs="[
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Informasi Biaya', 'url' => route('cost')],
    ]"
>
    <x-ui.page-hero
        title="Informasi Biaya Pelatihan & Pemberangkatan"
        subtitle="Informasi resmi biaya dikelola langsung oleh Admin LPK Hikari Man Power agar calon peserta dan orang tua mendapatkan gambaran yang jelas sejak awal."
        page-key="biaya"
        :settings="$settings"
    >
        <x-slot:top>
            <x-ui.batch-status :open-batch="$openBatch" theme="dark" />
        </x-slot:top>
    </x-ui.page-hero>

    <section class="bg-white py-14">
        <div class="mx-auto max-w-4xl space-y-8 px-4 sm:px-6">
            <div data-reveal class="card-hover rounded-2xl border border-slate-200 bg-surface/60 p-6 sm:p-8">
                <h2 class="text-2xl font-bold text-secondary">Rincian Informasi Biaya</h2>
                <div class="mt-4 space-y-3 text-base leading-relaxed text-ink">
                    {!! $settings['cost_info'] ?? '<p>Informasi biaya belum diisi melalui panel admin.</p>' !!}
                </div>
            </div>

            <div data-reveal style="--reveal-delay: 90ms">
                <x-ui.alert variant="info" title="Butuh Penjelasan Lebih Lanjut?">
                    Jika Anda atau orang tua ingin berkonsultasi mengenai skema pembayaran dan persiapan biaya sebelum mendaftar, silakan hubungi tim LPK Hikari Man Power melalui WhatsApp resmi.
                </x-ui.alert>
            </div>

            <div class="flex flex-wrap gap-3">
                @if ($whatsappUrl)
                    <x-ui.button :href="$whatsappUrl" target="_blank" rel="noopener noreferrer" variant="secondary">
                        Tanya Biaya via WhatsApp
                    </x-ui.button>
                @endif
                <x-ui.button :href="route('register.index')" variant="primary">
                    Daftar Sekarang
                </x-ui.button>
            </div>
        </div>
    </section>
</x-layouts.public>
