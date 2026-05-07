<?php

namespace App\Domain\ProductCatalog\DTOs;

class CreateProductDTO
{
    public function __construct(
        public readonly string $vendor_id,
        public readonly string $name,
        public readonly string $description,
        public readonly float $price,
        public readonly int $stock_quantity,
        public readonly ?string $image_url = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            vendor_id: $data['vendor_id'],
            name: $data['name'],
            description: $data['description'],
            price: $data['price'],
            stock_quantity: $data['stock_quantity'],
            image_url: $data['image_url'] ?? null,
        );
    }
}
