@extends('admin.layouts.app')

@section('title', 'Tambah Menu')
@section('heading', 'Tambah Menu')

@section('content')
    <form method="POST" action="{{ route('admin.menus.store') }}" enctype="multipart/form-data"
        class="max-w-4xl space-y-5 rounded-2xl border border-yellow-200 bg-white p-5 sm:p-6">
        @csrf

        @include('admin.menus._form', ['menu' => $menu])

        <div class="flex flex-wrap items-center gap-3 border-t border-yellow-100 pt-5">
            <button type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-700">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Menu</span>
            </button>
            <a href="{{ route('admin.menus.index') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-yellow-300 px-5 py-2.5 text-sm font-bold text-red-900 transition hover:bg-yellow-100">
                Batal
            </a>
        </div>
    </form>
@endsection
