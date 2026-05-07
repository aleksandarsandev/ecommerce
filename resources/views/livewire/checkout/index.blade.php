<?php

use App\Domain\Cart\Models\Cart;
use App\Domain\OrderManagement\Enums\PaymentMethod;
use App\Domain\OrderManagement\Services\CheckoutService;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public string $payment_method = 'credit_card';

    public function checkout(CheckoutService $checkoutService): void
    {
        $this->validate([
            'payment_method' => ['required', 'in:credit_card,wallet'],
        ]);

        $cart = Cart::where('user_id', auth()->id())
            ->with('items.product')
            ->firstOrFail();

        try {
            $order = $checkoutService->handle($cart, $this->payment_method);
            $this->redirect(route('buyer.orders.show', $order));
        } catch (\Illuminate\Validation\ValidationException $e) {
            $errors = $e->errors();
            $message = collect($errors)->flatten()->first();
            session()->flash('error', $message);
        }
    }

    public function with(): array
    {
        $cart = Cart::where('user_id', auth()->id())
            ->with('items.product.vendor')
            ->first();

        return [
            'cart'  => $cart,
            'total' => $cart?->total() ?? 0,
        ];
    }
}; ?>

<div>
    <div class="max-w-3xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">Checkout</h1>

        @if(session('error'))
            <div class="bg-red-100 text-red-800 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Order Summary --}}
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="font-bold text-gray-800 mb-4">Order Summary</h2>
                @foreach($cart?->items ?? [] as $item)
                    <div class="flex justify-between text-sm py-2 border-b last:border-0">
                        <span class="text-gray-700">{{ $item->product->name }} x{{ $item->quantity }}</span>
                        <span class="font-medium">${{ number_format($item->product->price * $item->quantity, 2) }}</span>
                    </div>
                @endforeach
                <div class="flex justify-between font-bold text-lg mt-4 pt-2 border-t">
                    <span>Total</span>
                    <span class="text-indigo-600">${{ number_format($total ?? 0, 2) }}</span>
                </div>
                @if($total?? 0 > 999)
                    <p class="text-red-500 text-xs mt-2">⚠ Orders over $999 will be declined.</p>
                @endif
            </div>

            {{-- Payment --}}
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="font-bold text-gray-800 mb-4">Payment Method</h2>
                <div class="space-y-3 mb-6">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input wire:model="payment_method" type="radio" value="credit_card" class="text-indigo-600" />
                        <span class="text-gray-700">Credit Card</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input wire:model="payment_method" type="radio" value="wallet" class="text-indigo-600" />
                        <span class="text-gray-700">Wallet</span>
                    </label>
                </div>
                <button wire:click="checkout" wire:loading.attr="disabled" class="w-full bg-indigo-600  py-3 rounded-md hover:bg-indigo-700 font-medium disabled:opacity-50">
                    <span wire:loading.remove>Place Order</span>
                    <span wire:loading>Processing...</span>
                </button>
            </div>
        </div>
    </div>
</div>
