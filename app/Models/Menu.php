<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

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
        return Media::url($this->photo_path) ?? asset('logo.svg');
    }

    public function priceLabel(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}
