<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'menuCount' => Menu::count(),
            'testimonialCount' => Testimonial::count(),
            'orderCount' => Order::count(),
            'newOrderCount' => Order::where('status', 'baru')->count(),
            'latestOrders' => Order::latest()->take(5)->get(),
        ]);
    }
}
