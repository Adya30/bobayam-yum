<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="customer_name" class="mb-1.5 block text-sm font-semibold">Nama pemesan</label>
        <input id="customer_name" name="customer_name" type="text" required
            value="{{ old('customer_name', $order->customer_name) }}" placeholder="Nama pelanggan"
            class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
    </div>

    <div>
        <label for="phone" class="mb-1.5 block text-sm font-semibold">Nomor telepon / WhatsApp</label>
        <input id="phone" name="phone" type="text" required value="{{ old('phone', $order->phone) }}"
            placeholder="08123456789"
            class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
    </div>

    <div class="sm:col-span-2">
        <label for="address" class="mb-1.5 block text-sm font-semibold">Alamat (opsional)</label>
        <input id="address" name="address" type="text" value="{{ old('address', $order->address) }}"
            placeholder="Alamat pengiriman"
            class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
    </div>

    <div class="sm:col-span-2">
        <label for="items" class="mb-1.5 block text-sm font-semibold">Item pesanan</label>
        <textarea id="items" name="items" rows="3" required placeholder="2x Original Keju, 1x Double Mozza"
            class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">{{ old('items', $order->items) }}</textarea>
    </div>

    <div>
        <label for="total" class="mb-1.5 block text-sm font-semibold">Total (Rp)</label>
        <input id="total" name="total" type="number" min="0" step="500" required
            value="{{ old('total', $order->total) }}"
            class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
    </div>

    <div>
        <label for="cost" class="mb-1.5 block text-sm font-semibold">Modal / HPP (Rp)</label>
        <input id="cost" name="cost" type="number" min="0" step="500"
            value="{{ old('cost', $order->cost ?? 0) }}"
            class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
        <p class="mt-1 text-xs text-red-900/60">Dipakai untuk hitung laba di Laporan Laba Rugi.</p>
    </div>

    <div>
        <label for="status" class="mb-1.5 block text-sm font-semibold">Status</label>
        <select id="status" name="status"
            class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
            @foreach (\App\Models\Order::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $order->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="sm:col-span-2">
        <label for="note" class="mb-1.5 block text-sm font-semibold">Catatan (opsional)</label>
        <textarea id="note" name="note" rows="2" placeholder="Tanpa saus, ambil sendiri, dll."
            class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">{{ old('note', $order->note) }}</textarea>
    </div>
</div>
