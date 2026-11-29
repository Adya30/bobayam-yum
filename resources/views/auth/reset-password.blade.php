<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Reset Password — Bobayam</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-[#7F1D1D] px-4 py-10 font-sans text-red-950 antialiased">
    <div class="w-full max-w-md">
        <div class="mb-6 flex justify-center">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <img src="{{ asset('logo.svg') }}" alt="Logo Bobayam" class="h-12 w-12 object-contain">
                <span class="text-2xl font-extrabold tracking-tight text-white">Bobayam</span>
            </a>
        </div>

        <div class="overflow-hidden rounded-3xl bg-white shadow-2xl shadow-black/30">
            <div class="h-2 w-full bg-yellow-400"></div>

            <div class="p-7 sm:p-8">
                <h1 class="text-2xl font-extrabold">Password Baru</h1>
                <p class="mt-1 text-sm text-red-900/70">Buat password baru untuk akun admin kamu.</p>

                @if ($errors->any())
                    <div class="mt-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">
                        <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required
                            class="w-full rounded-xl border border-yellow-300 bg-yellow-50/50 px-4 py-3 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-semibold">Password baru</label>
                        <div class="relative">
                            <input id="password" name="password" type="password" required autocomplete="new-password"
                                class="w-full rounded-xl border border-yellow-300 bg-yellow-50/50 px-4 py-3 pr-12 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
                            <button type="button" data-toggle-password="password" aria-label="Tampilkan password"
                                class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-red-900/50 transition hover:text-red-700">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold">Ulangi password baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-yellow-300 bg-yellow-50/50 px-4 py-3 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
                    </div>

                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-700 active:scale-[0.99]">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Password Baru</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-toggle-password]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.togglePassword);
                if (!input) return;
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                const icon = button.querySelector('i');
                icon?.classList.toggle('fa-eye', !show);
                icon?.classList.toggle('fa-eye-slash', show);
            });
        });
    </script>
</body>

</html>
