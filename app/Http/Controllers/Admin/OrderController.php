<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('admin.orders.index', [
            'orders' => Order::latest()->paginate(25),
        ]);
    }

    public function create(): View
    {
        return view('admin.orders.create', [
            'order' => new Order(['status' => 'baru', 'total' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Order::create($this->validated($request));

        return redirect()->route('admin.orders.index')->with('status', 'Pesanan berhasil ditambahkan.');
    }

    public function edit(Order $order): View
    {
        return view('admin.orders.edit', ['order' => $order]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $order->update($this->validated($request));

        return redirect()->route('admin.orders.index')->with('status', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('admin.orders.index')->with('status', 'Pesanan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'string', 'max:1000'],
            'total' => ['required', 'integer', 'min:0'],
            'cost' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'note' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'customer_name' => 'nama pemesan',
            'phone' => 'nomor telepon',
            'address' => 'alamat',
            'items' => 'item pesanan',
            'total' => 'total',
            'cost' => 'modal',
            'status' => 'status',
            'note' => 'catatan',
        ]);

        $validated['cost'] = (int) ($validated['cost'] ?? 0);

        return $validated;
    }
}
