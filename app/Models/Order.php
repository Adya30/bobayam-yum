<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = [
        'baru' => 'Baru',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    protected $fillable = [
        'customer_name',
        'phone',
        'address',
        'items',
        'total',
        'cost',
        'status',
        'note',
    ];

    protected $casts = [
        'total' => 'integer',
        'cost' => 'integer',
    ];

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function totalLabel(): string
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    public function costLabel(): string
    {
        return 'Rp ' . number_format($this->cost, 0, ',', '.');
    }

    public function profit(): int
    {
        return $this->total - $this->cost;
    }
}
