@extends('admin.layouts.app')

@section('title', 'Profil')
@section('heading', 'Profil Saya')
@section('subheading', 'Kelola data akun admin yang dipakai untuk masuk ke panel.')

@section('content')
    <div class="rounded-2xl border border-yellow-200 bg-white">
        <div class="flex items-center gap-4 border-b border-yellow-100 px-5 py-5">
            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-yellow-400 text-xl font-extrabold text-red-900">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <p class="text-lg font-extrabold">{{ $user->name }}</p>
                <p class="text-sm text-red-900/60">{{ $user->email }}</p>
            </div>
        </div>

        <dl class="grid gap-4 px-5 py-5 text-sm sm:grid-cols-3">
            <div class="rounded-xl bg-yellow-50/60 p-4">
                <dt class="text-xs font-bold uppercase tracking-wider text-red-900/50">Nama</dt>
                <dd class="mt-1 break-words font-semibold">{{ $user->name }}</dd>
            </div>
            <div class="rounded-xl bg-yellow-50/60 p-4">
                <dt class="text-xs font-bold uppercase tracking-wider text-red-900/50">Email</dt>
                <dd class="mt-1 break-words font-semibold">{{ $user->email }}</dd>
            </div>
            <div class="rounded-xl bg-yellow-50/60 p-4">
                <dt class="text-xs font-bold uppercase tracking-wider text-red-900/50">Terdaftar sejak</dt>
                <dd class="mt-1 font-semibold">{{ $user->created_at?->translatedFormat('d F Y') }}</dd>
            </div>
        </dl>

        <div class="border-t border-yellow-100 px-5 py-4">
            <a href="{{ route('admin.profile.edit') }}"
                class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-700">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Profil</span>
            </a>
        </div>
    </div>
@endsection
