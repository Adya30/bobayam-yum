@extends('admin.layouts.app')

@section('title', 'Pembayaran')
@section('heading', 'Pembayaran & Ongkir')
@section('subheading', 'Atur QRIS, harga ongkir, dan rekening transfer yang tampil di form pesanan.')

@section('content')
    <form method="POST" action="{{ route('admin.payment.update') }}" enctype="multipart/form-data"
        class="rounded-2xl border border-yellow-200 bg-white p-5 sm:p-6">
        @csrf
        @method('PUT')

        <div class="grid gap-6 lg:grid-cols-[1fr_280px]">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="delivery_fee" class="mb-1.5 block text-sm font-semibold">Harga ongkir / pengantaran (Rp)</label>
                    <input id="delivery_fee" name="delivery_fee" type="number" min="0" max="1000000" step="500"
                        value="{{ old('delivery_fee', $delivery_fee) }}" placeholder="5000"
                        class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
                    <p class="mt-1 text-xs text-red-900/60">
                        Otomatis ditambahkan ke total pesanan yang memilih "Diantar". Isi 0 untuk gratis ongkir.
                    </p>
                </div>

                <div>
                    <label for="bank_name" class="mb-1.5 block text-sm font-semibold">Nama bank</label>
                    <input id="bank_name" name="bank_name" type="text" value="{{ old('bank_name', $bank_name) }}"
                        placeholder="BCA"
                        class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
                </div>

                <div>
                    <label for="bank_account_number" class="mb-1.5 block text-sm font-semibold">Nomor rekening</label>
                    <input id="bank_account_number" name="bank_account_number" type="text"
                        value="{{ old('bank_account_number', $bank_account_number) }}" placeholder="1234567890"
                        class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
                </div>

                <div class="sm:col-span-2">
                    <label for="bank_account_name" class="mb-1.5 block text-sm font-semibold">Nama lengkap pemilik rekening</label>
                    <input id="bank_account_name" name="bank_account_name" type="text"
                        value="{{ old('bank_account_name', $bank_account_name) }}" placeholder="Ahmad Fauzi"
                        class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
                </div>
            </div>

            <div class="space-y-3">
                <p class="text-sm font-semibold">Foto QRIS</p>

                <div class="flex h-56 w-full items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-yellow-300 bg-yellow-50">
                    <img id="qris-preview" src="{{ $qris_url ?: asset('logo.svg') }}" alt="Pratinjau QRIS"
                        class="h-full w-full object-contain p-3">
                </div>

                <input id="qris" name="qris" type="file" accept="image/*"
                    class="w-full cursor-pointer rounded-xl border border-yellow-300 bg-white px-3 py-2 text-xs font-semibold file:mr-3 file:rounded-lg file:border-0 file:bg-yellow-400 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-red-950">

                <p class="text-xs text-red-900/60">JPG, PNG, atau WEBP. Maksimal 1 MB.</p>
                @if ($qris_url)
                    <p class="text-xs text-red-900/60">Biarkan kosong jika tidak ingin mengganti gambar QRIS.</p>
                @endif
            </div>
        </div>

        <div class="mt-6 border-t border-yellow-100 pt-5">
            <button type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-700">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Pengaturan</span>
            </button>
        </div>
    </form>

    <script>
        document.getElementById('qris')?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            const preview = document.getElementById('qris-preview');
            if (!file || !preview) return;
            preview.src = URL.createObjectURL(file);
        });
    </script>
@endsection
