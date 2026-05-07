<?php

namespace App\Domain\OrderManagement\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Shipped = 'shipped';
    case Delivered = 'delivered';

    public function canTransitionTo(self $new): bool
    {
        return match($this) {
            self::Pending   => $new === self::Paid,
            self::Paid      => $new === self::Shipped,
            self::Shipped   => $new === self::Delivered,
            self::Delivered => false,
        };
    }
}
