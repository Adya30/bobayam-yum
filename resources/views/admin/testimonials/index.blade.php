@extends('admin.layouts.app')

@section('title', 'Testimoni')
@section('heading', 'Testimoni')
@section('subheading', 'Kelola testimoni pelanggan yang tampil di halaman publik.')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm font-medium text-yellow-100/80">{{ $testimonials->count() }} testimoni terdaftar.</p>
        <a href="{{ route('admin.testimonials.create') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-700">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Testimoni</span>
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-yellow-200 bg-white">
        @if ($testimonials->isEmpty())
            <p class="px-5 py-10 text-center text-sm text-red-900/60">Belum ada testimoni.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-sm">
                    <thead class="bg-yellow-50 text-left text-xs uppercase tracking-wider text-red-900/60">
                        <tr>
                            <th class="px-5 py-3 font-bold">Nama</th>
                            <th class="px-5 py-3 font-bold">Peran</th>
                            <th class="px-5 py-3 font-bold">Testimoni</th>
                            <th class="px-5 py-3 font-bold">Rating</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                            <th class="px-5 py-3 text-right font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-yellow-100">
                        @foreach ($testimonials as $testimonial)
                            <tr>
                                <td class="px-5 py-3 font-bold">{{ $testimonial->name }}</td>
                                <td class="px-5 py-3 text-red-900/70">{{ $testimonial->role ?: '-' }}</td>
                                <td class="max-w-[280px] px-5 py-3 text-red-900/70">
                                    <span class="line-clamp-2">{{ $testimonial->quote }}</span>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1 font-semibold text-yellow-600">
                                        <i class="fa-solid fa-star text-xs"></i>
                                        {{ $testimonial->rating }}/5
                                    </span>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $testimonial->is_published ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-700' }}">
                                        {{ $testimonial->is_published ? 'Tampil' : 'Disembunyikan' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-yellow-300 px-3 py-1.5 text-xs font-bold text-red-900 transition hover:bg-yellow-100">
                                            <i class="fa-solid fa-pen"></i> Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}"
                                            data-confirm="Hapus testimoni dari {{ $testimonial->name }}?"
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
