<?php

use App\Domain\Cart\Actions\AddToCartAction;
use App\Domain\Cart\Models\Cart;
use App\Domain\ProductCatalog\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public Product $product;
    public int $quantity = 1;

    public function mount(Product $product): void
    {
        $this->product = $product->load('vendor');
    }

    public function addToCart(AddToCartAction $action): void
    {
        if (!auth()->check()) {
            $this->redirect(route('login'));
            return;
        }

        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);

        try {
            $action->execute($cart, $this->product, $this->quantity);
            session()->flash('success', 'Product added to cart!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            session()->flash('error', $e->getMessage());
        }
    }
}; ?>

<div>
    <div class="max-w-5xl mx-auto px-4 py-8">
        <a href="{{ route('market.index') }}" class="text-indigo-600 text-sm hover:underline mb-6 block">← Back to Marketplace</a>

        @if(session('success') || session('error'))
            <div
                x-data="{ open: true }"
                x-show="open"
                class="fixed inset-0 flex items-center justify-center z-50"
            >
                {{-- Backdrop --}}
                <div class="fixed inset-0 bg-black opacity-30" @click="open = false"></div>

                {{-- Modal --}}
                <div class="relative bg-white rounded-lg shadow-lg p-6 max-w-sm w-full mx-4 z-10">
                    @if(session('success'))
                        <div class="flex items-center gap-3 text-green-700">
                            <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <p class="text-sm font-medium">{{ session('success') }}</p>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="flex items-center gap-3 text-red-700">
                            <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <p class="text-sm font-medium">{{ session('error') }}</p>
                        </div>
                    @endif

                    <button @click="open = false" class="mt-4 w-full bg-indigo-600 text-sm py-2 rounded-md hover:bg-indigo-700">
                        Close
                    </button>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-2 gap-8 p-8">
            <div>
                <img src="{{ 'https://placehold.co/600x400' }}" alt="{{ $product->name }}" class="w-full rounded-lg object-cover" />
            </div>
            <div>
                <p class="text-sm text-gray-500 mb-1">{{ $product->vendor->shop_name }}</p>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
                <p class="text-3xl text-indigo-600 font-bold mb-4">${{ number_format($product->price, 2) }}</p>
                <p class="text-gray-600 mb-6">{{ $product->description }}</p>
                <p class="text-sm text-gray-500 mb-4">
                    {{ $product->stock_quantity > 0 ? $product->stock_quantity . ' in stock' : 'Out of stock' }}
                </p>

                @if($product->stock_quantity > 0)
                    <div class="flex items-center gap-4 mb-4">
                        <label class="text-sm text-gray-600">Quantity</label>
                        <input wire:model="quantity" type="number" min="1" max="{{ $product->stock_quantity }}" class="w-20 border-gray-300 rounded-md shadow-sm text-sm" />
                    </div>
                    <button wire:click="addToCart" class="w-full bg-indigo-600 py-3 rounded-md hover:bg-indigo-700 font-medium">
                        Add to Cart
                    </button>
                @else
                    <button disabled class="w-full bg-gray-300 py-3 rounded-md cursor-not-allowed font-medium">
                        Out of Stock
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
