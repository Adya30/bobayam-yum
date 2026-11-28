<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PaymentController extends Controller
{
    private const QRIS_FOLDER = 'qris';

    public function edit(): View
    {
        return view('admin.payment.edit', $this->values());
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'delivery_fee' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'bank_name' => ['nullable', 'string', 'max:60'],
            'bank_account_number' => ['nullable', 'string', 'max:60'],
            'bank_account_name' => ['nullable', 'string', 'max:120'],
            'qris' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
        ], [], [
            'delivery_fee' => 'harga ongkir',
            'bank_name' => 'nama bank',
            'bank_account_number' => 'nomor rekening',
            'bank_account_name' => 'nama pemilik rekening',
            'qris' => 'foto QRIS',
        ]);

        foreach (['bank_name', 'bank_account_number', 'bank_account_name'] as $key) {
            Setting::put($key, $validated[$key] ?? null);
        }

        Setting::put('delivery_fee', (string) (int) ($validated['delivery_fee'] ?? 0));

        if ($request->hasFile('qris')) {
            $previous = Setting::get('payment_qris_path');

            if ($previous) {
                Storage::disk('public')->delete($previous);
            }

            Setting::put('payment_qris_path', $request->file('qris')->store(self::QRIS_FOLDER, 'public'));
        }

        return redirect()->route('admin.payment.edit')->with('status', 'Pengaturan pembayaran berhasil diperbarui.');
    }

    /**
     * @return array<string, mixed>
     */
    private function values(): array
    {
        $qrisPath = Setting::get('payment_qris_path');
        $hasQris = $qrisPath && Storage::disk('public')->exists($qrisPath);

        return [
            'delivery_fee' => (int) Setting::get('delivery_fee', '5000'),
            'bank_name' => Setting::get('bank_name', ''),
            'bank_account_number' => Setting::get('bank_account_number', ''),
            'bank_account_name' => Setting::get('bank_account_name', ''),
            'qris_url' => $hasQris ? Storage::disk('public')->url($qrisPath) : null,
        ];
    }
}
