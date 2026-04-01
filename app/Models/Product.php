<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'name',
        'sku',
        'description',
        'price',
        'category',
        'is_active',
    ];

    protected $casts = [
        'price'     => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Many Products → One Supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // One Product → One Inventory
    public function inventory()
    {
        return $this->hasOne(Inventory::class);
    }
}
