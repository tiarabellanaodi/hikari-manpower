@php
    use App\Models\SiteSetting;

    $settings = SiteSetting::query()->pluck('value', 'key');
    $logoExists = file_exists(public_path('images/logo.png'));

    $phoneDisplay = $settings['phone_display'] ?? '[DUMMY] 0812-0000-0000';
    $whatsappNumber = preg_replace('/\D+/', '', (string) ($settings['whatsapp_number'] ?? '6281200000000'));
    $email = $settings['email'] ?? 'info-dummy@hikarimanpower.test';
    $address = $settings['address'] ?? '[DUMMY] Kabupaten Purwakarta, Jawa Barat';
    $officeHours = $settings['office_hours'] ?? '[DUMMY] Senin - Jumat, 08.00 - 16.00 WIB';
    $facebookUrl = $settings['facebook_url'] ?? '#';
    $instagramUrl = $settings['instagram_url'] ?? '#';
    $tiktokUrl = $settings['tiktok_url'] ?? '#';
@endphp

<footer id="kontak" class="bg-navy-dark text-white">
    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
        <div class="grid gap-10 md:grid-cols-3">
            {{-- Identitas LPK --}}
            <div>
                <div class="flex items-center gap-3">
                    @if ($logoExists)
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-white p-1">
                            <img
                                src="{{ asset('images/logo.png') }}"
                                alt="Logo LPK Hikari Man Power"
                                class="h-full w-full object-contain"
                            >
                        </span>
                    @else
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-white font-bold text-secondary">
                            HM
                        </span>
                    @endif
                    <div>
                        <p class="text-base font-bold text-white">LPK Hikari Man Power</p>
                        <p class="text-xs text-white/75">Berdiri 2019 &bull; Sending Organization sejak 2020</p>
                    </div>
                </div>

                <p class="mt-4 text-sm leading-relaxed text-white/80">
                    Lembaga Pelatihan Kerja dan Sending Organization (SO) pemberangkatan ke Jepang satu pintu di Kabupaten Purwakarta, Jawa Barat.
                </p>
            </div>

            {{-- Tautan Cepat --}}
            <div>
                <h2 class="text-base font-bold text-white">Navigasi Cepat</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-white/80">
                    <li><a href="{{ url('/') }}" class="hover:text-white hover:underline">Beranda</a></li>
                    <li><a href="#program" class="hover:text-white hover:underline">Program Pelatihan</a></li>
                    <li><a href="#alur" class="hover:text-white hover:underline">Alur Pendaftaran</a></li>
                    <li><a href="#biaya" class="hover:text-white hover:underline">Informasi Biaya</a></li>
                    <li><a href="#faq" class="hover:text-white hover:underline">Pertanyaan Umum (FAQ)</a></li>
                </ul>
            </div>

            {{-- Kontak & Media Sosial --}}
            <div>
                <h2 class="text-base font-bold text-white">Kontak &amp; Alamat</h2>
                <dl class="mt-4 space-y-2.5 text-sm text-white/80">
                    <div>
                        <dt class="font-semibold text-white">Alamat</dt>
                        <dd>{{ $address }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-white">WhatsApp / Telepon</dt>
                        <dd>
                            <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">
                                {{ $phoneDisplay }}
                            </a>
                        </dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-white">Email</dt>
                        <dd>{{ $email }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-white">Jam Operasional</dt>
                        <dd>{{ $officeHours }}</dd>
                    </div>
                </dl>

                <div class="mt-5 flex flex-wrap gap-3 text-sm font-medium">
                    <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-white/25 px-3 py-1.5 text-white/90 hover:bg-white/10 hover:text-white">
                        Facebook
                    </a>
                    <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-white/25 px-3 py-1.5 text-white/90 hover:bg-white/10 hover:text-white">
                        Instagram
                    </a>
                    <a href="{{ $tiktokUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-white/25 px-3 py-1.5 text-white/90 hover:bg-white/10 hover:text-white">
                        TikTok
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-10 border-t border-white/15 pt-6 text-center text-xs text-white/70">
            &copy; {{ date('Y') }} LPK Hikari Man Power Purwakarta. Seluruh hak cipta dilindungi.
        </div>
    </div>
</footer>
