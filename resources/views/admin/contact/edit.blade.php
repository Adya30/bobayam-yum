@extends('admin.layouts.app')

@section('title', 'Informasi Kontak')
@section('heading', 'Informasi Kontak')
@section('subheading', 'Data ini tampil di halaman Kontak dan footer situs.')

@section('content')
    <form method="POST" action="{{ route('admin.contact.update') }}"
        class="space-y-5 rounded-2xl border border-yellow-200 bg-white p-5 sm:p-6">
        @csrf
        @method('PUT')

        <div class="grid gap-4">
            <div>
                <label for="contact_whatsapp" class="mb-1.5 block text-sm font-semibold">Nomor WhatsApp</label>
                <input id="contact_whatsapp" name="contact_whatsapp" type="text"
                    value="{{ old('contact_whatsapp', $values['contact_whatsapp']) }}" placeholder="+62 812-3456-7890"
                    class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
            </div>

            <div>
                <label for="contact_instagram" class="mb-1.5 block text-sm font-semibold">Username Instagram</label>
                <input id="contact_instagram" name="contact_instagram" type="text"
                    value="{{ old('contact_instagram', $values['contact_instagram']) }}" placeholder="@bobayam.id"
                    class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
            </div>

            <div>
                <label for="contact_email" class="mb-1.5 block text-sm font-semibold">Email</label>
                <input id="contact_email" name="contact_email" type="email"
                    value="{{ old('contact_email', $values['contact_email']) }}" placeholder="hello@bobayam.id"
                    class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 border-t border-yellow-100 pt-5">
            <button type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-700">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Informasi Kontak</span>
            </button>
            <a href="{{ route('admin.contact.index') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-yellow-300 px-5 py-2.5 text-sm font-bold text-red-900 transition hover:bg-yellow-100">
                Batal
            </a>
        </div>
    </form>
@endsection
