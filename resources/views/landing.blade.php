@extends('layouts.app')

@section('title', 'Bobayam - bola - bola Ayam Lumer Isi Keju')

@section('content')
    <div class="relative overflow-hidden bg-[#7F1D1D]">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 select-none overflow-hidden text-[#580E0E]">
            @for ($i = 0; $i < 72; $i++)
                @php
                    $topPct = number_format(min(98, $i * 1.36 + (($i * 19) % 4)), 2, '.', '');
                    $leftPct = (($i * 31 + ($i % 5) * 13) % 94) + 2;
                    $angle = (($i * 53) % 70) - 35;
                    $sizeClass = match ($i % 3) {
                        0 => 'h-6 w-6 sm:h-8 sm:w-8',
                        1 => 'h-5 w-5 sm:h-6 sm:w-6',
                        default => 'h-7 w-7 sm:h-9 sm:w-9',
                    };
                    $faSizeClass = match ($i % 3) {
                        0 => 'text-xl sm:text-3xl',
                        1 => 'text-lg sm:text-2xl',
                        default => 'text-2xl sm:text-4xl',
                    };
                @endphp
                <div class="absolute"
                    style="top: {{ $topPct }}%; left: {{ $leftPct }}%; transform: rotate({{ $angle }}deg);">
                    @if ($i % 2 === 0)
                        <svg class="{{ $sizeClass }} fill-current" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <circle cx="9.5" cy="9.5" r="1.2" class="fill-[#7F1D1D]/50" />
                            <circle cx="14.5" cy="11" r="1" class="fill-[#7F1D1D]/50" />
                            <circle cx="11" cy="14.5" r="1.1" class="fill-[#7F1D1D]/50" />
                        </svg>
                    @else
                        <i class="fa-solid fa-cheese {{ $faSizeClass }}"></i>
                    @endif
                </div>
            @endfor
        </div>

        <section id="beranda" class="relative z-20 pt-28 pb-14 text-white lg:pt-32 lg:pb-16">
            <div class="relative mx-auto grid max-w-6xl items-center gap-8 px-4 sm:px-6 lg:grid-cols-2 lg:gap-10">
                <div class="order-2 lg:order-1">
                    <h1 class="text-3xl font-extrabold leading-[1.18] tracking-tight text-white sm:text-4xl lg:text-[2.75rem]">
                        <span class="block text-yellow-400">Bobayam</span>
                        bola - bola Ayam
                        <span class="relative inline-block text-yellow-400">
                            Lumer Keju
                            <svg aria-hidden="true" class="absolute -bottom-1.5 left-0 h-3 w-full text-yellow-400" viewBox="0 0 160 14" fill="none" preserveAspectRatio="none">
                                <path d="M3 10.5C42 3.5 112 2.5 157 9.5" stroke="currentColor" stroke-width="4.5" stroke-linecap="round" />
                            </svg>
                        </span>
                    </h1>

                    <p class="mt-5 max-w-lg text-sm leading-relaxed text-white/85 sm:text-base">
                        Nikmati perpaduan daging ayam pilihan yang juicy, balutan tepung renyah keemasan, dan lelehan keju melimpah di setiap gigitan.
                    </p>

                    <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                        <a href="#produk"
                            class="inline-flex w-full items-center justify-center rounded-xl bg-yellow-400 px-6 py-3 text-sm font-semibold text-red-950 transition hover:bg-yellow-300 sm:w-auto">
                            Lihat Produk
                        </a>
                        <a href="#tentang"
                            class="inline-flex w-full items-center justify-center rounded-xl bg-white px-6 py-3 text-sm font-semibold text-red-950 transition hover:bg-red-50 sm:w-auto">
                            Tentang Bobayam
                        </a>
                    </div>

                    <div class="mt-8 grid max-w-sm grid-cols-3 gap-4 border-t border-white/15 pt-5">
                        <div>
                            <p class="text-lg font-extrabold text-yellow-400 sm:text-xl">100%</p>
                            <p class="text-xs font-medium text-white/80">Ayam Pilihan</p>
                        </div>
                        <div>
                            <p class="text-lg font-extrabold text-yellow-400 sm:text-xl">Ekstra</p>
                            <p class="text-xs font-medium text-white/80">Keju Lumer</p>
                        </div>
                        <div>
                            <p class="text-lg font-extrabold text-yellow-400 sm:text-xl">Fresh</p>
                            <p class="text-xs font-medium text-white/80">Setiap Hari</p>
                        </div>
                    </div>
                </div>

                <div class="relative order-1 flex items-center justify-center lg:order-2">
                    <svg aria-hidden="true" class="pointer-events-none absolute left-6 top-4 h-7 w-7 text-white sm:left-12 sm:h-9 sm:w-9" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 0L14.8 9.2L24 12L14.8 14.8L12 24L9.2 14.8L0 12L9.2 9.2L12 0Z" />
                    </svg>
                    <svg aria-hidden="true" class="pointer-events-none absolute bottom-6 right-8 h-5 w-5 text-white sm:right-14 sm:h-7 sm:w-7" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 0L14.8 9.2L24 12L14.8 14.8L12 24L9.2 14.8L0 12L9.2 9.2L12 0Z" />
                    </svg>
                    <img src="{{ asset('logo.svg') }}" alt="Logo Bobayam bola - bola Ayam Lumer Isi Keju"
                        class="relative h-40 w-40 object-contain drop-shadow-lg sm:h-52 sm:w-52 lg:h-80 lg:w-80">
                </div>
            </div>
        </section>

        <section id="tentang" class="relative py-14 text-white lg:py-16">
            <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr]">
                <div class="relative order-1 flex items-center justify-center">
                    <img src="{{ asset('maskot.png') }}" alt="Maskot Bobayam"
                        class="mx-auto h-64 w-64 max-w-full object-contain sm:h-80 sm:w-80 lg:h-96 lg:w-96">
                </div>

                <div class="relative order-2">
                    <span aria-hidden="true"
                        class="pointer-events-none block select-none text-5xl font-extrabold uppercase tracking-widest text-transparent [-webkit-text-stroke:1.5px_rgba(255,255,255,0.14)] sm:text-6xl">
                        Bobayam
                    </span>
                    <div class="mt-4 flex items-center gap-3">
                        <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                            Kenalan Sama <span class="text-yellow-300">Bobayam</span>!
                        </h2>
                        <svg aria-hidden="true" class="h-6 w-6 shrink-0 text-white" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0L14.8 9.2L24 12L14.8 14.8L12 24L9.2 14.8L0 12L9.2 9.2L12 0Z" />
                        </svg>
                    </div>
                    <p class="mt-4 text-base leading-relaxed text-red-100">
                        <strong class="text-white">Bobayam</strong> hadir sebagai camilan kekinian <em>bola - bola ayam lumer isi keju</em> yang dibuat dari daging ayam giling segar, bumbu racikan spesial, dan isian keju melimpah yang langsung meleleh saat digigit.
                    </p>
                    <p class="mt-3 text-base leading-relaxed text-red-100">
                        Cocok dinikmati kapan saja - baik hangat langsung dari penggorengan maupun sebagai stok camilan praktis di rumah bersama keluarga dan teman.
                    </p>

                    <div class="mt-8 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-yellow-300/60 bg-white p-4 shadow-sm">
                            <h3 class="flex items-center gap-2 font-bold text-red-700">
                                <i class="fa-solid fa-cookie-bite text-yellow-500"></i>
                                <span>Bubble Crumb</span>
                            </h3>
                            <p class="mt-1 text-sm text-gray-600">Balutan bubble crumb renyah keemasan yang kriuk tahan lama di setiap gigitan.</p>
                        </div>
                        <div class="rounded-2xl border border-yellow-300/60 bg-white p-4 shadow-sm">
                            <h3 class="flex items-center gap-2 font-bold text-red-700">
                                <i class="fa-solid fa-cheese text-yellow-500"></i>
                                <span>Keju Super Lumer</span>
                            </h3>
                            <p class="mt-1 text-sm text-gray-600">Isian keju padat yang meleleh sempurna saat hangat.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @php
            $products = \App\Models\Menu::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();
        @endphp

        <section id="produk" class="relative py-14 lg:py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="relative mx-auto max-w-2xl text-center">
                    <span aria-hidden="true"
                        class="pointer-events-none block select-none text-5xl font-extrabold uppercase tracking-widest text-transparent [-webkit-text-stroke:1.5px_rgba(255,255,255,0.14)] sm:text-7xl">
                        Menu Produk
                    </span>
                    <div class="mt-4 flex items-center justify-center gap-3">
                        <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-white sm:h-6 sm:w-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0L14.8 9.2L24 12L14.8 14.8L12 24L9.2 14.8L0 12L9.2 9.2L12 0Z" />
                        </svg>
                        <h2 class="text-2xl font-extrabold text-white sm:text-3xl">
                            Pilih Varian <span class="text-yellow-300">Bobayam</span> Favoritmu
                        </h2>
                        <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-white sm:h-6 sm:w-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0L14.8 9.2L24 12L14.8 14.8L12 24L9.2 14.8L0 12L9.2 9.2L12 0Z" />
                        </svg>
                    </div>
                    <p class="relative mt-2 text-sm text-red-100 sm:text-base">
                        Semua varian dibuat fresh dengan bola - bola ayam lumer isi keju berkualitas.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mt-10 flex items-start gap-3 rounded-2xl border border-yellow-300 bg-yellow-50 px-4 py-3 text-sm font-semibold text-red-900">
                        <i class="fa-solid fa-circle-info mt-0.5"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <div class="mt-10 grid gap-6 sm:grid-cols-2 sm:gap-7 lg:grid-cols-4">
                    @foreach ($products as $product)
                        <article
                            class="group flex h-full flex-col overflow-hidden rounded-3xl border border-yellow-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-yellow-400">
                            <div class="relative aspect-[4/3] w-full overflow-hidden bg-yellow-50/70 {{ $product->photo_path ? '' : 'p-8' }}">
                                <img src="{{ $product->photoUrl() }}" alt="{{ $product->name }}" loading="lazy"
                                    class="h-full w-full {{ $product->photo_path ? 'object-cover' : 'object-contain' }} transition duration-500 group-hover:scale-105 {{ $product->is_out_of_stock ? 'opacity-40 grayscale' : '' }}">

                                <div class="absolute inset-x-0 top-0 flex flex-wrap items-start gap-1.5 p-3">
                                    @if ($product->badge)
                                        <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-bold text-red-700 shadow-sm">
                                            {{ $product->badge }}
                                        </span>
                                    @endif
                                    @if ($product->is_out_of_stock)
                                        <span class="rounded-full bg-gray-800 px-3 py-1 text-xs font-bold text-white shadow-sm">
                                            Stok Habis
                                        </span>
                                    @endif
                                </div>

                                @if ($product->portion)
                                    <span class="absolute bottom-3 left-3 rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-semibold text-gray-600 shadow-sm backdrop-blur-sm">
                                        {{ $product->portion }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col p-5">
                                <h3 class="text-lg font-bold leading-snug text-gray-900">{{ $product->name }}</h3>
                                <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-gray-600">{{ $product->description }}</p>

                                <div class="mt-auto flex items-center justify-between gap-3 border-t border-red-50 pt-4">
                                    <span class="text-lg font-extrabold text-red-600">{{ $product->priceLabel() }}</span>
                                    @if ($product->is_out_of_stock)
                                        <span class="rounded-full bg-gray-200 px-4 py-2 text-xs font-bold text-gray-500">
                                            <i class="fa-solid fa-ban mr-1"></i>Stok Habis
                                        </span>
                                    @else
                                        <button type="button" data-order-open data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                            data-price="{{ $product->price }}" data-portion="{{ $product->portion }}"
                                            class="rounded-full bg-red-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-red-700">
                                            <i class="fa-solid fa-bag-shopping mr-1"></i>Pesan
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        @php
            $testimonials = \App\Models\Testimonial::query()
                ->where('is_published', true)
                ->latest()
                ->get();
        @endphp

        <section id="testimoni" class="relative py-14 lg:py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="relative mx-auto max-w-2xl text-center">
                    <span aria-hidden="true"
                        class="pointer-events-none block select-none text-5xl font-extrabold uppercase tracking-widest text-transparent [-webkit-text-stroke:1.5px_rgba(255,255,255,0.14)] sm:text-7xl">
                        Testimoni
                    </span>
                    <div class="mt-4 flex items-center justify-center gap-3">
                        <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-white sm:h-6 sm:w-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0L14.8 9.2L24 12L14.8 14.8L12 24L9.2 14.8L0 12L9.2 9.2L12 0Z" />
                        </svg>
                        <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                            Kata Mereka Tentang <span class="text-yellow-300">Bobayam</span>
                        </h2>
                        <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-white sm:h-6 sm:w-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0L14.8 9.2L24 12L14.8 14.8L12 24L9.2 14.8L0 12L9.2 9.2L12 0Z" />
                        </svg>
                    </div>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($testimonials as $item)
                        <blockquote class="flex h-full flex-col justify-between rounded-3xl border border-yellow-200 bg-white p-6 shadow-sm">
                            <div>
                                <div class="flex gap-1 text-yellow-400" aria-label="Rating {{ $item->rating }} dari 5">
                                    @for ($i = 0; $i < $item->rating; $i++)
                                        <i class="fa-solid fa-star text-sm"></i>
                                    @endfor
                                </div>
                                <p class="mt-4 text-sm leading-relaxed text-gray-700">"{{ $item->quote }}"</p>
                            </div>
                            <footer class="mt-6 flex items-center gap-3 border-t border-yellow-100 pt-4">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-600 text-sm font-bold text-white">
                                    {{ strtoupper(substr($item->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">{{ $item->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $item->role }}</p>
                                </div>
                            </footer>
                        </blockquote>
                    @endforeach
                </div>
            </div>
        </section>

        @php
            $faqs = [
                [
                    'q' => 'Apa itu Bobayam?',
                    'a' => 'Bobayam adalah camilan bola - bola ayam lumer isi keju yang dibuat dari daging ayam pilihan, balutan tepung krispi, dan isian keju yang meleleh saat dinikmati.',
                ],
                [
                    'q' => 'Apakah tersedia dalam bentuk siap santap dan frozen?',
                    'a' => 'Ya! Kamu bisa memesan Bobayam dalam kondisi hangat siap santap maupun kemasan frozen untuk disimpan di freezer dan digoreng kapan saja.',
                ],
                [
                    'q' => 'Bagaimana cara memasak Bobayam versi frozen agar kejunya tetap lumer?',
                    'a' => 'Diamkan Bobayam di suhu ruang sekitar 10 menit, lalu goreng dengan api sedang hingga kuning keemasan (3-5 menit). Kejunya akan langsung lumer sempurna.',
                ],
                [
                    'q' => 'Apakah Bobayam menerima pesanan untuk acara atau reseller?',
                    'a' => 'Tentu, kami melayani pemesanan paket acara, arisan, maupun kemitraan dengan harga khusus untuk pembelian dalam jumlah banyak.',
                ],
            ];
        @endphp

        <section id="faq" class="relative py-14 pb-20 lg:py-16 lg:pb-24">
            <div class="mx-auto max-w-3xl px-4 sm:px-6">
                <div class="relative text-center">
                    <span aria-hidden="true"
                        class="pointer-events-none block select-none text-5xl font-extrabold uppercase tracking-widest text-transparent [-webkit-text-stroke:1.5px_rgba(255,255,255,0.14)] sm:text-7xl">
                        Tanya Jawab
                    </span>
                    <div class="mt-4 flex items-center justify-center gap-3">
                        <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-white sm:h-6 sm:w-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0L14.8 9.2L24 12L14.8 14.8L12 24L9.2 14.8L0 12L9.2 9.2L12 0Z" />
                        </svg>
                        <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                            Pertanyaan yang Sering <span class="text-yellow-300">Ditanyakan</span>
                        </h2>
                        <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-white sm:h-6 sm:w-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0L14.8 9.2L24 12L14.8 14.8L12 24L9.2 14.8L0 12L9.2 9.2L12 0Z" />
                        </svg>
                    </div>
                </div>

                <div class="mt-10 space-y-4">
                    @foreach ($faqs as $index => $faq)
                        <div class="faq-card overflow-hidden rounded-2xl border border-yellow-200 bg-white shadow-sm transition hover:border-yellow-400">
                            <button type="button"
                                class="faq-toggle flex w-full items-center justify-between gap-4 px-6 py-5 text-left font-bold text-gray-900 focus:outline-none"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                <span>{{ $faq['q'] }}</span>
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-yellow-100 text-red-600 transition-transform duration-200 {{ $index === 0 ? 'rotate-180' : '' }}">
                                    <i class="fa-solid fa-chevron-down text-xs"></i>
                                </span>
                            </button>
                            <div class="faq-content {{ $index === 0 ? '' : 'hidden' }} border-t border-red-50 px-6 pb-5 pt-3 text-sm leading-relaxed text-gray-600">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        @include('partials.order-modal')
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.faq-toggle').forEach((button) => {
                button.addEventListener('click', () => {
                    const card = button.closest('.faq-card');
                    const content = card?.querySelector('.faq-content');
                    const iconWrap = button.querySelector('span:last-child');
                    const isExpanded = button.getAttribute('aria-expanded') === 'true';

                    button.setAttribute('aria-expanded', String(!isExpanded));
                    content?.classList.toggle('hidden', isExpanded);
                    iconWrap?.classList.toggle('rotate-180', !isExpanded);
                });
            });
        });
    </script>
@endpush
