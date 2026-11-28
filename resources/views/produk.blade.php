@extends('layouts.app')

@section('title', 'Produk - Bobayam')

@section('content')
    @php
        $products = \App\Models\Menu::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $palette = [
            ['color' => 'bg-yellow-100', 'badge' => 'bg-yellow-100 text-red-700'],
            ['color' => 'bg-red-50', 'badge' => 'bg-red-100 text-red-700'],
            ['color' => 'bg-orange-50', 'badge' => 'bg-orange-100 text-orange-700'],
            ['color' => 'bg-yellow-50', 'badge' => 'bg-green-100 text-green-700'],
        ];
    @endphp

    <div class="relative overflow-hidden bg-[#7F1D1D]">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 select-none overflow-hidden text-[#580E0E]">
            @for ($i = 0; $i < 36; $i++)
                @php
                    $topPct  = number_format(min(98, $i * 2.7 + (($i * 13) % 5)), 2, '.', '');
                    $leftPct = (($i * 29 + ($i % 4) * 17) % 92) + 3;
                    $angle   = (($i * 61) % 70) - 35;
                    $sz      = match ($i % 3) { 0 => 'text-xl sm:text-3xl', 1 => 'text-lg sm:text-2xl', default => 'text-2xl sm:text-4xl' };
                    $svgSz   = match ($i % 3) { 0 => 'h-6 w-6 sm:h-8 sm:w-8', 1 => 'h-5 w-5 sm:h-6 sm:w-6', default => 'h-7 w-7 sm:h-9 sm:w-9' };
                @endphp
                <div class="absolute" style="top: {{ $topPct }}%; left: {{ $leftPct }}%; transform: rotate({{ $angle }}deg);">
                    @if ($i % 2 === 0)
                        <svg class="{{ $svgSz }} fill-current" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><circle cx="9.5" cy="9.5" r="1.2" class="fill-[#7F1D1D]/50" /></svg>
                    @else
                        <i class="fa-solid fa-cheese {{ $sz }}"></i>
                    @endif
                </div>
            @endfor
        </div>

        <section class="relative z-20 pt-32 pb-16 text-white lg:pt-36 lg:pb-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 text-center">
                <h1 class="mt-4 text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                    Pilih Varian
                    <span class="text-yellow-300">Bobayam</span>
                    Favoritmu
                    <svg aria-hidden="true" class="inline h-8 w-8 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0L14.8 9.2L24 12L14.8 14.8L12 24L9.2 14.8L0 12L9.2 9.2L12 0Z" /></svg>
                </h1>
                <p class="mx-auto mt-4 max-w-xl text-base text-red-100 sm:text-lg">
                    Semua varian dibuat fresh setiap hari dengan bola - bola ayam lumer isi keju berkualitas.
                </p>
            </div>
        </section>

        <section class="relative z-20 pb-24">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($products as $product)
                        @php $tone = $palette[$loop->index % count($palette)]; @endphp
                        <article
                            class="group flex flex-col justify-between rounded-3xl border border-yellow-200 bg-white p-5 shadow-xl shadow-black/20 transition duration-300 hover:-translate-y-2 hover:border-yellow-400 hover:shadow-yellow-400/20">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    @if ($product->badge)
                                        <span class="rounded-full {{ $tone['badge'] }} px-3 py-1 text-xs font-bold">
                                            {{ $product->badge }}
                                        </span>
                                    @endif
                                    <span class="text-xs font-semibold text-gray-400">{{ $product->portion }}</span>
                                </div>

                                <div class="my-5 flex h-36 items-center justify-center rounded-2xl {{ $tone['color'] }} p-3 transition duration-300 group-hover:scale-105">
                                    <img src="{{ $product->photoUrl() }}" alt="{{ $product->name }}"
                                        class="h-24 w-24 rounded-xl {{ $product->photo_path ? 'object-cover' : 'object-contain' }} transition duration-300 group-hover:scale-110">
                                </div>

                                <h3 class="text-lg font-bold text-gray-900">{{ $product->name }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $product->description }}</p>
                            </div>

                            <div class="mt-6 flex items-center justify-between border-t border-red-50 pt-4">
                                <span class="text-xl font-extrabold text-red-600">{{ $product->priceLabel() }}</span>
                                <a href="{{ url('/kontak') }}"
                                    class="rounded-full bg-red-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-red-700">
                                    Info Order
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
@endsection
