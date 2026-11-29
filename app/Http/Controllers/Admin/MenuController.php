<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        return view('admin.menus.index', [
            'menus' => Menu::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.menus.create', [
            'menu' => new Menu(['is_active' => true, 'price' => 0, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $validated['photo_path'] = $this->storePhoto($request);

        Menu::create($validated);

        return redirect()->route('admin.menus.index')->with('status', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        return view('admin.menus.edit', ['menu' => $menu]);
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $this->validated($request);

        if ($request->hasFile('photo')) {
            // Simpan foto baru dulu, baru hapus objek lama agar foto tidak hilang
            // bila unggahan gagal.
            $validated['photo_path'] = $this->storePhoto($request);
            $this->deletePhoto($menu);
        }

        $menu->update($validated);

        return redirect()->route('admin.menus.index')->with('status', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $this->deletePhoto($menu);
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('status', 'Menu berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'badge' => ['nullable', 'string', 'max:60'],
            'price' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'portion' => ['nullable', 'string', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
            'is_out_of_stock' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
        ], [], [
            'name' => 'nama menu',
            'badge' => 'label',
            'price' => 'harga',
            'description' => 'deskripsi',
            'portion' => 'isi',
            'photo' => 'foto',
            'sort_order' => 'urutan',
        ]);

        unset($validated['photo']);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_out_of_stock'] = $request->boolean('is_out_of_stock');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        return $validated;
    }

    private function storePhoto(Request $request): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }

        return Media::put($request->file('photo'), 'menus');
    }

    private function deletePhoto(Menu $menu): void
    {
        Media::delete($menu->photo_path);
    }
}
