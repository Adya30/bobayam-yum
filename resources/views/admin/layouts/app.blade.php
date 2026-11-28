<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Panel Admin') - Bobayam</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#7F1D1D] font-sans text-red-950 antialiased">
    <div class="flex min-h-screen flex-col lg:flex-row">
        <aside class="w-full shrink-0 bg-yellow-400 lg:min-h-screen lg:w-64">
            <div class="flex items-center gap-3 px-5 py-4">
                <img src="{{ asset('logo.svg') }}" alt="Logo Bobayam" class="h-10 w-10 object-contain">
                <div>
                    <p class="text-base font-extrabold leading-tight">Bobayam</p>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-red-900/70">Panel Admin</p>
                </div>
            </div>

            <nav class="flex flex-wrap gap-1 px-3 pb-4 lg:flex-col">
                @php
                    $links = [
                        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'fa-solid fa-gauge-high'],
                        ['route' => 'admin.profile.show', 'label' => 'Profil', 'icon' => 'fa-solid fa-user'],
                        ['route' => 'admin.menus.index', 'label' => 'Menu', 'icon' => 'fa-solid fa-bowl-food'],
                        ['route' => 'admin.testimonials.index', 'label' => 'Testimoni', 'icon' => 'fa-solid fa-comment-dots'],
                        ['route' => 'admin.orders.index', 'label' => 'Pesanan', 'icon' => 'fa-solid fa-receipt'],
                        ['route' => 'admin.contact.edit', 'label' => 'Kontak', 'icon' => 'fa-solid fa-address-book'],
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
            <header class="flex flex-wrap items-center justify-between gap-3 border-b border-red-900/20 bg-yellow-400 px-5 py-3">
                <div>
                    <h1 class="text-lg font-extrabold">@yield('heading', 'Dashboard')</h1>
                    <p class="text-xs text-red-900/60">@yield('subheading', 'Kelola konten Bobayam dari sini.')</p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right">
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
</body>

</html>
