@php
    use App\Models\SiteSetting;

    $settings = SiteSetting::query()->pluck('value', 'key');
    $logoExists = file_exists(public_path('images/logo.png'));

    $phoneDisplay = $settings['phone_display'] ?? '-';
    $whatsappNumber = preg_replace('/\D+/', '', (string) ($settings['whatsapp_number'] ?? ''));
    $email = $settings['email'] ?? '-';
    $address = $settings['address'] ?? '-';
    $officeHours = $settings['office_hours'] ?? '-';
    $facebookUrl = $settings['facebook_url'] ?? null;
    $instagramUrl = $settings['instagram_url'] ?? null;
    $tiktokUrl = $settings['tiktok_url'] ?? null;
@endphp

<footer class="bg-navy-dark text-white">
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
                                loading="lazy"
                                decoding="async"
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
                <ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2.5 text-sm text-white/80">
                    <li><a href="{{ route('home') }}" class="hover:text-white hover:underline">Beranda</a></li>
                    <li><a href="{{ route('profile') }}" class="hover:text-white hover:underline">Profil LPK</a></li>
                    <li><a href="{{ route('programs.index') }}" class="hover:text-white hover:underline">Program</a></li>
                    <li><a href="{{ route('alumni') }}" class="hover:text-white hover:underline">Alumni</a></li>
                    <li><a href="{{ route('requirements') }}" class="hover:text-white hover:underline">Syarat</a></li>
                    <li><a href="{{ route('flow') }}" class="hover:text-white hover:underline">Alur Pendaftaran</a></li>
                    <li><a href="{{ route('cost') }}" class="hover:text-white hover:underline">Informasi Biaya</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-white hover:underline">FAQ</a></li>
                    <li><a href="{{ route('status.index') }}" class="hover:text-white hover:underline">Cek Status</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white hover:underline">Kontak</a></li>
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
                            @if ($whatsappNumber !== '')
                                <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">
                                    {{ $phoneDisplay }}
                                </a>
                            @else
                                {{ $phoneDisplay }}
                            @endif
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
                    @if ($facebookUrl)
                        <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-white/25 px-3 py-1.5 text-white/90 hover:bg-white/10 hover:text-white">
                            Facebook
                        </a>
                    @endif
                    @if ($instagramUrl)
                        <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-white/25 px-3 py-1.5 text-white/90 hover:bg-white/10 hover:text-white">
                            Instagram
                        </a>
                    @endif
                    @if ($tiktokUrl)
                        <a href="{{ $tiktokUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-white/25 px-3 py-1.5 text-white/90 hover:bg-white/10 hover:text-white">
                            TikTok
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-10 border-t border-white/15 pt-6 text-center text-xs text-white/70">
            &copy; {{ date('Y') }} LPK Hikari Man Power Purwakarta. Seluruh hak cipta dilindungi.
        </div>
    </div>
</footer>
