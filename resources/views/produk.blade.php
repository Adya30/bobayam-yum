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
                    <span class="relative inline-block text-yellow-300">
                        Bobayam
                        <svg aria-hidden="true" class="absolute -bottom-1.5 left-0 h-3 w-full text-yellow-400" viewBox="0 0 160 14" fill="none" preserveAspectRatio="none">
                            <path d="M3 10.5C42 3.5 112 2.5 157 9.5" stroke="currentColor" stroke-width="4.5" stroke-linecap="round" />
                        </svg>
                    </span>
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
                @if ($errors->any())
                    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-yellow-300 bg-yellow-50 px-4 py-3 text-sm font-semibold text-red-900">
                        <i class="fa-solid fa-circle-info mt-0.5"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <div class="grid gap-6 sm:grid-cols-2 sm:gap-7 lg:grid-cols-4">
                    @foreach ($products as $product)
                        @php $tone = $palette[$loop->index % count($palette)]; @endphp
                        <article
                            class="group flex h-full flex-col overflow-hidden rounded-3xl border border-yellow-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-yellow-400">
                            <div class="relative aspect-[4/3] w-full overflow-hidden {{ $tone['color'] }} {{ $product->photo_path ? '' : 'p-8' }}">
                                <img src="{{ $product->photoUrl() }}" alt="{{ $product->name }}" loading="lazy"
                                    class="h-full w-full {{ $product->photo_path ? 'object-cover' : 'object-contain' }} transition duration-500 group-hover:scale-105 {{ $product->is_out_of_stock ? 'opacity-40 grayscale' : '' }}">

                                <div class="absolute inset-x-0 top-0 flex flex-wrap items-start gap-1.5 p-3">
                                    @if ($product->badge)
                                        <span class="rounded-full {{ $tone['badge'] }} px-3 py-1 text-xs font-bold shadow-sm">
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
                                    <span class="text-xl font-extrabold text-red-600">{{ $product->priceLabel() }}</span>
                                    @if ($product->is_out_of_stock)
                                        <button type="button" disabled
                                            class="cursor-not-allowed rounded-full bg-gray-200 px-4 py-2 text-xs font-bold text-gray-500">
                                            <i class="fa-solid fa-ban mr-1"></i>Stok Habis
                                        </button>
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

        @include('partials.order-modal')

    </div>
@endsection
