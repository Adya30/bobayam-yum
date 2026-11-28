<footer class="relative overflow-hidden bg-yellow-400 text-red-950">
    <div class="h-2 w-full bg-red-700"></div>

    <div class="relative mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:py-14">
        <div class="grid gap-10 md:grid-cols-3">
            <div>
                <a href="#beranda" class="inline-flex items-center gap-3">
                    <img src="{{ asset('logo.svg') }}" alt="Logo Bobayam" class="h-11 w-11 object-contain">
                    <span class="text-2xl font-extrabold tracking-tight text-red-900">
                        Bobayam
                    </span>
                </a>
                <p class="mt-4 max-w-xs text-sm leading-relaxed text-red-900/80">
                    bola - bola ayam lumer isi keju. Renyah di luar, lembut dan lumer kejunya di setiap gigitan.
                </p>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-red-900">Navigasi</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-red-900/80">
                    <li><a href="#beranda" class="transition hover:text-red-700">Beranda</a></li>
                    <li><a href="#tentang" class="transition hover:text-red-700">Tentang Bobayam</a></li>
                    <li><a href="#produk" class="transition hover:text-red-700">Display Produk</a></li>
                    <li><a href="#testimoni" class="transition hover:text-red-700">Testimoni</a></li>
                    <li><a href="#faq" class="transition hover:text-red-700">FAQ</a></li>
                </ul>
            </div>

            <div>
                @php
                    $contactWhatsapp = \App\Models\Setting::get('contact_whatsapp', '+62 812-3456-7890');
                    $contactInstagram = ltrim((string) \App\Models\Setting::get('contact_instagram', '@bobayam.id'), '@');
                    $contactEmail = \App\Models\Setting::get('contact_email', 'hello@bobayam.id');
                @endphp

                <h3 class="text-sm font-bold uppercase tracking-wider text-red-900">Info Kontak</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-red-900/80">
                    <li class="flex items-center gap-2.5">
                        <i class="fa-brands fa-whatsapp text-red-700"></i>
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', (string) $contactWhatsapp) }}" target="_blank"
                            class="transition hover:text-red-700">{{ $contactWhatsapp }}</a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-brands fa-instagram text-red-700"></i>
                        <a href="https://instagram.com/{{ $contactInstagram }}" target="_blank"
                            class="transition hover:text-red-700">@ {{ $contactInstagram }}</a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-envelope text-red-700"></i>
                        <a href="mailto:{{ $contactEmail }}" class="transition hover:text-red-700">{{ $contactEmail }}</a>
                    </li>
                </ul>
                <a href="#produk"
                    class="mt-5 inline-flex items-center gap-2 rounded-full bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-red-700">
                    <i class="fa-solid fa-utensils text-xs"></i>
                    <span>Lihat Menu Bobayam</span>
                </a>
            </div>
        </div>

        <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-red-900/20 pt-6 text-xs text-red-900/70 sm:flex-row">
            <p>&copy; {{ date('Y') }} Bobayam. bola - bola ayam lumer isi keju.</p>
        </div>
    </div>
</footer>
