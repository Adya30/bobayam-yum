<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderRequestController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'menu_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'customer_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'payment_method' => ['required', Rule::in(['QRIS', 'Transfer Bank'])],
            'shipping_method' => ['required', Rule::in(['pickup', 'delivery'])],
            'address' => ['nullable', 'required_if:shipping_method,delivery', 'string', 'max:255'],
        ], [], [
            'menu_id' => 'produk',
            'quantity' => 'jumlah',
            'customer_name' => 'nama pelanggan',
            'phone' => 'nomor HP',
            'payment_method' => 'metode pembayaran',
            'shipping_method' => 'metode pengambilan',
            'address' => 'alamat pengantaran',
        ]);

        $menu = Menu::query()
            ->whereKey($validated['menu_id'])
            ->where('is_active', true)
            ->first();

        if (! $menu || $menu->is_out_of_stock) {
            throw ValidationException::withMessages([
                'menu_id' => 'Menu ini sedang tidak tersedia. Silakan pilih varian lain.',
            ]);
        }

        $quantity = (int) $validated['quantity'];
        $delivery = $validated['shipping_method'] === 'delivery';
        $deliveryFee = $delivery ? (int) Setting::get('delivery_fee', '5000') : 0;
        $total = ($menu->price * $quantity) + $deliveryFee;

        $order = Order::create([
            'customer_name' => $validated['customer_name'],
            'phone' => $validated['phone'],
            'address' => $delivery ? $validated['address'] : 'Ambil di tempat',
            'items' => $quantity . ' porsi ' . $menu->name,
            'total' => $total,
            'cost' => 0,
            'status' => 'baru',
            'note' => 'Pembayaran: ' . $validated['payment_method'],
        ]);

        return redirect()->away($this->whatsappUrl(
            $order,
            $menu,
            $quantity,
            $validated['payment_method'],
            $delivery,
            $deliveryFee,
        ));
    }

    private function whatsappUrl(Order $order, Menu $menu, int $quantity, string $payment, bool $delivery, int $deliveryFee): string
    {
        $waNumber = preg_replace('/\D/', '', (string) Setting::get('contact_whatsapp', '+62 812-3456-7890'));
        $waNumber = str_starts_with($waNumber, '0') ? '62' . substr($waNumber, 1) : $waNumber;

        $rupiah = fn (int $value): string => 'Rp ' . number_format($value, 0, ',', '.');
        $bankSummary = trim(implode(' ', array_filter([
            Setting::get('bank_name'),
            Setting::get('bank_account_number'),
            Setting::get('bank_account_name') ? 'a.n. ' . Setting::get('bank_account_name') : null,
        ])));

        $lines = [
            '🍗 *PESANAN BOBABAYAM*',
            '━━━━━━━━━━━━━',
            '🔖 No. Pesanan: #' . $order->id,
            '🧀 Produk: ' . $menu->name,
            '🔢 Jumlah: ' . $quantity . ' porsi',
            '💳 Pembayaran: ' . ($payment === 'Transfer Bank' && $bankSummary ? 'Transfer Bank (' . $bankSummary . ')' : $payment),
            '🛵 Pengiriman: ' . ($delivery ? 'Diantar (+' . $rupiah($deliveryFee) . ')' : 'Ambil di tempat'),
        ];

        if ($delivery) {
            $lines[] = '📍 Alamat: ' . $order->address;
        }

        $lines[] = '👤 Nama: ' . $order->customer_name;
        $lines[] = '📞 No. HP: ' . $order->phone;
        $lines[] = '━━━━━━━━━━━━━';
        $lines[] = '🧾 *Total: ' . $rupiah($order->total) . '*';

        if ($delivery) {
            $lines[] = '';
            $lines[] = 'ℹ️ Pengantaran hanya untuk radius 15 km dari kampus UNEJ Jember.';
        }

        $lines[] = '';
        $lines[] = 'Mohon konfirmasi pesanannya ya, terima kasih! 🙏';

        return 'https://wa.me/' . $waNumber . '?text=' . rawurlencode(implode("\n", $lines));
    }
}
