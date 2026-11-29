@extends('admin.layouts.app')

@section('title', 'Pesanan')
@section('heading', 'Data Pesanan')
@section('subheading', 'Catat dan kelola pesanan yang masuk.')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm font-medium text-yellow-100/80">{{ $orders->count() }} pesanan tercatat.</p>
        <a href="{{ route('admin.orders.create') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-700">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Pesanan</span>
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-yellow-200 bg-white">
        @if ($orders->isEmpty())
            <p class="px-5 py-10 text-center text-sm text-red-900/60">Belum ada pesanan.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[880px] text-sm">
                    <thead class="bg-yellow-50 text-left text-xs uppercase tracking-wider text-red-900/60">
                        <tr>
                            <th class="px-5 py-3 font-bold">Pemesan</th>
                            <th class="px-5 py-3 font-bold">Kontak</th>
                            <th class="px-5 py-3 font-bold">Item</th>
                            <th class="px-5 py-3 font-bold">Total</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                            <th class="px-5 py-3 font-bold">Tanggal</th>
                            <th class="px-5 py-3 text-right font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-yellow-100">
                        @foreach ($orders as $order)
                            <tr>
                                <td class="px-5 py-3">
                                    <p class="font-bold">{{ $order->customer_name }}</p>
                                    @if ($order->address)
                                        <p class="text-xs text-red-900/60">{{ $order->address }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-red-900/70">{{ $order->phone }}</td>
                                <td class="max-w-[250px] px-5 py-3 text-red-900/70">
                                    <span class="line-clamp-2">{{ $order->items }}</span>
                                </td>
                                <td class="px-5 py-3 font-semibold">{{ $order->totalLabel() }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex rounded-full bg-yellow-100 px-2.5 py-1 text-xs font-bold text-red-800">
                                        {{ $order->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-xs text-red-900/60">{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.orders.edit', $order) }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-yellow-300 px-3 py-1.5 text-xs font-bold text-red-900 transition hover:bg-yellow-100">
                                            <i class="fa-solid fa-pen"></i> Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.orders.destroy', $order) }}"
                                            data-confirm="Hapus pesanan dari {{ $order->customer_name }}?"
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

            @if ($orders->hasPages())
                <div class="border-t border-yellow-100 px-5 py-4">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
