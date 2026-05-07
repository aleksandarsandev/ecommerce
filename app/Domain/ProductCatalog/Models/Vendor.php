<?php

namespace App\Domain\ProductCatalog\Models;

use App\Domain\IdentityAndAccess\Models\User;
use Database\Factories\VendorFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'user_id',
        'shop_name',
        'description',
        'logo_url',
    ];

    protected static function newFactory(): VendorFactory
    {
        return VendorFactory::new();
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Product::class);
    }
}
