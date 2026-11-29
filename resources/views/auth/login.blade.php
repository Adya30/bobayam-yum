<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Masuk Admin — Bobayam</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white font-sans text-red-950 antialiased">
    <div class="grid min-h-screen lg:grid-cols-2">

        <div class="relative hidden flex-col items-center justify-center overflow-hidden bg-[#7F1D1D] p-10 text-center lg:flex">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 select-none overflow-hidden text-yellow-400/10">
                <svg class="absolute -right-12 -top-12 h-64 w-64" viewBox="0 0 24 24" fill="currentColor">
                    <circle cx="12" cy="12" r="9" />
                </svg>
                <svg class="absolute -bottom-10 -left-10 h-48 w-48" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 0L14.8 9.2L24 12L14.8 14.8L12 24L9.2 14.8L0 12L9.2 9.2L12 0Z" />
                </svg>
            </div>

            <a href="{{ url('/') }}" class="relative">
                <img src="{{ asset('logo.svg') }}" alt="Logo Bobayam"
                    class="h-32 w-32 object-contain xl:h-40 xl:w-40">
            </a>

            <p class="relative mt-6 text-3xl font-extrabold text-white xl:text-4xl">Bobayam</p>
            <p class="relative mt-4 max-w-xs text-sm text-red-100">Kelola menu, testimoni, dan pesanan Bobayam.</p>

            <p class="absolute bottom-6 text-xs text-red-200/60">&copy; {{ date('Y') }} Bobayam</p>
        </div>

        <div class="flex items-center justify-center bg-white px-5 py-10 sm:px-10">
            <div class="w-full max-w-sm">
                <a href="{{ url('/') }}" class="mb-8 flex items-center gap-3 lg:hidden">
                    <img src="{{ asset('logo.svg') }}" alt="Logo Bobayam" class="h-11 w-11 object-contain">
                    <span class="text-xl font-extrabold">Bobayam</span>
                </a>

                <h1 class="text-2xl font-extrabold sm:text-3xl">Masuk Panel Admin</h1>
                <p class="mt-1.5 text-sm text-red-900/60">Halaman ini hanya untuk pengelola Bobayam.</p>

                @if (session('status'))
                    <div class="mt-5 flex items-start gap-3 rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800">
                        <i class="fa-solid fa-circle-check mt-0.5"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">
                        <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ url('/login') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                            autocomplete="username" placeholder="admin@bobayam.id"
                            class="w-full rounded-xl border border-yellow-300 bg-yellow-50/50 px-4 py-3 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-semibold">Password</label>
                        <div class="relative">
                            <input id="password" name="password" type="password" required autocomplete="current-password"
                                placeholder="••••••••"
                                class="w-full rounded-xl border border-yellow-300 bg-yellow-50/50 px-4 py-3 pr-12 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
                            <button type="button" id="toggle-password" aria-label="Tampilkan password"
                                class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-red-900/50 transition hover:text-red-700">
                                <i id="toggle-password-icon" class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <label class="flex items-center gap-2 text-sm font-medium text-red-900/80">
                            <input type="checkbox" name="remember" value="1"
                                class="h-4 w-4 rounded border-yellow-400 text-red-600 focus:ring-yellow-400">
                            <span>Ingat saya</span>
                        </label>

                        <a href="{{ route('password.request') }}" class="text-sm font-semibold text-red-700 hover:underline">
                            Lupa password?
                        </a>
                    </div>

                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-700 active:scale-[0.99]">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span>Masuk</span>
                    </button>
                </form>

                <p class="mt-8 text-center text-xs text-red-900/60">
                    <a href="{{ url('/') }}" class="font-semibold underline hover:text-red-700">Kembali ke halaman utama</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggle = document.getElementById('toggle-password');
            const input = document.getElementById('password');
            const icon = document.getElementById('toggle-password-icon');

            toggle?.addEventListener('click', () => {
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                icon.classList.toggle('fa-eye', !show);
                icon.classList.toggle('fa-eye-slash', show);
                toggle.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            });
        });
    </script>
</body>

</html>
