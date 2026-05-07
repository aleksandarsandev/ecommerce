<?php

namespace App\Domain\OrderManagement\Actions;

use App\Domain\OrderManagement\Enums\OrderStatus;
use App\Domain\OrderManagement\Models\Order;
use Illuminate\Validation\ValidationException;

class UpdateOrderStatusAction
{
    public function execute(Order $order, OrderStatus $newStatus): Order
    {
        if (!$order->status->canTransitionTo($newStatus)) {
            throw ValidationException::withMessages([
                'status' => "Cannot transition from {$order->status->value} to {$newStatus->value}.",
            ]);
        }

        $order->update(['status' => $newStatus->value]);

        return $order->fresh();
    }
}
