<?php

namespace App\Domain\Cart\Models;

use App\Domain\ProductCatalog\Models\Product;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
    ];

    protected static function newFactory(): \Database\Factories\CartItemFactory
    {
        return \Database\Factories\CartItemFactory::new();
    }

    public function cart(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function product(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
