<?php

namespace App\Domain\ProductCatalog\Actions;

use App\Domain\ProductCatalog\DTOs\CreateProductDTO;
use App\Domain\ProductCatalog\Models\Product;

class CreateProductAction
{
    public function execute(CreateProductDTO $dto): Product
    {
        return Product::create([
            'vendor_id'      => $dto->vendor_id,
            'name'           => $dto->name,
            'description'    => $dto->description,
            'price'          => $dto->price,
            'stock_quantity' => $dto->stock_quantity,
            'image_url'      => $dto->image_url,
        ]);
    }
}
