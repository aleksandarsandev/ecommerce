<?php

namespace App\Domain\OrderManagement\DTOs;

class CreateOrderDTO
{
    public function __construct(
        public readonly int $user_id,
        public readonly string $payment_method,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            user_id: $data['user_id'],
            payment_method: $data['payment_method'],
        );
    }
}
