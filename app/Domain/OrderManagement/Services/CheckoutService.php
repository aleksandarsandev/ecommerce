<?php

namespace App\Domain\OrderManagement\Services;

use App\Domain\Cart\Models\Cart;
use App\Domain\Cart\Services\CartStockValidationService;
use App\Domain\OrderManagement\Actions\CreateOrderAction;
use App\Domain\OrderManagement\DTOs\CreateOrderDTO;
use App\Domain\OrderManagement\Enums\OrderStatus;
use App\Domain\OrderManagement\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(
        private CartStockValidationService $stockValidator,
        private CreateOrderAction $createOrder,
        private PaymentSimulatorService $paymentSimulator,
    ) {}

    public function handle(Cart $cart, string $paymentMethod): Order
    {
        if ($cart->items()->count() === 0) {
            throw ValidationException::withMessages([
                'cart' => 'Your cart is empty.',
            ]);
        }

        $stockErrors = $this->stockValidator->validateCart($cart);
        if (!empty($stockErrors)) {
            throw ValidationException::withMessages([
                'stock' => 'Some items in your cart are out of stock.',
            ]);
        }

        return DB::transaction(function () use ($cart, $paymentMethod) {
            $dto = CreateOrderDTO::fromArray([
                'user_id'        => $cart->user_id,
                'payment_method' => $paymentMethod,
            ]);

            $order = $this->createOrder->execute($cart, $dto);

            $paymentSuccess = $this->paymentSimulator->process(
                (float) $order->total_amount
            );

            if (!$paymentSuccess) {
                throw ValidationException::withMessages([
                    'payment' => 'Payment failed. Orders over $999 cannot be processed.',
                ]);
            }

            // Decrement stock
            foreach ($cart->items()->with('product')->get() as $item) {
                $item->product->decrement('stock_quantity', $item->quantity);
            }

            // Update order status to paid
            $order->update(['status' => OrderStatus::Paid->value]);

            // Clear the cart
            $cart->items()->delete();

            return $order->fresh();
        });
    }
}
