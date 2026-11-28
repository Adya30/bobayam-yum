<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public const FIELDS = [
        'contact_whatsapp' => 'Nomor WhatsApp',
        'contact_instagram' => 'Username Instagram',
        'contact_email' => 'Email',
    ];

    public function index(): View
    {
        return view('admin.contact.index', [
            'values' => $this->values(),
        ]);
    }

    public function edit(): View
    {
        return view('admin.contact.edit', [
            'values' => $this->values(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'contact_whatsapp' => ['nullable', 'string', 'max:30'],
            'contact_instagram' => ['nullable', 'string', 'max:60'],
            'contact_email' => ['nullable', 'email', 'max:120'],
        ], [], [
            'contact_whatsapp' => 'nomor WhatsApp',
            'contact_instagram' => 'username Instagram',
            'contact_email' => 'email',
        ]);

        foreach (array_keys(self::FIELDS) as $key) {
            Setting::put($key, $validated[$key] ?? null);
        }

        return redirect()->route('admin.contact.index')->with('status', 'Informasi kontak berhasil diperbarui.');
    }

    /**
     * @return array<string, string|null>
     */
    private function values(): array
    {
        $values = [];
        foreach (array_keys(self::FIELDS) as $key) {
            $values[$key] = Setting::get($key, '');
        }

        return $values;
    }
}
