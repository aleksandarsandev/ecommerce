<?php

namespace App\Domain\Cart\Models;

use App\Domain\IdentityAndAccess\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = ['user_id'];

    protected static function newFactory(): \Database\Factories\CartFactory
    {
        return \Database\Factories\CartFactory::new();
    }
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function total(): float
    {
        return $this->items->sum(fn($item) => $item->product->price * $item->quantity);
    }
}
