<?php

namespace App\Domain\Cart\Actions;

use App\Domain\Cart\Models\Cart;
use App\Domain\Cart\Models\CartItem;
use App\Domain\Cart\Services\CartStockValidationService;
use App\Domain\ProductCatalog\Models\Product;
use Illuminate\Validation\ValidationException;

class AddToCartAction
{
    public function __construct(
        private CartStockValidationService $stockValidator
    ) {}

    public function execute(Cart $cart, Product $product, int $quantity = 1): CartItem
    {
        $existing = $cart->items()->where('product_id', $product->id)->first();
        $newQuantity = $existing ? $existing->quantity + $quantity : $quantity;

        if (!$this->stockValidator->validateItem($product, $newQuantity)) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$product->stock_quantity} units available for {$product->name}.",
            ]);
        }

        if ($existing) {
            $existing->update(['quantity' => $newQuantity]);
            return $existing->fresh();
        }

        return $cart->items()->create([
            'product_id' => $product->id,
            'quantity'   => $quantity,
        ]);
    }
}
