<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="name" class="mb-1.5 block text-sm font-semibold">Nama</label>
        <input id="name" name="name" type="text" required value="{{ old('name', $testimonial->name) }}"
            placeholder="Rina Kartika"
            class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
    </div>

    <div>
        <label for="role" class="mb-1.5 block text-sm font-semibold">Peran / keterangan</label>
        <input id="role" name="role" type="text" value="{{ old('role', $testimonial->role) }}"
            placeholder="Mahasiswi"
            class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
    </div>

    <div class="sm:col-span-2">
        <label for="quote" class="mb-1.5 block text-sm font-semibold">Isi testimoni</label>
        <textarea id="quote" name="quote" rows="4" required placeholder="Luarnya renyah banget, kejunya lumer!"
            class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">{{ old('quote', $testimonial->quote) }}</textarea>
    </div>

    <div>
        <label for="rating" class="mb-1.5 block text-sm font-semibold">Rating</label>
        <select id="rating" name="rating"
            class="w-full rounded-xl border border-yellow-300 bg-yellow-50/40 px-4 py-2.5 text-sm font-medium outline-none transition focus:border-yellow-500 focus:bg-white focus:ring-2 focus:ring-yellow-300">
            @for ($i = 5; $i >= 1; $i--)
                <option value="{{ $i }}" @selected((int) old('rating', $testimonial->rating) === $i)>{{ $i }} bintang</option>
            @endfor
        </select>
    </div>

    <div class="flex items-end">
        <label class="flex items-center gap-2 text-sm font-semibold">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $testimonial->is_published))
                class="h-4 w-4 rounded border-yellow-400 text-red-600 focus:ring-yellow-400">
            <span>Tampilkan di halaman publik</span>
        </label>
    </div>
</div>
