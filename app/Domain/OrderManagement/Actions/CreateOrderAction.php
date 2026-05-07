<?php

namespace App\Domain\OrderManagement\Actions;

use App\Domain\Cart\Models\Cart;
use App\Domain\OrderManagement\DTOs\CreateOrderDTO;
use App\Domain\OrderManagement\Enums\OrderStatus;
use App\Domain\OrderManagement\Models\Order;

class CreateOrderAction
{
    public function execute(Cart $cart, CreateOrderDTO $dto): Order
    {
        $items = $cart->items()->with('product')->get();

        $total = $items->sum(fn($item) => $item->product->price * $item->quantity);

        $order = Order::create([
            'user_id'        => $dto->user_id,
            'status'         => OrderStatus::Pending->value,
            'payment_method' => $dto->payment_method,
            'total_amount'   => $total,
        ]);

        foreach ($items as $item) {
            $order->items()->create([
                'product_id' => $item->product_id,
                'vendor_id'  => $item->product->vendor_id,
                'quantity'   => $item->quantity,
                'unit_price' => $item->product->price,
                'status'     => OrderStatus::Pending->value,
            ]);
        }

        return $order;
    }
}
