<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'min_stock',
        'max_stock',
        'location',
        'last_restocked_at',
    ];

    protected $casts = [
        'last_restocked_at' => 'datetime',
    ];

    // One Inventory → One Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->quantity <= 0) return 'out_of_stock';
        if ($this->quantity <= $this->min_stock) return 'low_stock';
        if ($this->quantity >= $this->max_stock) return 'overstocked';
        return 'in_stock';
    }
}
