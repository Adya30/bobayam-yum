@extends('layouts.app')

@section('title', 'Kontak - Bobayam')

@section('content')
    <div class="relative overflow-hidden bg-[#7F1D1D]">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 select-none overflow-hidden text-[#580E0E]">
            @for ($i = 0; $i < 25; $i++)
                @php
                    $topPct  = number_format(min(98, $i * 3.9 + (($i * 17) % 6)), 2, '.', '');
                    $leftPct = (($i * 43 + ($i % 5) * 11) % 90) + 4;
                    $angle   = (($i * 59) % 60) - 30;
                    $sz      = match ($i % 3) { 0 => 'text-xl sm:text-2xl', 1 => 'text-lg sm:text-xl', default => 'text-2xl sm:text-3xl' };
                    $svgSz   = match ($i % 3) { 0 => 'h-5 w-5 sm:h-7 sm:w-7', 1 => 'h-4 w-4 sm:h-6 sm:w-6', default => 'h-6 w-6 sm:h-8 sm:w-8' };
                @endphp
                <div class="absolute opacity-60" style="top: {{ $topPct }}%; left: {{ $leftPct }}%; transform: rotate({{ $angle }}deg);">
                    @if ($i % 2 === 0)
                        <svg class="{{ $svgSz }} fill-current" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><circle cx="9.5" cy="9.5" r="1.2" class="fill-[#7F1D1D]/50" /></svg>
                    @else
                        <i class="fa-solid fa-cheese {{ $sz }}"></i>
                    @endif
                </div>
            @endfor
        </div>

        <section class="relative z-20 pt-32 pb-10 text-white lg:pt-36">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 text-center">
                <h1 class="mt-4 text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                    Kontak
                    <span class="relative inline-block text-yellow-300">
                        Bobayam
                        <svg aria-hidden="true" class="absolute -bottom-1.5 left-0 h-3 w-full text-yellow-400" viewBox="0 0 160 14" fill="none" preserveAspectRatio="none">
                            <path d="M3 10.5C42 3.5 112 2.5 157 9.5" stroke="currentColor" stroke-width="4.5" stroke-linecap="round" />
                        </svg>
                    </span>
                </h1>
                <p class="mx-auto mt-4 max-w-xl text-base text-red-100">
                    Ada pertanyaan, ingin order, atau tertarik kerja sama? Jangan ragu untuk menghubungi kami!
                </p>
            </div>
        </section>

        @php
            $contactWhatsapp = \App\Models\Setting::get('contact_whatsapp', '+62 812-3456-7890');
            $contactInstagram = ltrim((string) \App\Models\Setting::get('contact_instagram', '@bobayam.id'), '@');
            $contactEmail = \App\Models\Setting::get('contact_email', 'hello@bobayam.id');
        @endphp

        <section class="relative z-20 py-10 pb-24">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="mx-auto max-w-2xl">
                    <h2 class="text-center text-2xl font-extrabold text-white">Informasi Kontak</h2>

                    <div class="mt-6 space-y-4">
                        <div class="flex items-start gap-4 rounded-2xl border border-yellow-200 bg-white p-5 shadow-sm">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-yellow-400 text-red-900">
                                <i class="fa-brands fa-whatsapp text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-black">WhatsApp</h3>
                                <p class="mt-0.5 text-sm text-gray-700">Order, tanya-tanya, atau komplain via WA</p>
                                <a href="https://wa.me/{{ preg_replace('/\D/', '', (string) $contactWhatsapp) }}" target="_blank"
                                    class="mt-2 inline-block text-sm font-semibold text-black underline transition hover:text-gray-600">
                                    {{ $contactWhatsapp }}
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 rounded-2xl border border-yellow-200 bg-white p-5 shadow-sm">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-yellow-400 text-red-900">
                                <i class="fa-brands fa-instagram text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-black">Instagram</h3>
                                <p class="mt-0.5 text-sm text-gray-700">Follow & DM kami untuk info promo terbaru</p>
                                <a href="https://instagram.com/{{ $contactInstagram }}" target="_blank"
                                    class="mt-2 inline-block text-sm font-semibold text-black underline transition hover:text-gray-600">
                                    @ {{ $contactInstagram }}
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 rounded-2xl border border-yellow-200 bg-white p-5 shadow-sm">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-yellow-400 text-red-900">
                                <i class="fa-solid fa-envelope text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-black">Email</h3>
                                <p class="mt-0.5 text-sm text-gray-700">Untuk kerja sama bisnis & reseller</p>
                                <a href="mailto:{{ $contactEmail }}"
                                    class="mt-2 inline-block text-sm font-semibold text-black underline transition hover:text-gray-600">
                                    {{ $contactEmail }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
