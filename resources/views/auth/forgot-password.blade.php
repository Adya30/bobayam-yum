<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Lupa Password — Bobayam</title>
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
                <h1 class="text-2xl font-extrabold">Lupa Password</h1>
                <p class="mt-1 text-sm text-red-900/70">
                    Masukkan email admin kamu, kami akan mengirim tautan untuk membuat password baru.
                </p>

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

                <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                            placeholder="admin@bobayam.id"
                            class="w-full rounded-xl border border-yellow-300 bg-yellow-50/50 px-4 py-3 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
                    </div>

                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-700 active:scale-[0.99]">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Kirim Tautan Reset</span>
                    </button>
                </form>

                <p class="mt-5 text-center text-sm">
                    <a href="{{ route('login') }}" class="font-semibold text-red-700 hover:underline">Kembali ke login</a>
                </p>
            </div>
        </div>
    </div>
</body>

</html>
