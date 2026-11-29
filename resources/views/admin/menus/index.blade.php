@extends('admin.layouts.app')

@section('title', 'Menu')
@section('heading', 'Menu')
@section('subheading', 'Kelola daftar menu produk Bobayam beserta foto.')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm font-medium text-yellow-100/80">{{ $menus->count() }} menu terdaftar.</p>
        <a href="{{ route('admin.menus.create') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-700">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Menu</span>
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-yellow-200 bg-white">
        @if ($menus->isEmpty())
            <p class="px-5 py-10 text-center text-sm text-red-900/60">Belum ada menu. Tambahkan menu pertama kamu.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-sm">
                    <thead class="bg-yellow-50 text-left text-xs uppercase tracking-wider text-red-900/60">
                        <tr>
                            <th class="px-5 py-3 font-bold">Foto</th>
                            <th class="px-5 py-3 font-bold">Nama</th>
                            <th class="px-5 py-3 font-bold">Harga</th>
                            <th class="px-5 py-3 font-bold">Isi</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                            <th class="px-5 py-3 text-right font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-yellow-100">
                        @foreach ($menus as $menu)
                            <tr>
                                <td class="px-5 py-3">
                                    <img src="{{ $menu->photoUrl() }}" alt="{{ $menu->name }}"
                                        class="h-14 w-14 rounded-xl border border-yellow-200 bg-yellow-50 object-cover">
                                </td>
                                <td class="px-5 py-3">
                                    <p class="font-bold">{{ $menu->name }}</p>
                                    @if ($menu->badge)
                                        <span class="mt-1 inline-flex rounded-full bg-yellow-100 px-2 py-0.5 text-[11px] font-bold text-red-800">
                                            {{ $menu->badge }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 font-semibold">{{ $menu->priceLabel() }}</td>
                                <td class="px-5 py-3 text-red-900/70">{{ $menu->portion ?: '-' }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $menu->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-700' }}">
                                            {{ $menu->is_active ? 'Tampil' : 'Disembunyikan' }}
                                        </span>
                                        @if ($menu->is_out_of_stock)
                                            <span class="inline-flex rounded-full bg-gray-800 px-2.5 py-1 text-xs font-bold text-white">
                                                Stok habis
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.menus.edit', $menu) }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-yellow-300 px-3 py-1.5 text-xs font-bold text-red-900 transition hover:bg-yellow-100">
                                            <i class="fa-solid fa-pen"></i> Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}"
                                            data-confirm="Hapus menu {{ $menu->name }}?"
                                            onsubmit="return confirm(this.dataset.confirm)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg bg-red-600 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-red-700">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
