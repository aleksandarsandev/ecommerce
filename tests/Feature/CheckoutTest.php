<?php

namespace Tests\Feature;

use App\Domain\Cart\Models\Cart;
use App\Domain\Cart\Models\CartItem;
use App\Domain\IdentityAndAccess\Models\User;
use App\Domain\OrderManagement\Enums\OrderStatus;
use App\Domain\OrderManagement\Services\CheckoutService;
use App\Domain\ProductCatalog\Models\Product;
use App\Domain\ProductCatalog\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Cart $cart;
    private Vendor $vendor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user   = User::factory()->create();
        $this->vendor = Vendor::factory()->create();
        $this->cart   = Cart::factory()->create(['user_id' => $this->user->id]);
    }

    // -------------------------------------------------------------------------
    // Helper
    // -------------------------------------------------------------------------

    private function addProductToCart(float $price, int $stock, int $quantity): Product
    {
        $product = Product::factory()->create([
            'vendor_id'      => $this->vendor->id,
            'price'          => $price,
            'stock_quantity' => $stock,
        ]);

        CartItem::factory()->create([
            'cart_id'    => $this->cart->id,
            'product_id' => $product->id,
            'quantity'   => $quantity,
        ]);

        return $product;
    }

    // -------------------------------------------------------------------------
    // Scenario 1 — Successful checkout, stock decremented
    // -------------------------------------------------------------------------

    public function test_successful_checkout_decrements_stock_and_clears_cart(): void
    {
        $product = $this->addProductToCart(price: 100.00, stock: 10, quantity: 2);

        $order = app(CheckoutService::class)->handle($this->cart, 'credit_card');

        // Order created and marked as paid
        $this->assertNotNull($order);
        $this->assertEquals(OrderStatus::Paid, $order->status);
        $this->assertEquals('200.00', $order->total_amount);

        // Stock decremented by the ordered quantity
        $this->assertEquals(8, $product->fresh()->stock_quantity);

        // Cart cleared
        $this->assertEquals(0, $this->cart->items()->count());
    }

    // -------------------------------------------------------------------------
    // Scenario 2 — Payment rejected (order > $999), cart stays intact
    // -------------------------------------------------------------------------

    public function test_checkout_fails_when_order_exceeds_999_and_cart_stays_intact(): void
    {
        $product = $this->addProductToCart(price: 500.00, stock: 10, quantity: 2); // total = $1000

        $this->expectException(ValidationException::class);

        try {
            app(CheckoutService::class)->handle($this->cart, 'credit_card');
        } catch (ValidationException $e) {
            // Payment failure message present
            $this->assertArrayHasKey('payment', $e->errors());

            // Cart items still intact
            $this->assertEquals(1, $this->cart->items()->count());

            // Stock not decremented
            $this->assertEquals(10, $product->fresh()->stock_quantity);

            throw $e;
        }
    }

    // -------------------------------------------------------------------------
    // Scenario 3 — Checkout fails when a product has insufficient stock
    // -------------------------------------------------------------------------

    public function test_checkout_fails_when_product_has_insufficient_stock(): void
    {
        // Cart requests 5 but only 2 in stock
        $product = $this->addProductToCart(price: 50.00, stock: 2, quantity: 5);

        $this->expectException(ValidationException::class);

        try {
            app(CheckoutService::class)->handle($this->cart, 'credit_card');
        } catch (ValidationException $e) {
            // Stock validation error present
            $this->assertArrayHasKey('stock', $e->errors());

            // No order created
            $this->assertDatabaseMissing('orders', ['user_id' => $this->user->id]);

            // Stock unchanged
            $this->assertEquals(2, $product->fresh()->stock_quantity);

            throw $e;
        }
    }
}
