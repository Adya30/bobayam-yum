<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()
            ->where('status', '!=', 'dibatalkan')
            ->orderByDesc('created_at')
            ->get();

        $revenue = (int) $orders->sum('total');
        $cost = (int) $orders->sum('cost');

        return view('admin.reports.index', [
            'revenue' => $revenue,
            'cost' => $cost,
            'profit' => $revenue - $cost,
            'orderCount' => $orders->count(),
            'monthly' => $this->monthly($orders),
        ]);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function monthly(Collection $orders): Collection
    {
        return $orders
            ->groupBy(fn (Order $order) => $order->created_at?->translatedFormat('F Y') ?? '-')
            ->map(function (Collection $group, string $month) {
                $revenue = (int) $group->sum('total');
                $cost = (int) $group->sum('cost');

                return [
                    'month' => $month,
                    'orders' => $group->count(),
                    'revenue' => $revenue,
                    'cost' => $cost,
                    'profit' => $revenue - $cost,
                ];
            })
            ->values();
    }
}
