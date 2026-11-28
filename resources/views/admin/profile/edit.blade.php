@extends('admin.layouts.app')

@section('title', 'Edit Profil')
@section('heading', 'Edit Profil')
@section('subheading', 'Kelola data akun admin yang dipakai untuk masuk ke panel.')

@section('content')
    <form method="POST" action="{{ route('admin.profile.update') }}"
        class="space-y-5 rounded-2xl border border-yellow-200 bg-white p-5 sm:p-6">
        @csrf
        @method('PUT')

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="name" class="mb-1.5 block text-sm font-semibold">Nama</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                    class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
            </div>

            <div class="sm:col-span-2">
                <label for="email" class="mb-1.5 block text-sm font-semibold">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                    class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
            </div>
        </div>

        <div class="rounded-2xl border border-yellow-200 bg-yellow-50/50 p-4">
            <p class="text-sm font-bold">Ganti Password</p>
            <p class="mt-1 text-xs text-red-900/60">Kosongkan jika tidak ingin mengganti password.</p>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="current_password" class="mb-1.5 block text-sm font-semibold">Password saat ini</label>
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password"
                        class="w-full rounded-xl border border-yellow-300 bg-white px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-300">
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold">Password baru</label>
                    <input id="password" name="password" type="password" autocomplete="new-password"
                        class="w-full rounded-xl border border-yellow-300 bg-white px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-300">
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold">Ulangi password baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                        class="w-full rounded-xl border border-yellow-300 bg-white px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-300">
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-700">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Perubahan</span>
            </button>
            <a href="{{ route('admin.profile.show') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-yellow-300 px-5 py-2.5 text-sm font-bold text-red-900 transition hover:bg-yellow-100">
                Batal
            </a>
        </div>
    </form>
@endsection
