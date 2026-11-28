@extends('layouts.app')

@section('title', 'Our Team - Bobayam')

@section('content')
    @php
        $team = [
            [
                'name'   => 'Ahmad Fauzi',
                'role'   => 'Chief Executive Officer',
                'abbr'   => 'CEO',
                'img'    => 'ceo.png',
                'quote'  => 'Mimpi kami sederhana: setiap orang berhak menikmati camilan lezat yang terjangkau.',
                'icon'   => 'fa-solid fa-crown',
                'color'  => 'from-yellow-400 to-orange-400',
                'ring'   => 'ring-yellow-400',
                'socials' => [
                    ['icon' => 'fa-brands fa-instagram', 'href' => '#'],
                    ['icon' => 'fa-brands fa-linkedin',  'href' => '#'],
                ],
            ],
            [
                'name'   => 'Sari Dewi',
                'role'   => 'Chief Operating Officer',
                'abbr'   => 'COO',
                'img'    => 'coo.png',
                'quote'  => 'Operasi yang rapi adalah fondasi kepuasan pelanggan yang sesungguhnya.',
                'icon'   => 'fa-solid fa-gears',
                'color'  => 'from-red-500 to-rose-500',
                'ring'   => 'ring-red-400',
                'socials' => [
                    ['icon' => 'fa-brands fa-instagram', 'href' => '#'],
                    ['icon' => 'fa-brands fa-linkedin',  'href' => '#'],
                ],
            ],
            [
                'name'   => 'Budi Santoso',
                'role'   => 'Chief Marketing Officer',
                'abbr'   => 'CMO',
                'img'    => 'cmo.png',
                'quote'  => 'Produk terbaik tetap membutuhkan cerita yang menyentuh hati pelanggan.',
                'icon'   => 'fa-solid fa-bullhorn',
                'color'  => 'from-orange-400 to-yellow-500',
                'ring'   => 'ring-orange-400',
                'socials' => [
                    ['icon' => 'fa-brands fa-instagram', 'href' => '#'],
                    ['icon' => 'fa-brands fa-tiktok',    'href' => '#'],
                ],
            ],
            [
                'name'   => 'Rina Puspita',
                'role'   => 'Chief Financial Officer',
                'abbr'   => 'CFO',
                'img'    => 'cfo.png',
                'quote'  => 'Keuangan yang sehat adalah bahan bakar pertumbuhan Bobayam yang berkelanjutan.',
                'icon'   => 'fa-solid fa-chart-line',
                'color'  => 'from-emerald-500 to-teal-500',
                'ring'   => 'ring-emerald-400',
                'socials' => [
                    ['icon' => 'fa-brands fa-linkedin',  'href' => '#'],
                ],
            ],
            [
                'name'   => 'Dimas Nugroho',
                'role'   => 'Chief Technology Officer',
                'abbr'   => 'CTO',
                'img'    => 'cto.png',
                'quote'  => 'Teknologi yang tepat membuat pengalaman pesan Bobayam semakin mudah dan menyenangkan.',
                'icon'   => 'fa-solid fa-microchip',
                'color'  => 'from-blue-500 to-indigo-500',
                'ring'   => 'ring-blue-400',
                'socials' => [
                    ['icon' => 'fa-brands fa-github',    'href' => '#'],
                    ['icon' => 'fa-brands fa-linkedin',  'href' => '#'],
                ],
            ],
        ];
    @endphp

    <div class="relative min-h-screen overflow-hidden bg-[#7F1D1D]">
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full text-white opacity-[0.05]">
            <defs>
                <pattern id="team-grid-lines" width="56" height="56" patternUnits="userSpaceOnUse">
                    <path d="M56 0H0V56" fill="none" stroke="currentColor" stroke-width="1" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#team-grid-lines)" />
        </svg>

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 select-none overflow-hidden text-[#580E0E]">
            @for ($i = 0; $i < 30; $i++)
                @php
                    $topPct  = number_format(min(98, $i * 3.2 + (($i * 19) % 6)), 2, '.', '');
                    $leftPct = (($i * 37 + ($i % 5) * 11) % 90) + 4;
                    $angle   = (($i * 47) % 60) - 30;
                    $sz      = match ($i % 3) { 0 => 'text-xl sm:text-2xl', 1 => 'text-lg sm:text-xl', default => 'text-2xl sm:text-3xl' };
                @endphp
                <div class="absolute opacity-70" style="top: {{ $topPct }}%; left: {{ $leftPct }}%; transform: rotate({{ $angle }}deg);">
                    @if ($i % 2 === 0)
                        <svg class="h-6 w-6 sm:h-8 sm:w-8 fill-current" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><circle cx="9.5" cy="9.5" r="1.2" class="fill-[#7F1D1D]/50" /></svg>
                    @else
                        <i class="fa-solid fa-cheese {{ $sz }}"></i>
                    @endif
                </div>
            @endfor
        </div>

        <section class="relative z-20 pt-32 pb-10 text-center text-white lg:pt-36">
            <div class="mx-auto max-w-4xl px-4 sm:px-6">
                <h1 class="mt-4 text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                    Tim Hebat di Balik
                    <span class="relative inline-block text-yellow-300">
                        Bobayam
                        <svg aria-hidden="true" class="absolute -bottom-1.5 left-0 h-3 w-full text-yellow-400" viewBox="0 0 160 14" fill="none" preserveAspectRatio="none">
                            <path d="M3 10.5C42 3.5 112 2.5 157 9.5" stroke="currentColor" stroke-width="4.5" stroke-linecap="round" />
                        </svg>
                    </span>
                </h1>
                <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-red-100 sm:text-lg">
                    Orang-orang berdedikasi yang setiap hari bekerja keras mewujudkan cita rasa terbaik untuk kamu.
                </p>
            </div>
        </section>

        <section class="relative z-20 py-10 pb-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">

                <div class="grid items-start gap-6 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach ($team as $member)
                        <div class="flex justify-center">
                            @if (file_exists(public_path($member['img'])))
                                <img src="{{ asset($member['img']) }}" alt="{{ $member['name'] }}"
                                    class="aspect-[760/1145] w-full max-w-64 rounded-2xl object-cover object-top">
                            @else
                                <div class="flex aspect-[760/1145] w-full max-w-64 items-center justify-center rounded-2xl bg-red-900/70">
                                    <span class="text-4xl font-extrabold text-white">{{ $member['abbr'] }}</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt-16 text-center">
                    <blockquote class="mx-auto max-w-2xl">
                        <i aria-hidden="true" class="fa-solid fa-quote-left text-2xl text-yellow-400"></i>
                        <p class="mt-3 text-lg font-medium italic leading-relaxed text-yellow-50 sm:text-xl">
                            Setiap gigitan yang kamu nikmati lahir dari tangan orang-orang yang percaya bahwa kebahagiaan
                            bisa dibagi dalam satu suapan. Kalau kamu punya semangat yang sama, tempatmu mungkin ada di
                            sini - di dapur, di balik layar, atau di setiap ide besar bersama kami.
                        </p>
                        <footer class="mt-4 text-sm font-bold uppercase tracking-widest text-yellow-300">
                            Tim Bobayam
                        </footer>
                    </blockquote>
                </div>
            </div>
        </section>
    </div>
@endsection
