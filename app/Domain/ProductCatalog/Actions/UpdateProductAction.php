<?php

namespace App\Domain\ProductCatalog\Actions;

use App\Domain\ProductCatalog\Models\Product;

class UpdateProductAction
{
    public function execute(Product $product, array $data): Product
    {
        $product->update([
            'name'           => $data['name'],
            'description'    => $data['description'],
            'price'          => $data['price'],
            'stock_quantity' => $data['stock_quantity'],
            'image_url'      => $data['image_url'] ?? $product->image_url,
        ]);

        return $product->fresh();
    }
}
