<x-layouts.public
    title="Kontak"
    description="Alamat, nomor WhatsApp, email, jam operasional, dan media sosial resmi LPK Hikari Man Power Purwakarta."
    :breadcrumbs="[
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Kontak', 'url' => route('contact')],
    ]"
>
    <x-ui.page-hero
        title="Kontak & Lokasi LPK"
        subtitle="Hubungi kami melalui WhatsApp, email, atau kunjungi kantor LPK Hikari Man Power pada jam operasional."
        page-key="kontak"
        :settings="$settings"
    />

    <section class="bg-white py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="grid gap-6 md:grid-cols-2">
                <div data-reveal style="--reveal-delay: 0ms" class="card-hover rounded-2xl border border-slate-200 bg-surface/60 p-6 sm:p-8">
                    <h2 class="text-2xl font-bold text-secondary">Informasi Kontak Resmi</h2>
                    <dl class="mt-6 space-y-4 text-base">
                        <div>
                            <dt class="text-sm font-semibold text-muted">Alamat Lengkap</dt>
                            <dd class="mt-1 text-ink">{{ $settings['address'] ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-muted">WhatsApp / Telepon</dt>
                            <dd class="mt-1 font-semibold text-secondary">{{ $settings['phone_display'] ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-muted">Email</dt>
                            <dd class="mt-1 text-ink">{{ $settings['email'] ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-muted">Jam Operasional</dt>
                            <dd class="mt-1 text-ink">{{ $settings['office_hours'] ?? '-' }}</dd>
                        </div>
                    </dl>

                    @if ($whatsappUrl)
                        <div class="mt-6">
                            <x-ui.button :href="$whatsappUrl" target="_blank" rel="noopener noreferrer" variant="primary">
                                Chat via WhatsApp Sekarang
                            </x-ui.button>
                        </div>
                    @endif
                </div>

                <div data-reveal style="--reveal-delay: 90ms" class="card-hover rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                    <h2 class="text-2xl font-bold text-secondary">Media Sosial Resmi</h2>
                    <p class="mt-2 text-base text-muted">
                        Ikuti aktivitas pelatihan asrama, pelepasan peserta, dan informasi angkatan terbaru melalui kanal resmi kami.
                    </p>

                    <div class="mt-6 space-y-3">
                        @if (! empty($settings['facebook_url']))
                            <a href="{{ $settings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between rounded-xl border border-slate-200 bg-surface/50 px-5 py-4 font-semibold text-secondary transition-colors hover:bg-surface">
                                <span>Facebook LPK Hikari Man Power</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif

                        @if (! empty($settings['instagram_url']))
                            <a href="{{ $settings['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between rounded-xl border border-slate-200 bg-surface/50 px-5 py-4 font-semibold text-secondary transition-colors hover:bg-surface">
                                <span>Instagram LPK Hikari Man Power</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif

                        @if (! empty($settings['tiktok_url']))
                            <a href="{{ $settings['tiktok_url'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between rounded-xl border border-slate-200 bg-surface/50 px-5 py-4 font-semibold text-secondary transition-colors hover:bg-surface">
                                <span>TikTok LPK Hikari Man Power</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
