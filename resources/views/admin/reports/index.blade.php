@extends('admin.layouts.app')

@section('title', 'Laporan Laba Rugi')
@section('heading', 'Laporan Laba Rugi')
@section('subheading', 'Pendapatan dikurangi modal pesanan menjadi laba bersih.')

@section('content')
    @php
        $rupiah = fn (int $value): string => 'Rp ' . number_format($value, 0, ',', '.');
        $isProfit = $profit >= 0;

        $cards = [
            ['label' => 'Pendapatan', 'value' => $rupiah($revenue), 'icon' => 'fa-solid fa-money-bill-trend-up', 'tone' => 'text-gray-900'],
            ['label' => 'Modal / HPP', 'value' => $rupiah($cost), 'icon' => 'fa-solid fa-boxes-stacked', 'tone' => 'text-gray-900'],
            [
                'label' => $isProfit ? 'Laba Bersih' : 'Rugi',
                'value' => $rupiah(abs($profit)),
                'icon' => $isProfit ? 'fa-solid fa-arrow-trend-up' : 'fa-solid fa-arrow-trend-down',
                'tone' => $isProfit ? 'text-green-700' : 'text-red-700',
            ],
            ['label' => 'Pesanan Dihitung', 'value' => (string) $orderCount, 'icon' => 'fa-solid fa-receipt', 'tone' => 'text-gray-900'],
        ];
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as $card)
            <div class="rounded-2xl border border-yellow-200 bg-white p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-red-900/50">{{ $card['label'] }}</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-yellow-400 text-red-900">
                        <i class="{{ $card['icon'] }} text-sm"></i>
                    </span>
                </div>
                <p class="mt-3 text-2xl font-extrabold {{ $card['tone'] }}">{{ $card['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 rounded-2xl border border-yellow-200 bg-white">
        <div class="border-b border-yellow-100 px-5 py-4">
            <h2 class="font-bold">Rincian per Bulan</h2>
        </div>

        @if ($monthly->isEmpty())
            <p class="px-5 py-10 text-center text-sm text-red-900/60">
                Belum ada pesanan yang bisa dihitung. Tambahkan pesanan lewat menu Pesanan.
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-sm">
                    <thead class="bg-yellow-50 text-left text-xs uppercase tracking-wider text-red-900/60">
                        <tr>
                            <th class="px-5 py-3 font-bold">Bulan</th>
                            <th class="px-5 py-3 font-bold">Pesanan</th>
                            <th class="px-5 py-3 font-bold">Pendapatan</th>
                            <th class="px-5 py-3 font-bold">Modal</th>
                            <th class="px-5 py-3 font-bold">Laba / Rugi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-yellow-100">
                        @foreach ($monthly as $row)
                            <tr>
                                <td class="px-5 py-3 font-semibold">{{ $row['month'] }}</td>
                                <td class="px-5 py-3 text-red-900/70">{{ $row['orders'] }}</td>
                                <td class="px-5 py-3 font-semibold">{{ $rupiah($row['revenue']) }}</td>
                                <td class="px-5 py-3 font-semibold">{{ $rupiah($row['cost']) }}</td>
                                <td class="px-5 py-3 font-bold {{ $row['profit'] >= 0 ? 'text-green-700' : 'text-red-700' }}">
                                    {{ $row['profit'] >= 0 ? '+' : '-' }}{{ $rupiah(abs($row['profit'])) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <p class="mt-3 text-xs leading-relaxed text-red-900/50">
        Pesanan berstatus <strong>Dibatalkan</strong> tidak dihitung. Isi kolom Modal / HPP pada form pesanan
        agar angka laba akurat — pesanan tanpa modal dihitung modalnya Rp 0.
    </p>
@endsection
