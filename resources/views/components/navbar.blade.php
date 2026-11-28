<header class="fixed inset-x-0 top-0 z-50">
    <div class="bg-yellow-400 px-3 py-2 sm:px-6 sm:py-2.5">
        <nav id="main-navbar" aria-label="Navigasi Utama"
            class="mx-auto flex max-w-6xl items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="flex shrink-0 items-center gap-2 focus:outline-none sm:gap-2.5">
                <img src="{{ asset('logo.svg') }}" alt="Logo Bobayam" class="h-8 w-8 rounded-full object-contain sm:h-9 sm:w-9">
                <span class="text-base font-extrabold tracking-tight text-red-950 sm:text-xl">
                    Bobayam
                </span>
            </a>

            <div class="hidden items-center gap-7 text-sm font-bold text-red-950 md:flex">
                <a href="{{ url('/') }}" class="transition hover:text-red-700">Beranda</a>
                <a href="{{ url('/tentang') }}" class="transition hover:text-red-700">Tentang</a>
                <a href="{{ url('/produk') }}" class="transition hover:text-red-700">Produk</a>
                <a href="{{ url('/our-team') }}" class="transition hover:text-red-700">Our Team</a>
                <a href="{{ url('/kontak') }}" class="transition hover:text-red-700">Kontak</a>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ url('/produk') }}"
                    class="hidden items-center gap-2 rounded-full bg-red-600 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-950/30 sm:inline-flex">
                    <span>Pesan Sekarang</span>
                </a>

                <button id="mobile-menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu"
                    aria-label="Buka menu navigasi"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full text-red-950 transition hover:bg-yellow-300/60 md:hidden">
                    <i id="mobile-menu-icon" class="fa-solid fa-bars text-lg"></i>
                </button>
            </div>
        </nav>
    </div>

    <div id="nav-wave" aria-hidden="true" class="pointer-events-none -mt-px w-full overflow-hidden text-yellow-400">
        <svg class="h-4 w-full md:hidden" viewBox="0 0 400 32" fill="currentColor" preserveAspectRatio="none">
            <path d="
                M0,0 L400,0 L400,10
                C385,10 378,28 362,28
                C346,28 340,8  322,8
                C304,8  298,26 280,26
                C262,26 256,8  238,8
                C220,8  214,24 196,24
                C178,24 172,8  154,8
                C136,8  130,26 112,26
                C94,26  88,10  70,10
                C52,10  46,28  28,28
                C14,28   6,16   0,14
                Z
            " />
        </svg>
        <svg class="hidden h-5 w-full md:block" viewBox="0 0 1440 24" fill="currentColor" preserveAspectRatio="none">
            <path d="M0,0 L1440,0 L1440,8 C1390,8 1370,22 1320,22 C1270,22 1255,6 1200,6 C1145,6 1130,20 1075,20 C1020,20 1000,7 940,7 C880,7 865,19 815,19 C765,19 745,5 685,5 C625,5 605,21 550,21 C495,21 475,7 420,7 C365,7 345,19 295,19 C245,19 225,6 170,6 C115,6 95,20 45,20 C18,20 8,12 0,10 Z" />
        </svg>
    </div>

    <div id="mobile-menu"
        class="mobile-menu-panel absolute inset-x-0 top-full z-40 hidden md:hidden">

        <div class="relative bg-yellow-400 px-5 pb-2 pt-3">
            <svg aria-hidden="true" class="pointer-events-none absolute right-6 top-3 h-4 w-4 text-yellow-200/60" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0L14.8 9.2L24 12L14.8 14.8L12 24L9.2 14.8L0 12L9.2 9.2L12 0Z" />
            </svg>
            <svg aria-hidden="true" class="pointer-events-none absolute left-8 bottom-5 h-3 w-3 text-yellow-200/50" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0L14.8 9.2L24 12L14.8 14.8L12 24L9.2 14.8L0 12L9.2 9.2L12 0Z" />
            </svg>

            <nav class="flex flex-col gap-0.5 py-2">
                <a href="{{ url('/') }}"       class="mobile-nav-link flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-bold text-red-950 transition hover:bg-yellow-300/60 active:bg-yellow-300">
                    <i class="fa-solid fa-house w-4 text-center text-red-700"></i>
                    <span>Beranda</span>
                </a>
                <a href="{{ url('/tentang') }}" class="mobile-nav-link flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-bold text-red-950 transition hover:bg-yellow-300/60 active:bg-yellow-300">
                    <i class="fa-solid fa-circle-info w-4 text-center text-red-700"></i>
                    <span>Tentang</span>
                </a>
                <a href="{{ url('/produk') }}"  class="mobile-nav-link flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-bold text-red-950 transition hover:bg-yellow-300/60 active:bg-yellow-300">
                    <i class="fa-solid fa-bag-shopping w-4 text-center text-red-700"></i>
                    <span>Produk</span>
                </a>
                <a href="{{ url('/our-team') }}" class="mobile-nav-link flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-bold text-red-950 transition hover:bg-yellow-300/60 active:bg-yellow-300">
                    <i class="fa-solid fa-users w-4 text-center text-red-700"></i>
                    <span>Our Team</span>
                </a>
                <a href="{{ url('/kontak') }}"  class="mobile-nav-link flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-bold text-red-950 transition hover:bg-yellow-300/60 active:bg-yellow-300">
                    <i class="fa-solid fa-envelope w-4 text-center text-red-700"></i>
                    <span>Kontak</span>
                </a>

                <div class="pt-2">
                    <a href="{{ url('/produk') }}"
                        class="mobile-nav-link flex w-full items-center justify-center gap-2 rounded-full bg-red-600 px-4 py-3 text-sm font-bold text-white shadow-md transition hover:bg-red-700 active:scale-95">
                        <i class="fa-solid fa-bag-shopping"></i>
                        Pesan Sekarang
                    </a>
                </div>
            </nav>
        </div>

        <div aria-hidden="true" class="pointer-events-none -mt-px w-full overflow-hidden text-yellow-400">
            <svg class="h-8 w-full" viewBox="0 0 400 32" fill="currentColor" preserveAspectRatio="none">
                <path d="
                    M0,0 L400,0 L400,10
                    C385,10 378,28 362,28
                    C346,28 340,8  322,8
                    C304,8  298,26 280,26
                    C262,26 256,8  238,8
                    C220,8  214,24 196,24
                    C178,24 172,8  154,8
                    C136,8  130,26 112,26
                    C94,26  88,10  70,10
                    C52,10  46,28  28,28
                    C14,28   6,16   0,14
                    Z
                " />
            </svg>
        </div>
    </div>
</header>
