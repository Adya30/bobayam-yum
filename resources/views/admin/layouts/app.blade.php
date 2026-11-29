<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Panel Admin') - Bobayam</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#7F1D1D] font-sans text-red-950 antialiased">
    <div class="flex min-h-screen flex-col lg:flex-row">
        <div id="admin-backdrop" aria-hidden="true"
            class="fixed inset-0 z-40 hidden bg-black/50 backdrop-blur-sm lg:hidden"></div>

        <aside id="admin-sidebar" aria-label="Navigasi panel admin"
            class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85%] -translate-x-full flex-col overflow-y-auto bg-yellow-400 shadow-2xl transition-transform duration-300 ease-in-out lg:sticky lg:top-0 lg:z-auto lg:h-screen lg:w-64 lg:max-w-none lg:shrink-0 lg:translate-x-0 lg:shadow-none">
            <div class="flex items-center gap-3 px-5 py-4">
                <img src="{{ asset('logo.svg') }}" alt="Logo Bobayam" class="h-10 w-10 object-contain">
                <div>
                    <p class="text-base font-extrabold leading-tight">Bobayam</p>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-red-900/70">Panel Admin</p>
                </div>
                <button type="button" data-sidebar-close aria-label="Tutup menu"
                    class="ml-auto flex h-9 w-9 items-center justify-center rounded-full text-red-900 transition hover:bg-yellow-300 lg:hidden">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <nav class="flex flex-col gap-1 px-3 pb-4">
                @php
                    $links = [
                        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'fa-solid fa-gauge-high'],
                        ['route' => 'admin.profile.show', 'label' => 'Profil', 'icon' => 'fa-solid fa-user'],
                        ['route' => 'admin.menus.index', 'label' => 'Menu', 'icon' => 'fa-solid fa-bowl-food'],
                        ['route' => 'admin.testimonials.index', 'label' => 'Testimoni', 'icon' => 'fa-solid fa-comment-dots'],
                        ['route' => 'admin.orders.index', 'label' => 'Pesanan', 'icon' => 'fa-solid fa-receipt'],
                        ['route' => 'admin.reports.index', 'label' => 'Laporan', 'icon' => 'fa-solid fa-chart-pie'],
                        ['route' => 'admin.payment.edit', 'label' => 'Pembayaran', 'icon' => 'fa-solid fa-wallet'],
                        ['route' => 'admin.contact.index', 'label' => 'Kontak', 'icon' => 'fa-solid fa-address-book'],
                    ];
                @endphp

                @foreach ($links as $link)
                    <a href="{{ route($link['route']) }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs(str_replace('.index', '.*', $link['route'])) ? 'bg-red-600 text-white' : 'text-red-950 hover:bg-yellow-300' }}">
                        <i class="{{ $link['icon'] }} w-4 text-center"></i>
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex items-center justify-between gap-3 border-b border-red-900/20 bg-yellow-400 px-4 py-3 sm:px-5">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" id="admin-sidebar-toggle" aria-controls="admin-sidebar" aria-expanded="false"
                        aria-label="Buka menu"
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-600 text-white transition hover:bg-red-700 lg:hidden">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div class="min-w-0">
                        <h1 class="truncate text-lg font-extrabold">@yield('heading', 'Dashboard')</h1>
                        <p class="truncate text-xs text-red-900/60">@yield('subheading', 'Kelola konten Bobayam dari sini.')</p>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-bold">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-red-900/60">{{ auth()->user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-full bg-red-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-red-700">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-6">
                @if (session('status'))
                    <div class="mb-5 flex items-start gap-3 rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800">
                        <i class="fa-solid fa-circle-check mt-0.5"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <p class="font-bold">Periksa kembali data berikut:</p>
                        <ul class="mt-1 list-inside list-disc space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-backdrop');
            const toggle = document.getElementById('admin-sidebar-toggle');

            if (!sidebar || !backdrop || !toggle) {
                return;
            }

            const setOpen = (open) => {
                sidebar.classList.toggle('-translate-x-full', !open);
                sidebar.classList.toggle('translate-x-0', open);
                backdrop.classList.toggle('hidden', !open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                document.body.classList.toggle('overflow-hidden', open);
            };

            toggle.addEventListener('click', () => setOpen(sidebar.classList.contains('-translate-x-full')));
            backdrop.addEventListener('click', () => setOpen(false));
            sidebar.querySelectorAll('a, [data-sidebar-close]').forEach((element) => {
                element.addEventListener('click', () => setOpen(false));
            });
            window.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    setOpen(false);
                }
            });
            window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => {
                if (event.matches) {
                    setOpen(false);
                }
            });
        })();
    </script>
</body>

</html>
