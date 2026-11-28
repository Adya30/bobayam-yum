@extends('layouts.app')

@section('title', 'Tentang Kami - Bobayam')

@section('content')
    <div class="relative overflow-hidden bg-[#7F1D1D]">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 select-none overflow-hidden text-[#580E0E]">
            @for ($i = 0; $i < 40; $i++)
                @php
                    $topPct = number_format(min(98, $i * 2.4 + (($i * 19) % 4)), 2, '.', '');
                    $leftPct = (($i * 31 + ($i % 5) * 13) % 94) + 2;
                    $angle = (($i * 53) % 70) - 35;
                    $sizeClass = match ($i % 3) { 0 => 'h-6 w-6 sm:h-8 sm:w-8', 1 => 'h-5 w-5 sm:h-6 sm:w-6', default => 'h-7 w-7 sm:h-9 sm:w-9' };
                    $faSizeClass = match ($i % 3) { 0 => 'text-xl sm:text-3xl', 1 => 'text-lg sm:text-2xl', default => 'text-2xl sm:text-4xl' };
                @endphp
                <div class="absolute" style="top: {{ $topPct }}%; left: {{ $leftPct }}%; transform: rotate({{ $angle }}deg);">
                    @if ($i % 2 === 0)
                        <svg class="{{ $sizeClass }} fill-current" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><circle cx="9.5" cy="9.5" r="1.2" class="fill-[#7F1D1D]/50" /><circle cx="14.5" cy="11" r="1" class="fill-[#7F1D1D]/50" /><circle cx="11" cy="14.5" r="1.1" class="fill-[#7F1D1D]/50" /></svg>
                    @else
                        <i class="fa-solid fa-cheese {{ $faSizeClass }}"></i>
                    @endif
                </div>
            @endfor
        </div>

        <section class="relative z-20 pt-32 pb-16 text-white lg:pt-36 lg:pb-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="text-center">
                    <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">
                        Kisah di Balik
                        <span class="relative inline-block text-yellow-300">
                            Bobayam
                            <svg aria-hidden="true" class="absolute -bottom-1.5 left-0 h-3 w-full text-yellow-400" viewBox="0 0 160 14" fill="none" preserveAspectRatio="none">
                                <path d="M3 10.5C42 3.5 112 2.5 157 9.5" stroke="currentColor" stroke-width="4.5" stroke-linecap="round" />
                            </svg>
                        </span>
                    </h1>
                    <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-red-100 sm:text-lg">
                        Dari dapur rumahan hingga camilan favorit ribuan pelanggan - perjalanan Bobayam penuh cinta dan lelehan keju.
                    </p>
                </div>
            </div>
        </section>

        <section class="relative z-20 py-14 lg:py-16">
            <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr]">
                <div class="relative flex items-center justify-center">
                    <img src="{{ asset('maskot.png') }}" alt="Maskot Bobayam"
                        class="mx-auto h-64 w-64 max-w-full object-contain sm:h-80 sm:w-80 lg:h-96 lg:w-96">
                </div>

                <div class="text-white">
                    <span aria-hidden="true"
                        class="pointer-events-none block select-none text-5xl font-extrabold uppercase tracking-widest text-transparent [-webkit-text-stroke:1.5px_rgba(255,255,255,0.14)] sm:text-6xl mb-2">
                        Bobayam
                    </span>
                    <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                        Kenalan Sama <span class="text-yellow-300">Bobayam</span>!
                        <svg aria-hidden="true" class="inline h-7 w-7 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0L14.8 9.2L24 12L14.8 14.8L12 24L9.2 14.8L0 12L9.2 9.2L12 0Z" /></svg>
                    </h2>
                    <p class="mt-4 text-base leading-relaxed text-red-100">
                        <strong class="text-white">Bobayam</strong> hadir sebagai camilan kekinian <em>bola - bola ayam lumer isi keju</em> yang dibuat dari daging ayam giling segar, bumbu racikan spesial, dan isian keju melimpah yang langsung meleleh saat digigit.
                    </p>
                    <p class="mt-3 text-base leading-relaxed text-red-100">
                        Bermula dari eksperimen dapur kecil-kecilan di tahun 2022, Bobayam kini telah melayani ribuan pelanggan setia yang tak bisa berhenti ketagihan dengan sensasi lumer kejunya.
                    </p>
                    <p class="mt-3 text-base leading-relaxed text-red-100">
                        Cocok dinikmati kapan saja - baik hangat langsung dari penggorengan maupun sebagai stok camilan praktis di rumah bersama keluarga dan teman.
                    </p>

                    <div class="mt-8 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-yellow-300/60 bg-white p-4 shadow-md shadow-black/15">
                            <h3 class="flex items-center gap-2 font-bold text-red-700">
                                <i class="fa-solid fa-cookie-bite text-yellow-500"></i>
                                <span>Bubble Crumb</span>
                            </h3>
                            <p class="mt-1 text-sm text-gray-600">Balutan bubble crumb renyah keemasan yang kriuk tahan lama di setiap gigitan.</p>
                        </div>
                        <div class="rounded-2xl border border-yellow-300/60 bg-white p-4 shadow-md shadow-black/15">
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

        <section class="relative z-20 py-14 lg:py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="text-center">
                    <h2 class="mt-4 text-3xl font-extrabold text-white sm:text-4xl">
                        Prinsip yang <span class="text-yellow-300">Kami Jaga</span>
                    </h2>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-3">
                    <div class="rounded-3xl border border-yellow-200 bg-white p-6 text-center shadow-sm">
                        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-yellow-400">
                            <i class="fa-solid fa-heart text-2xl text-red-700"></i>
                        </div>
                        <h3 class="text-lg font-bold text-red-700">Keju Lumer</h3>
                        <p class="mt-2 text-sm leading-relaxed text-red-900/70">Setiap bola dibuat dengan tangan penuh kasih, tanpa pengawet berlebih.</p>
                    </div>
                    <div class="rounded-3xl border border-yellow-200 bg-white p-6 text-center shadow-sm">
                        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-yellow-400">
                            <i class="fa-solid fa-award text-2xl text-red-700"></i>
                        </div>
                        <h3 class="text-lg font-bold text-red-700">Bahan Berkualitas</h3>
                        <p class="mt-2 text-sm leading-relaxed text-red-900/70">Menggunakan daging ayam segar pilihan dan keju premium setiap harinya.</p>
                    </div>
                    <div class="rounded-3xl border border-yellow-200 bg-white p-6 text-center shadow-sm">
                        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-yellow-400">
                            <i class="fa-solid fa-users text-2xl text-red-700"></i>
                        </div>
                        <h3 class="text-lg font-bold text-red-700">Untuk Semua</h3>
                        <p class="mt-2 text-sm leading-relaxed text-red-900/70">Camilan yang terjangkau namun tetap premium untuk semua kalangan.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative z-20 pb-20 pt-6">
            <div class="mx-auto max-w-2xl px-4 text-center sm:px-6">
                <h2 class="text-2xl font-extrabold text-white sm:text-3xl">Siap Icip <span class="text-yellow-300">Bobayam</span>?</h2>
                <p class="mt-3 text-red-100">Langsung pesan sekarang dan rasakan sensasi lumer kejunya!</p>
                <div class="mt-6 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="{{ url('/produk') }}"
                        class="inline-flex w-full items-center justify-center rounded-xl bg-yellow-400 px-7 py-3 text-sm font-semibold text-red-950 transition hover:bg-yellow-300 sm:w-auto">
                        Lihat Produk
                    </a>
                    <a href="{{ url('/our-team') }}"
                        class="inline-flex w-full items-center justify-center rounded-xl bg-white px-7 py-3 text-sm font-semibold text-red-950 transition hover:bg-red-50 sm:w-auto">
                        Kenali Tim Kami
                    </a>
                </div>
            </div>
        </section>
    </div>
@endsection
