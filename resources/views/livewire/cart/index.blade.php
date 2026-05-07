<?php

use App\Domain\Cart\Actions\RemoveFromCartAction;
use App\Domain\Cart\Models\Cart;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public function mount(): void
    {
        Cart::firstOrCreate(['user_id' => auth()->id()]);
    }

    public function removeItem(string $itemId, RemoveFromCartAction $action): void
    {
        $cart = Cart::where('user_id', auth()->id())->first();
        $item = $cart->items()->findOrFail($itemId);
        $action->execute($item);
    }

    public function updateQuantity(string $itemId, int $quantity): void
    {
        $cart = Cart::where('user_id', auth()->id())->first();
        $item = $cart->items()->with('product')->findOrFail($itemId);

        if ($quantity < 1) {
            $item->delete();
            return;
        }

        if ($quantity > $item->product->stock_quantity) {
            session()->flash('error', "Only {$item->product->stock_quantity} units available.");
            return;
        }

        $item->update(['quantity' => $quantity]);
    }

    public function with(): array
    {
        $cart = Cart::where('user_id', auth()->id())
            ->with('items.product.vendor')
            ->first();

        $grouped = $cart?->items->groupBy('product.vendor.shop_name') ?? collect();

        return [
            'cart'    => $cart,
            'grouped' => $grouped,
            'total'   => $cart?->total() ?? 0,
        ];
    }
}; ?>

<div>
    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">Your Cart</h1>

        @if(session('error'))
            <div class="bg-red-100 text-red-800 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        @if($grouped->isEmpty())
            <div class="bg-white rounded-lg shadow-sm p-12 text-center text-gray-500">
                Your cart is empty.
                <a href="{{ route('market.index') }}" class="text-indigo-600 hover:underline ml-1">Browse products</a>
            </div>
        @else
            @foreach($grouped as $vendorName => $items)
                <div class="bg-white rounded-lg shadow-sm mb-4 overflow-hidden">
                    <div class="bg-gray-50 px-4 py-2 border-b">
                        <p class="font-medium text-gray-700 text-sm">{{ $vendorName }}</p>
                    </div>
                    @foreach($items as $item)
                        <div class="flex items-center gap-4 px-4 py-4 border-b last:border-0">
                            <img src="{{ 'https://placehold.co/80x80' }}" class="w-16 h-16 object-cover rounded" />
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">{{ $item->product->name }}</p>
                                <p class="text-sm text-gray-500">${{ number_format($item->product->price, 2) }} each</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <input wire:change="updateQuantity('{{ $item->id }}', $event.target.value)" type="number" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock_quantity }}" class="w-16 border-gray-300 rounded-md shadow-sm text-sm text-center" />
                            </div>
                            <p class="font-bold text-gray-900 w-20 text-right">${{ number_format($item->product->price * $item->quantity, 2) }}</p>
                            <button wire:click="removeItem('{{ $item->id }}')" class="text-red-500 hover:text-red-700 text-sm">Remove</button>
                        </div>
                    @endforeach
                    <div class="px-4 py-2 text-right text-sm text-gray-600">
                        Subtotal: <span class="font-bold">${{ number_format($items->sum(fn($i) => $i->product->price * $i->quantity), 2) }}</span>
                    </div>
                </div>
            @endforeach

            <div class="bg-white rounded-lg shadow-sm p-4 flex items-center justify-between">
                <p class="text-xl font-bold">Total: ${{ number_format($total, 2) }}</p>
                <a href="{{ route('checkout.index') }}" class="bg-indigo-600 px-6 py-3 rounded-md hover:bg-indigo-700 font-medium">
                    Proceed to Checkout
                </a>
            </div>
        @endif
    </div>
</div>
