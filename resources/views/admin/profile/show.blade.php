@extends('admin.layouts.app')

@section('title', 'Profil')
@section('heading', 'Profil Saya')

@section('content')
    <div class="max-w-2xl rounded-2xl border border-yellow-200 bg-white">
        <div class="flex items-center gap-4 border-b border-yellow-100 px-5 py-5">
            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-yellow-400 text-xl font-extrabold text-red-900">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <p class="text-lg font-extrabold">{{ $user->name }}</p>
                <p class="text-sm text-red-900/60">{{ $user->email }}</p>
            </div>
        </div>

        <dl class="divide-y divide-yellow-100 text-sm">
            <div class="flex items-center justify-between px-5 py-4">
                <dt class="font-semibold text-red-900/60">Nama</dt>
                <dd class="font-semibold">{{ $user->name }}</dd>
            </div>
            <div class="flex items-center justify-between px-5 py-4">
                <dt class="font-semibold text-red-900/60">Email</dt>
                <dd class="font-semibold">{{ $user->email }}</dd>
            </div>
            <div class="flex items-center justify-between px-5 py-4">
                <dt class="font-semibold text-red-900/60">Terdaftar sejak</dt>
                <dd class="font-semibold">{{ $user->created_at?->translatedFormat('d F Y') }}</dd>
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
