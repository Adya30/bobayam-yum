<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    protected $fillable = [
        'name',
        'badge',
        'price',
        'description',
        'portion',
        'photo_path',
        'is_active',
        'is_out_of_stock',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'integer',
        'is_active' => 'boolean',
        'is_out_of_stock' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function photoUrl(): string
    {
        if ($this->photo_path && Storage::disk('public')->exists($this->photo_path)) {
            return Storage::disk('public')->url($this->photo_path);
        }

        return asset('logo.svg');
    }

    public function priceLabel(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}
