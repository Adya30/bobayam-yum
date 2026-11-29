<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bobayam - bola - bola Ayam Lumer Isi Keju')</title>
    <meta name="description" content="@yield('meta_description', 'Bobayam: bola - bola ayam lumer isi keju yang renyah di luar dan lumer kejunya di dalam.')">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white font-sans text-gray-800 antialiased selection:bg-yellow-300 selection:text-red-900">
    <x-navbar />

    <main>
        @yield('content')
    </main>

    <x-footer />

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleBtn = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const menuIcon  = document.getElementById('mobile-menu-icon');
            const navWave   = document.getElementById('nav-wave');

            if (toggleBtn && mobileMenu) {
                const setMenuState = (isOpen) => {
                    if (isOpen) {
                        // Gelombang navbar dilepas agar menu menempel langsung (tanpa sambungan/bayangan)
                        if (navWave) navWave.classList.add('hidden');
                        // Tampilkan dengan animasi slide-down
                        mobileMenu.classList.remove('hidden');
                        mobileMenu.style.animation = 'cheeseSlideDown 0.3s cubic-bezier(0.16,1,0.3,1) forwards';
                    } else {
                        // Sembunyikan
                        mobileMenu.style.animation = 'cheeseSlideUp 0.2s ease-in forwards';
                        setTimeout(() => {
                            mobileMenu.classList.add('hidden');
                            // Gelombang navbar muncul lagi setelah menu tertutup
                            if (navWave) navWave.classList.remove('hidden');
                        }, 180);
                    }
                    toggleBtn.setAttribute('aria-expanded', String(isOpen));
                    if (menuIcon) {
                        menuIcon.classList.toggle('fa-bars', !isOpen);
                        menuIcon.classList.toggle('fa-xmark', isOpen);
                    }
                };

                toggleBtn.addEventListener('click', () => {
                    const isOpen = mobileMenu.classList.contains('hidden');
                    setMenuState(isOpen);
                });

                document.querySelectorAll('.mobile-nav-link').forEach((link) => {
                    link.addEventListener('click', () => setMenuState(false));
                });

                document.addEventListener('click', (event) => {
                    if (!mobileMenu.classList.contains('hidden') && !event.target.closest('header')) {
                        setMenuState(false);
                    }
                });

                // Kembalikan gelombang navbar jika layar diperbesar ke ukuran desktop
                window.addEventListener('resize', () => {
                    if (window.innerWidth >= 768) {
                        mobileMenu.classList.add('hidden');
                        if (navWave) navWave.classList.remove('hidden');
                        toggleBtn.setAttribute('aria-expanded', 'false');
                        if (menuIcon) {
                            menuIcon.classList.add('fa-bars');
                            menuIcon.classList.remove('fa-xmark');
                        }
                    }
                });
            }
        });
    </script>

    <style>
        @keyframes cheeseSlideDown {
            from { opacity: 0; transform: translateY(-12px) scaleY(0.95); }
            to   { opacity: 1; transform: translateY(0)    scaleY(1); }
        }
        @keyframes cheeseSlideUp {
            from { opacity: 1; transform: translateY(0)    scaleY(1); }
            to   { opacity: 0; transform: translateY(-12px) scaleY(0.95); }
        }
        .mobile-menu-panel { transform-origin: top center; }
    </style>
    @stack('scripts')
</body>

</html>
