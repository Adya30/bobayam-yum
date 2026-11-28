@extends('admin.layouts.app')

@section('title', 'Informasi Kontak')
@section('heading', 'Informasi Kontak')
@section('subheading', 'Data ini tampil di halaman Kontak dan footer situs.')

@section('content')
    @php
        $cards = [
            [
                'label' => 'WhatsApp',
                'icon' => 'fa-brands fa-whatsapp',
                'value' => $values['contact_whatsapp'],
                'href' => filled($values['contact_whatsapp'])
                    ? 'https://wa.me/' . preg_replace('/\D/', '', (string) $values['contact_whatsapp'])
                    : null,
            ],
            [
                'label' => 'Instagram',
                'icon' => 'fa-brands fa-instagram',
                'value' => $values['contact_instagram'],
                'href' => filled($values['contact_instagram'])
                    ? 'https://instagram.com/' . ltrim((string) $values['contact_instagram'], '@')
                    : null,
            ],
            [
                'label' => 'Email',
                'icon' => 'fa-solid fa-envelope',
                'value' => $values['contact_email'],
                'href' => filled($values['contact_email']) ? 'mailto:' . $values['contact_email'] : null,
            ],
        ];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-red-900/60">Informasi kontak yang tampil di situs publik.</p>
        <a href="{{ route('admin.contact.edit') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-700">
            <i class="fa-solid fa-pen-to-square"></i>
            <span>Edit Informasi</span>
        </a>
    </div>

    <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($cards as $card)
            <div class="flex flex-col rounded-2xl border border-yellow-200 bg-white p-5">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-yellow-400 text-red-900">
                        <i class="{{ $card['icon'] }}"></i>
                    </span>
                    <p class="text-xs font-bold uppercase tracking-wider text-red-900/50">{{ $card['label'] }}</p>
                </div>

                @if (filled($card['value']))
                    <p class="mt-4 break-words text-lg font-extrabold">{{ $card['value'] }}</p>
                    <a href="{{ $card['href'] }}" target="_blank" rel="noopener"
                        class="mt-auto pt-4 text-xs font-bold text-red-700 hover:underline">
                        Buka tautan <i class="fa-solid fa-arrow-up-right-from-square ml-1 text-[10px]"></i>
                    </a>
                @else
                    <p class="mt-4 text-lg font-extrabold text-red-900/40">Belum diatur</p>
                    <p class="mt-auto pt-4 text-xs text-red-900/50">Tambahkan lewat tombol edit.</p>
                @endif
            </div>
        @endforeach
    </div>
@endsection
