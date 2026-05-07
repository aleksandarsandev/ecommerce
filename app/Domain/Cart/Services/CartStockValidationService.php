<?php

namespace App\Domain\Cart\Services;

use App\Domain\Cart\Models\CartItem;
use App\Domain\ProductCatalog\Models\Product;

class CartStockValidationService
{
    public function validateItem(Product $product, int $quantity): bool
    {
        return $product->stock_quantity >= $quantity;
    }

    public function validateCart(\App\Domain\Cart\Models\Cart $cart): array
    {
        $errors = [];

        foreach ($cart->items()->with('product')->get() as $item) {
            if (!$this->validateItem($item->product, $item->quantity)) {
                $errors[] = [
                    'product' => $item->product->name,
                    'requested' => $item->quantity,
                    'available' => $item->product->stock_quantity,
                ];
            }
        }

        return $errors;
    }
}
