@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @php
            $stats = [
                ['label' => 'Menu', 'value' => $menuCount, 'icon' => 'fa-solid fa-bowl-food', 'href' => route('admin.menus.index')],
                ['label' => 'Testimoni', 'value' => $testimonialCount, 'icon' => 'fa-solid fa-comment-dots', 'href' => route('admin.testimonials.index')],
                ['label' => 'Pesanan', 'value' => $orderCount, 'icon' => 'fa-solid fa-receipt', 'href' => route('admin.orders.index')],
                ['label' => 'Pesanan Baru', 'value' => $newOrderCount, 'icon' => 'fa-solid fa-bell', 'href' => route('admin.orders.index')],
            ];
        @endphp

        @foreach ($stats as $stat)
            <a href="{{ $stat['href'] }}"
                class="group rounded-2xl border border-yellow-200 bg-white p-5 transition hover:border-yellow-400 hover:shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-red-900/50">{{ $stat['label'] }}</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-yellow-400 text-red-900">
                        <i class="{{ $stat['icon'] }} text-sm"></i>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-extrabold">{{ $stat['value'] }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-6 rounded-2xl border border-yellow-200 bg-white">
        <div class="flex items-center justify-between border-b border-yellow-100 px-5 py-4">
            <h2 class="font-bold">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-red-700 hover:underline">Lihat semua</a>
        </div>

        @if ($latestOrders->isEmpty())
            <p class="px-5 py-8 text-center text-sm text-red-900/60">Belum ada pesanan.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[560px] text-sm">
                    <thead class="bg-yellow-50 text-left text-xs uppercase tracking-wider text-red-900/60">
                        <tr>
                            <th class="px-5 py-3 font-bold">Pemesan</th>
                            <th class="px-5 py-3 font-bold">Item</th>
                            <th class="px-5 py-3 font-bold">Total</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-yellow-100">
                        @foreach ($latestOrders as $order)
                            <tr>
                                <td class="px-5 py-3 font-semibold">{{ $order->customer_name }}</td>
                                <td class="max-w-[260px] truncate px-5 py-3 text-red-900/70">{{ $order->items }}</td>
                                <td class="px-5 py-3 font-semibold">{{ $order->totalLabel() }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex rounded-full bg-yellow-100 px-2.5 py-1 text-xs font-bold text-red-800">
                                        {{ $order->statusLabel() }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
