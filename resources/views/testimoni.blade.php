@extends('layouts.app')

@section('title', 'Testimoni - Bobayam')

@section('content')
    @php
        $testimonials = [
            ['name' => 'Rina Kartika', 'role' => 'Mahasiswi', 'stars' => 5, 'quote' => 'Luarnya renyah banget, pas digigit kejunya langsung lumer di mulut. Bobayam wajib jadi camilan tiap nugas!'],
            ['name' => 'Dimas Pratama', 'role' => 'Pekerja Kantoran', 'stars' => 5, 'quote' => 'Varian Double Mozza dan Pedas Lava juara sih. Rasanya gurih daging ayamnya berasa, nggak cuma tepung.'],
            ['name' => 'Siti Nurhaliza', 'role' => 'Ibu Rumah Tangga', 'stars' => 5, 'quote' => 'Anak-anak suka banget sama Bobayam. Praktis juga kalau beli yang Party Box buat kumpul keluarga di akhir pekan.'],
            ['name' => 'Fajar Hidayat', 'role' => 'Pelajar SMA', 'stars' => 5, 'quote' => 'Beli bareng temen-temen tiap istirahat. Harganya worth it banget buat porsinya, kejunya beneran meleh!'],
            ['name' => 'Mega Lestari', 'role' => 'Content Creator', 'stars' => 5, 'quote' => 'Udah sering cobain bola ayam lain, tapi Bobayam beda! Bubble crumb-nya bikin ketagihan banget.'],
            ['name' => 'Hendri Cahyono', 'role' => 'Pengusaha', 'stars' => 5, 'quote' => 'Pesan Party Box buat snack meeting kantor. Semua tim suka dan langsung minta lagi besoknya!'],
        ];
    @endphp

    <div class="relative overflow-hidden bg-[#7F1D1D]">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 select-none overflow-hidden text-[#580E0E]">
            @for ($i = 0; $i < 30; $i++)
                @php
                    $topPct  = number_format(min(98, $i * 3.2 + (($i * 11) % 5)), 2, '.', '');
                    $leftPct = (($i * 41 + ($i % 6) * 9) % 90) + 4;
                    $angle   = (($i * 57) % 60) - 30;
                    $sz      = match ($i % 3) { 0 => 'text-xl sm:text-2xl', 1 => 'text-lg sm:text-xl', default => 'text-2xl sm:text-3xl' };
                    $svgSz   = match ($i % 3) { 0 => 'h-5 w-5 sm:h-7 sm:w-7', 1 => 'h-4 w-4 sm:h-6 sm:w-6', default => 'h-6 w-6 sm:h-8 sm:w-8' };
                @endphp
                <div class="absolute opacity-70" style="top: {{ $topPct }}%; left: {{ $leftPct }}%; transform: rotate({{ $angle }}deg);">
                    @if ($i % 2 === 0)
                        <svg class="{{ $svgSz }} fill-current" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><circle cx="9.5" cy="9.5" r="1.2" class="fill-[#7F1D1D]/50" /></svg>
                    @else
                        <i class="fa-solid fa-cheese {{ $sz }}"></i>
                    @endif
                </div>
            @endfor
        </div>

        <section class="relative z-20 pt-32 pb-16 text-white lg:pt-36 lg:pb-20">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 text-center">
                <span class="inline-block rounded-full bg-yellow-400 px-4 py-1 text-xs font-bold uppercase tracking-wider text-red-950">
                    Testimoni Pelanggan
                </span>
                <h1 class="mt-4 text-4xl font-extrabold tracking-tight sm:text-5xl">
                    Kata Mereka Tentang
                    <span class="text-yellow-300">Bobayam</span>
                </h1>
                <p class="mx-auto mt-4 max-w-xl text-base text-red-100">
                    Ribuan pelanggan sudah membuktikan kelezatan Bobayam. Berikut beberapa cerita mereka.
                </p>
                <div class="mt-5 flex items-center justify-center gap-2">
                    <div class="flex gap-1 text-yellow-400">
                        @for ($i = 0; $i < 5; $i++)
                            <i class="fa-solid fa-star text-lg"></i>
                        @endfor
                    </div>
                    <span class="text-white font-bold">5.0</span>
                    <span class="text-red-200 text-sm">dari 1.000+ ulasan</span>
                </div>
            </div>
        </section>

        <section class="relative z-20 pb-24">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($testimonials as $item)
                        <blockquote class="group flex flex-col justify-between rounded-3xl border border-yellow-200 bg-white p-6 shadow-xl shadow-black/15 transition duration-300 hover:-translate-y-1 hover:border-yellow-400">
                            <div>
                                <div class="flex gap-1 text-yellow-400" aria-label="Rating {{ $item['stars'] }} dari 5">
                                    @for ($i = 0; $i < $item['stars']; $i++)
                                        <i class="fa-solid fa-star text-sm"></i>
                                    @endfor
                                </div>
                                <p class="mt-4 text-sm leading-relaxed text-gray-700">"{{ $item['quote'] }}"</p>
                            </div>
                            <footer class="mt-6 flex items-center gap-3 border-t border-yellow-100 pt-4">
                                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-red-600 to-red-700 text-sm font-bold text-white shadow">
                                    {{ substr($item['name'], 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">{{ $item['name'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $item['role'] }}</p>
                                </div>
                            </footer>
                        </blockquote>
                    @endforeach
                </div>

                <div class="mt-14 rounded-3xl border border-yellow-200 bg-white p-8 text-center shadow-sm">
                    <svg aria-hidden="true" class="mx-auto mb-3 h-10 w-10 text-yellow-400" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0L14.8 9.2L24 12L14.8 14.8L12 24L9.2 14.8L0 12L9.2 9.2L12 0Z" /></svg>
                    <h2 class="text-2xl font-extrabold text-red-950">Sudah Pernah Icip Bobayam?</h2>
                    <p class="mt-2 text-sm text-red-900/70">Bagikan pengalamanmu dan jadilah bagian dari keluarga Bobayam!</p>
                    <a href="{{ url('/kontak') }}"
                        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-yellow-400 px-7 py-3 text-sm font-bold text-red-950 shadow transition hover:bg-yellow-300">
                        <i class="fa-solid fa-star"></i>
                        Kirim Testimoni
                    </a>
                </div>
            </div>
        </section>
    </div>
@endsection
