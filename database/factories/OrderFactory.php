<?php

namespace Database\Factories;

use App\Domain\IdentityAndAccess\Models\User;
use App\Domain\OrderManagement\Enums\OrderStatus;
use App\Domain\OrderManagement\Enums\PaymentMethod;
use App\Domain\OrderManagement\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->buyer(),
            'status' => OrderStatus::Pending->value,
            'payment_method' => fake()->randomElement(PaymentMethod::cases())->value,
            'total_amount' => fake()->randomFloat(2, 10, 800),
        ];
    }

    public function paid(): static
    {
        return $this->state(fn() => ['status' => OrderStatus::Paid->value]);
    }

    public function shipped(): static
    {
        return $this->state(fn() => ['status' => OrderStatus::Shipped->value]);
    }
}
