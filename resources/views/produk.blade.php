@extends('layouts.app')

@section('title', 'Produk - Bobayam')

@section('content')
    @php
        $products = \App\Models\Menu::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $palette = [
            ['color' => 'bg-yellow-100', 'badge' => 'bg-yellow-100 text-red-700'],
            ['color' => 'bg-red-50', 'badge' => 'bg-red-100 text-red-700'],
            ['color' => 'bg-orange-50', 'badge' => 'bg-orange-100 text-orange-700'],
            ['color' => 'bg-yellow-50', 'badge' => 'bg-green-100 text-green-700'],
        ];
    @endphp

    <div class="relative overflow-hidden bg-[#7F1D1D]">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 select-none overflow-hidden text-[#580E0E]">
            @for ($i = 0; $i < 36; $i++)
                @php
                    $topPct  = number_format(min(98, $i * 2.7 + (($i * 13) % 5)), 2, '.', '');
                    $leftPct = (($i * 29 + ($i % 4) * 17) % 92) + 3;
                    $angle   = (($i * 61) % 70) - 35;
                    $sz      = match ($i % 3) { 0 => 'text-xl sm:text-3xl', 1 => 'text-lg sm:text-2xl', default => 'text-2xl sm:text-4xl' };
                    $svgSz   = match ($i % 3) { 0 => 'h-6 w-6 sm:h-8 sm:w-8', 1 => 'h-5 w-5 sm:h-6 sm:w-6', default => 'h-7 w-7 sm:h-9 sm:w-9' };
                @endphp
                <div class="absolute" style="top: {{ $topPct }}%; left: {{ $leftPct }}%; transform: rotate({{ $angle }}deg);">
                    @if ($i % 2 === 0)
                        <svg class="{{ $svgSz }} fill-current" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><circle cx="9.5" cy="9.5" r="1.2" class="fill-[#7F1D1D]/50" /></svg>
                    @else
                        <i class="fa-solid fa-cheese {{ $sz }}"></i>
                    @endif
                </div>
            @endfor
        </div>

        <section class="relative z-20 pt-32 pb-16 text-white lg:pt-36 lg:pb-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 text-center">
                <h1 class="mt-4 text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                    Pilih Varian
                    <span class="relative inline-block text-yellow-300">
                        Bobayam
                        <svg aria-hidden="true" class="absolute -bottom-1.5 left-0 h-3 w-full text-yellow-400" viewBox="0 0 160 14" fill="none" preserveAspectRatio="none">
                            <path d="M3 10.5C42 3.5 112 2.5 157 9.5" stroke="currentColor" stroke-width="4.5" stroke-linecap="round" />
                        </svg>
                    </span>
                    Favoritmu
                    <svg aria-hidden="true" class="inline h-8 w-8 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0L14.8 9.2L24 12L14.8 14.8L12 24L9.2 14.8L0 12L9.2 9.2L12 0Z" /></svg>
                </h1>
                <p class="mx-auto mt-4 max-w-xl text-base text-red-100 sm:text-lg">
                    Semua varian dibuat fresh setiap hari dengan bola - bola ayam lumer isi keju berkualitas.
                </p>
            </div>
        </section>

        <section class="relative z-20 pb-24">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                @if ($errors->any())
                    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-yellow-300 bg-yellow-50 px-4 py-3 text-sm font-semibold text-red-900">
                        <i class="fa-solid fa-circle-info mt-0.5"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <div class="grid gap-6 sm:grid-cols-2 sm:gap-7 lg:grid-cols-4">
                    @foreach ($products as $product)
                        @php $tone = $palette[$loop->index % count($palette)]; @endphp
                        <article
                            class="group flex h-full flex-col overflow-hidden rounded-3xl border border-yellow-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-yellow-400">
                            <div class="relative aspect-[4/3] w-full overflow-hidden {{ $tone['color'] }} {{ $product->photo_path ? '' : 'p-8' }}">
                                <img src="{{ $product->photoUrl() }}" alt="{{ $product->name }}" loading="lazy"
                                    class="h-full w-full {{ $product->photo_path ? 'object-cover' : 'object-contain' }} transition duration-500 group-hover:scale-105 {{ $product->is_out_of_stock ? 'opacity-40 grayscale' : '' }}">

                                <div class="absolute inset-x-0 top-0 flex flex-wrap items-start gap-1.5 p-3">
                                    @if ($product->badge)
                                        <span class="rounded-full {{ $tone['badge'] }} px-3 py-1 text-xs font-bold shadow-sm">
                                            {{ $product->badge }}
                                        </span>
                                    @endif
                                    @if ($product->is_out_of_stock)
                                        <span class="rounded-full bg-gray-800 px-3 py-1 text-xs font-bold text-white shadow-sm">
                                            Stok Habis
                                        </span>
                                    @endif
                                </div>

                                @if ($product->portion)
                                    <span class="absolute bottom-3 left-3 rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-semibold text-gray-600 shadow-sm backdrop-blur-sm">
                                        {{ $product->portion }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col p-5">
                                <h3 class="text-lg font-bold leading-snug text-gray-900">{{ $product->name }}</h3>
                                <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-gray-600">{{ $product->description }}</p>

                                <div class="mt-auto flex items-center justify-between gap-3 border-t border-red-50 pt-4">
                                    <span class="text-xl font-extrabold text-red-600">{{ $product->priceLabel() }}</span>
                                    @if ($product->is_out_of_stock)
                                        <button type="button" disabled
                                            class="cursor-not-allowed rounded-full bg-gray-200 px-4 py-2 text-xs font-bold text-gray-500">
                                            <i class="fa-solid fa-ban mr-1"></i>Stok Habis
                                        </button>
                                    @else
                                        <button type="button" data-order-open data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                            data-price="{{ $product->price }}" data-portion="{{ $product->portion }}"
                                            class="rounded-full bg-red-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-red-700">
                                            <i class="fa-solid fa-bag-shopping mr-1"></i>Pesan
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        @php
            $deliveryFee = (int) \App\Models\Setting::get('delivery_fee', '5000');
            $deliveryFeeLabel = 'Rp ' . number_format($deliveryFee, 0, ',', '.');

            $qrisUrl = \App\Support\Media::url(\App\Models\Setting::get('payment_qris_path'));

            $bankName = \App\Models\Setting::get('bank_name');
            $bankAccountNumber = \App\Models\Setting::get('bank_account_number');
            $bankAccountName = \App\Models\Setting::get('bank_account_name');
        @endphp

        <div id="order-modal" role="dialog" aria-modal="true" aria-labelledby="order-modal-title"
            class="fixed inset-0 z-50 hidden items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" data-order-close></div>

            <div class="relative z-10 max-h-[90vh] w-full max-w-lg overflow-y-auto overscroll-contain rounded-3xl border border-yellow-200 bg-white p-5 shadow-2xl [scrollbar-width:none] sm:p-6 [&::-webkit-scrollbar]:hidden">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-red-900/50">Pesan Bobayam</p>
                        <h2 id="order-modal-title" class="text-xl font-extrabold text-gray-900">Detail Pesanan</h2>
                    </div>
                    <button type="button" data-order-close aria-label="Tutup"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-red-900/60 transition hover:bg-yellow-100">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                {{-- Langkah 1: jumlah pesanan --}}
                <div data-step="1" class="mt-5">
                    <div class="flex items-center justify-between gap-3 rounded-2xl border border-yellow-200 bg-yellow-50/70 p-4">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-gray-900" data-order-product></p>
                            <p class="text-xs text-red-900/60"><span data-order-price></span> / porsi</p>
                        </div>

                        <div class="flex shrink-0 items-center gap-1.5">
                            <button type="button" data-qty-step="-1" aria-label="Kurangi jumlah"
                                class="flex h-9 w-9 items-center justify-center rounded-xl border border-yellow-300 bg-white text-red-900 transition hover:bg-yellow-100">
                                <i class="fa-solid fa-minus text-xs"></i>
                            </button>
                            <input id="order-qty" type="number" min="1" max="99" step="1" value="1" inputmode="numeric"
                                class="h-9 w-14 rounded-xl border border-yellow-300 bg-white text-center text-sm font-extrabold outline-none focus:border-yellow-500 focus:ring-2 focus:ring-yellow-300">
                            <button type="button" data-qty-step="1" aria-label="Tambah jumlah"
                                class="flex h-9 w-9 items-center justify-center rounded-xl border border-yellow-300 bg-white text-red-900 transition hover:bg-yellow-100">
                                <i class="fa-solid fa-plus text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-between text-sm">
                        <span class="font-semibold text-red-900/60">Subtotal</span>
                        <span class="text-lg font-extrabold text-gray-900" data-order-subtotal></span>
                    </div>

                    <button type="button" data-order-next
                        class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-700">
                        <span>Lanjut</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>

                {{-- Langkah 2: total, pembayaran, data pelanggan --}}
                <form data-step="2" method="POST" action="{{ route('orders.store') }}" target="_blank"
                    class="mt-5 hidden">
                    @csrf
                    <input type="hidden" name="menu_id" data-order-menu value="">
                    <input type="hidden" name="quantity" data-order-quantity value="1">
                    <input type="hidden" name="payment_method" data-order-payment value="QRIS">
                    <input type="hidden" name="shipping_method" data-order-shipping value="pickup">
                    <div class="rounded-2xl border border-yellow-200 bg-yellow-50/70 px-4 py-3 text-sm">
                        <dl class="space-y-2">
                            <div class="flex justify-between gap-3">
                                <dt class="text-red-900/60">Produk</dt>
                                <dd class="text-right font-semibold text-gray-900" data-summary-product></dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-red-900/60">Jumlah</dt>
                                <dd class="font-semibold text-gray-900" data-summary-qty></dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-red-900/60">Harga satuan</dt>
                                <dd class="font-semibold text-gray-900" data-summary-price></dd>
                            </div>
                            <div class="hidden justify-between gap-3" data-summary-delivery>
                                <dt class="text-red-900/60">Biaya pengantaran</dt>
                                <dd class="font-semibold text-gray-900">{{ $deliveryFeeLabel }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-4">
                        <p class="text-sm font-bold text-gray-900">Lakukan pembayaran</p>
                        <div class="mt-2 grid grid-cols-2 gap-2">
                            <button type="button" data-payment="QRIS" aria-pressed="false"
                                class="flex items-center justify-center gap-2 rounded-xl border border-yellow-300 bg-white px-4 py-2.5 text-xs font-bold text-red-900/70 transition sm:text-sm">
                                <i class="fa-solid fa-qrcode"></i>
                                <span>QRIS</span>
                            </button>
                            <button type="button" data-payment="Transfer Bank" aria-pressed="false"
                                class="flex items-center justify-center gap-2 rounded-xl border border-yellow-300 bg-white px-4 py-2.5 text-xs font-bold text-red-900/70 transition sm:text-sm">
                                <i class="fa-solid fa-building-columns"></i>
                                <span>Transfer Bank</span>
                            </button>
                        </div>

                        <div class="mt-3 hidden" data-qris-info>
                            @if ($qrisUrl)
                                <div class="rounded-2xl border border-yellow-200 bg-white p-3 text-center">
                                    <img src="{{ $qrisUrl }}" alt="QRIS Bobayam"
                                        class="mx-auto max-h-52 w-auto rounded-xl object-contain">
                                    <p class="mt-2 text-xs text-red-900/60">
                                        Scan QRIS di atas, lalu kirim bukti pembayaran lewat WhatsApp.
                                    </p>
                                </div>
                            @else
                                <p class="rounded-2xl border border-yellow-200 bg-yellow-50 px-4 py-3 text-xs leading-relaxed text-red-900/70">
                                    Gambar QRIS belum diatur admin. Silakan pilih transfer bank atau hubungi kami lewat WhatsApp.
                                </p>
                            @endif
                        </div>

                        <div class="mt-3 hidden" data-bank-info>
                            @if ($bankName || $bankAccountNumber || $bankAccountName)
                                <div class="rounded-2xl border border-yellow-200 bg-yellow-50/70 px-4 py-3 text-sm">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-red-900/50">
                                        Transfer ke rekening
                                    </p>
                                    <p class="mt-1 font-extrabold text-gray-900">{{ $bankName ?: 'Bank belum diatur' }}</p>
                                    <p class="text-lg font-extrabold tracking-wide text-gray-900">
                                        {{ $bankAccountNumber ?: '-' }}
                                    </p>
                                    <p class="text-xs text-red-900/60">a.n. {{ $bankAccountName ?: '-' }}</p>
                                </div>
                            @else
                                <p class="rounded-2xl border border-yellow-200 bg-yellow-50 px-4 py-3 text-xs leading-relaxed text-red-900/70">
                                    Nomor rekening belum diatur admin. Silakan pilih QRIS atau hubungi kami lewat WhatsApp.
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="order-name" class="mb-1.5 block text-sm font-bold text-gray-900">Nama pelanggan</label>
                            <input id="order-name" name="customer_name" type="text" placeholder="Nama lengkap" autocomplete="name" required
                                class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium text-gray-900 outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
                        </div>
                        <div>
                            <label for="order-phone" class="mb-1.5 block text-sm font-bold text-gray-900">Nomor HP / WhatsApp</label>
                            <input id="order-phone" name="phone" type="tel" placeholder="08123456789" autocomplete="tel" required
                                class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium text-gray-900 outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
                        </div>
                    </div>

                    <div class="mt-4">
                        <p class="text-sm font-bold text-gray-900">Pesanan mau diambil atau diantar?</p>
                        <div class="mt-2 grid grid-cols-2 gap-2">
                            <button type="button" data-shipping="pickup" aria-pressed="false"
                                class="flex items-center justify-center gap-2 rounded-xl border border-yellow-300 bg-white px-4 py-2.5 text-xs font-bold text-red-900/70 transition sm:text-sm">
                                <i class="fa-solid fa-store"></i>
                                <span>Ambil di tempat</span>
                            </button>
                            <button type="button" data-shipping="delivery" aria-pressed="false"
                                class="flex items-center justify-center gap-2 rounded-xl border border-yellow-300 bg-white px-4 py-2.5 text-xs font-bold text-red-900/70 transition sm:text-sm">
                                <i class="fa-solid fa-motorcycle"></i>
                                <span>Diantar</span>
                            </button>
                        </div>
                    </div>

                    <div class="mt-3 hidden" data-delivery-fields>
                        <div class="rounded-2xl border border-yellow-300 bg-yellow-50 px-4 py-3 text-xs leading-relaxed text-red-900">
                            <p class="font-bold">Biaya pengantaran {{ $deliveryFeeLabel }}</p>
                            <p class="mt-1">Hanya untuk radius 15 km dari kampus UNEJ Jember.</p>
                        </div>

                        <label for="order-address" class="mb-1.5 mt-3 block text-sm font-bold text-gray-900">Alamat pengantaran</label>
                        <textarea id="order-address" name="address" rows="2" placeholder="Alamat lengkap + patokan lokasi"
                            class="w-full rounded-xl border border-yellow-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-900 outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-300"></textarea>
                    </div>

                    <div class="mt-4 flex items-center justify-between rounded-2xl bg-red-600 px-4 py-3 text-white">
                        <span class="text-sm font-semibold">Total</span>
                        <span class="text-lg font-extrabold" data-summary-total></span>
                    </div>

                    <div class="mt-4 flex flex-col-reverse gap-2 sm:flex-row">
                        <button type="button" data-order-back
                            class="flex items-center justify-center gap-2 rounded-xl border border-yellow-300 px-4 py-3 text-sm font-bold text-red-900 transition hover:bg-yellow-100 sm:w-32">
                            <i class="fa-solid fa-arrow-left"></i>
                            <span>Kembali</span>
                        </button>
                        <button type="submit"
                            class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-[#25D366] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#1EBE5A]">
                            <i class="fa-brands fa-whatsapp text-base"></i>
                            <span>Konfirmasi ke WhatsApp</span>
                        </button>
                    </div>
                    <p class="mt-2 text-center text-[11px] text-red-900/50">
                        Pesanan disimpan ke panel admin lalu dikirim ke WhatsApp untuk dikonfirmasi.
                    </p>
                </form>
            </div>
        </div>

        <script>
            (function () {
                const modal = document.getElementById('order-modal');

                if (!modal) {
                    return;
                }

                const deliveryFee = {{ (int) $deliveryFee }};
                const activeClasses = ['border-red-600', 'bg-red-600', 'text-white', 'hover:bg-red-700', 'hover:text-white'];
                const idleClasses = ['border-yellow-300', 'bg-white', 'text-red-900/70', 'hover:bg-yellow-50', 'hover:text-red-900'];

                const stepOne = modal.querySelector('[data-step="1"]');
                const stepTwo = modal.querySelector('[data-step="2"]');
                const qtyInput = modal.querySelector('#order-qty');
                const nameInput = modal.querySelector('#order-name');
                const addressInput = modal.querySelector('#order-address');
                const deliveryFields = modal.querySelector('[data-delivery-fields]');
                const deliveryRow = modal.querySelector('[data-summary-delivery]');
                const qrisInfo = modal.querySelector('[data-qris-info]');
                const bankInfo = modal.querySelector('[data-bank-info]');
                const menuInput = modal.querySelector('[data-order-menu]');
                const quantityInput = modal.querySelector('[data-order-quantity]');
                const paymentInput = modal.querySelector('[data-order-payment]');
                const shippingInput = modal.querySelector('[data-order-shipping]');

                const state = {
                    id: 0,
                    name: '',
                    price: 0,
                    qty: 1,
                    payment: 'QRIS',
                    shipping: 'pickup',
                };

                const rupiah = (value) => 'Rp ' + Number(value).toLocaleString('id-ID');
                const subtotal = () => state.price * state.qty;
                const shippingFee = () => (state.shipping === 'delivery' ? deliveryFee : 0);
                const total = () => subtotal() + shippingFee();

                const setText = (selector, text) => {
                    modal.querySelectorAll(selector).forEach((element) => {
                        element.textContent = text;
                    });
                };

                const setActive = (button, active) => {
                    activeClasses.forEach((className) => button.classList.toggle(className, active));
                    idleClasses.forEach((className) => button.classList.toggle(className, !active));
                    button.setAttribute('aria-pressed', active ? 'true' : 'false');
                };

                const render = () => {
                    setText('[data-order-product]', state.name);
                    setText('[data-order-price]', rupiah(state.price));
                    setText('[data-order-subtotal]', rupiah(subtotal()));
                    setText('[data-summary-product]', state.name);
                    setText('[data-summary-qty]', state.qty + ' porsi');
                    setText('[data-summary-price]', rupiah(state.price));
                    setText('[data-summary-total]', rupiah(total()));

                    const delivering = state.shipping === 'delivery';
                    deliveryFields.classList.toggle('hidden', !delivering);
                    deliveryRow.classList.toggle('hidden', !delivering);
                    deliveryRow.classList.toggle('flex', delivering);

                    modal.querySelectorAll('[data-payment]').forEach((button) => {
                        setActive(button, button.dataset.payment === state.payment);
                    });
                    modal.querySelectorAll('[data-shipping]').forEach((button) => {
                        setActive(button, button.dataset.shipping === state.shipping);
                    });

                    qrisInfo.classList.toggle('hidden', state.payment !== 'QRIS');
                    bankInfo.classList.toggle('hidden', state.payment !== 'Transfer Bank');

                    menuInput.value = state.id ? String(state.id) : '';
                    quantityInput.value = String(state.qty);
                    paymentInput.value = state.payment;
                    shippingInput.value = state.shipping;
                };

                const showStep = (step) => {
                    stepOne.classList.toggle('hidden', step !== 1);
                    stepTwo.classList.toggle('hidden', step !== 2);
                };

                const openModal = () => {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                    window.setTimeout(() => qtyInput.focus(), 60);
                };

                const closeModal = () => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.body.classList.remove('overflow-hidden');
                };

                document.querySelectorAll('[data-order-open]').forEach((button) => {
                    button.addEventListener('click', () => {
                        state.id = Number(button.dataset.id) || 0;
                        state.name = button.dataset.name;
                        state.price = Number(button.dataset.price) || 0;
                        state.qty = 1;
                        state.payment = 'QRIS';
                        state.shipping = 'pickup';
                        qtyInput.value = '1';
                        nameInput.value = '';
                        addressInput.value = '';
                        showStep(1);
                        render();
                        openModal();
                    });
                });

                modal.querySelectorAll('[data-order-close]').forEach((element) => {
                    element.addEventListener('click', closeModal);
                });

                modal.querySelector('[data-order-next]').addEventListener('click', () => {
                    showStep(2);
                    render();
                    window.setTimeout(() => nameInput.focus(), 60);
                });

                modal.querySelector('[data-order-back]').addEventListener('click', () => {
                    showStep(1);
                    qtyInput.focus();
                });

                modal.querySelectorAll('[data-qty-step]').forEach((button) => {
                    button.addEventListener('click', () => {
                        state.qty = Math.min(99, Math.max(1, state.qty + Number(button.dataset.qtyStep)));
                        qtyInput.value = String(state.qty);
                        render();
                    });
                });

                qtyInput.addEventListener('input', () => {
                    const value = parseInt(qtyInput.value, 10);
                    state.qty = Number.isFinite(value) ? Math.min(99, Math.max(1, value)) : 1;
                    render();
                });

                qtyInput.addEventListener('blur', () => {
                    qtyInput.value = String(state.qty);
                });

                modal.querySelectorAll('[data-payment]').forEach((button) => {
                    button.addEventListener('click', () => {
                        state.payment = button.dataset.payment;
                        render();
                    });
                });

                modal.querySelectorAll('[data-shipping]').forEach((button) => {
                    button.addEventListener('click', () => {
                        state.shipping = button.dataset.shipping;
                        render();
                    });
                });

                nameInput.addEventListener('input', render);
                addressInput.addEventListener('input', render);

                window.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                        closeModal();
                    }
                });
            })();
        </script>
    </div>
@endsection
