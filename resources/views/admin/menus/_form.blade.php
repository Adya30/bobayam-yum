@php
    $isEdit = $menu->exists;
    $currentPhoto = $isEdit && $menu->photo_path ? $menu->photoUrl() : null;
@endphp

<div class="grid gap-4 lg:grid-cols-[1fr_260px]">
    <div class="space-y-4">
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="name" class="mb-1.5 block text-sm font-semibold">Nama menu</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $menu->name) }}"
                    placeholder="Bobayam Original Keju"
                    class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
            </div>

            <div>
                <label for="price" class="mb-1.5 block text-sm font-semibold">Harga (Rp)</label>
                <input id="price" name="price" type="number" min="0" step="500" required
                    value="{{ old('price', $menu->price) }}"
                    class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
            </div>

            <div>
                <label for="portion" class="mb-1.5 block text-sm font-semibold">Isi / porsi</label>
                <input id="portion" name="portion" type="text" value="{{ old('portion', $menu->portion) }}"
                    placeholder="Isi 6 pcs"
                    class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
            </div>

            <div>
                <label for="badge" class="mb-1.5 block text-sm font-semibold">Label (opsional)</label>
                <input id="badge" name="badge" type="text" value="{{ old('badge', $menu->badge) }}"
                    placeholder="Best Seller"
                    class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
            </div>

            <div>
                <label for="sort_order" class="mb-1.5 block text-sm font-semibold">Urutan tampil</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="999"
                    value="{{ old('sort_order', $menu->sort_order ?? 0) }}"
                    class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="mb-1.5 block text-sm font-semibold">Deskripsi</label>
                <textarea id="description" name="description" rows="4"
                    placeholder="bola - bola ayam gurih dengan balutan tepung renyah dan isian keju lumer klasik."
                    class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">{{ old('description', $menu->description) }}</textarea>
            </div>
        </div>

        <div class="space-y-2">
            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $menu->is_active))
                    class="h-4 w-4 rounded border-yellow-400 text-red-600 focus:ring-yellow-400">
                <span>Tampilkan menu di halaman publik</span>
            </label>

            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_out_of_stock" value="1" @checked(old('is_out_of_stock', $menu->is_out_of_stock))
                    class="h-4 w-4 rounded border-yellow-400 text-red-600 focus:ring-yellow-400">
                <span>Tandai stok habis (tidak bisa dipesan)</span>
            </label>
        </div>
    </div>

    <div class="space-y-3">
        <p class="text-sm font-semibold">Foto menu</p>

        <div class="flex h-40 w-full items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-yellow-300 bg-yellow-50">
            <img id="photo-preview" src="{{ $currentPhoto ?: asset('logo.svg') }}" alt="Pratinjau foto menu"
                class="h-full w-full object-cover {{ $currentPhoto ? '' : 'object-contain p-6' }}">
        </div>

        <input id="photo" name="photo" type="file" accept="image/*"
            class="w-full cursor-pointer rounded-xl border border-yellow-300 bg-white px-3 py-2 text-xs font-semibold file:mr-3 file:rounded-lg file:border-0 file:bg-yellow-400 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-red-950">

        <p class="text-xs text-red-900/60">JPG, PNG, atau WEBP. Maksimal 1 MB.</p>
        @if ($currentPhoto)
            <p class="text-xs text-red-900/60">Biarkan kosong jika tidak ingin mengganti foto.</p>
        @endif
    </div>
</div>

<script>
    document.getElementById('photo')?.addEventListener('change', (event) => {
        const file = event.target.files?.[0];
        const preview = document.getElementById('photo-preview');
        if (!file || !preview) return;
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('object-contain', 'p-6');
        preview.classList.add('object-cover');
    });
</script>
