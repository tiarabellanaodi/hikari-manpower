<x-layouts.public
    title="Pertanyaan Umum (FAQ)"
    description="Jawaban pertanyaan umum mengenai biaya, syarat, alur seleksi, kesehatan, dan durasi pelatihan di LPK Hikari Man Power Purwakarta."
    :breadcrumbs="[
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'FAQ', 'url' => route('faq')],
    ]"
>
    <x-ui.page-hero
        title="Pertanyaan yang Sering Diajukan (FAQ)"
        subtitle="Temukan jawaban atas pertanyaan umum mengenai pendaftaran, syarat, kesehatan, biaya, dan durasi pelatihan di asrama."
        page-key="faq"
        :settings="$settings"
    />

    <section class="bg-white py-14">
        <div class="mx-auto max-w-4xl space-y-8 px-4 sm:px-6">
            @if ($faqs->isEmpty())
                <x-ui.alert variant="info">Belum ada pertanyaan FAQ yang tersedia saat ini.</x-ui.alert>
            @else
                <x-ui.faq-accordion :items="$faqs->map(fn ($faq) => ['question' => $faq->question, 'answer' => $faq->answer])->all()" />
            @endif

            <div data-reveal class="card-hover rounded-2xl border border-slate-200 bg-surface p-6 text-center sm:p-8">
                <h2 class="text-xl font-bold text-secondary">Masih Ada Pertanyaan Lain?</h2>
                <p class="mt-2 text-base text-muted">
                    Tim LPK Hikari Man Power siap membantu menjawab pertanyaan Anda secara langsung.
                </p>
                <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
                    @if ($whatsappUrl)
                        <x-ui.button :href="$whatsappUrl" target="_blank" rel="noopener noreferrer" variant="secondary">
                            Hubungi via WhatsApp
                        </x-ui.button>
                    @endif
                    <x-ui.button :href="route('contact')" variant="outline">
                        Halaman Kontak
                    </x-ui.button>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
