<?php

use App\Domain\Cart\Actions\AddToCartAction;
use App\Domain\Cart\Models\Cart;
use App\Domain\ProductCatalog\Models\Product;
use App\Domain\ProductCatalog\Models\Vendor;
use App\Domain\ProductCatalog\Services\MarketplaceSearchService;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new #[Layout('layouts.app')] class extends Component {
    use WithPagination;

    public string $keyword = '';
    public string $vendor_id = '';
    public string $min_price = '';
    public string $max_price = '';

    public function updatedKeyword(): void
    {
        $this->resetPage();
    }

    public function updatedVendorId(): void
    {
        $this->resetPage();
    }

    public function updatedMinPrice(): void
    {
        $this->resetPage();
    }

    public function updatedMaxPrice(): void
    {
        $this->resetPage();
    }

    public function addToCart(string $productId): void
    {
        $product = Product::findOrFail($productId);
        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);

        try {
            app(AddToCartAction::class)->execute($cart, $product);
            session()->flash('success', "{$product->name} added to cart!");
        } catch (\Illuminate\Validation\ValidationException $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function with(): array
    {
        $search = app(MarketplaceSearchService::class);

        return [
            'products' => $search->search([
                    'keyword' => $this->keyword,
                    'vendor_id' => $this->vendor_id,
                    'min_price' => $this->min_price,
                    'max_price' => $this->max_price,
                ]) ?? collect()->paginate(12),
            'vendors' => Vendor::orderBy('shop_name')->get(),
        ];
    }
}; ?>

<div>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">Marketplace</h1>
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
        {{-- Filters --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8 bg-white p-4 rounded-lg shadow-sm">
            <div>
                <label class="block text-sm text-gray-600 mb-1">Search</label>
                <input wire:model.live.debounce.300ms="keyword" type="text" placeholder="Search products..."
                       class="w-full border-gray-300 rounded-md shadow-sm text-sm"/>
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1">Vendor</label>
                <select wire:model.live="vendor_id" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                    <option value="">All Vendors</option>
                    @foreach($vendors ?? [] as $vendor)
                        <option value="{{ $vendor->id }}">{{ $vendor->shop_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1">Min Price ($)</label>
                <input wire:model.live.debounce.300ms="min_price" type="number" placeholder="0"
                       class="w-full border-gray-300 rounded-md shadow-sm text-sm"/>
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1">Max Price ($)</label>
                <input wire:model.live.debounce.300ms="max_price" type="number" placeholder="9999"
                       class="w-full border-gray-300 rounded-md shadow-sm text-sm"/>
            </div>
        </div>

        {{-- Products Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($products ?? [] as $product)
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <img src="{{ 'https://placehold.co/400x300' }}" alt="{{ $product->name }}"
                         class="w-full h-48 object-cover"/>
                    <div class="p-4">
                        <p class="text-xs text-gray-500 mb-1">{{ $product->vendor->shop_name }}</p>
                        <h3 class="font-medium text-gray-900 mb-1 truncate">{{ $product->name }}</h3>
                        <p class="text-indigo-600 font-bold mb-3">${{ number_format($product->price, 2) }}</p>
                        <p class="text-xs text-gray-400 mb-3">{{ $product->stock_quantity }} in stock</p>
                        <a href="{{ route('market.show', $product) }}"
                           class="block text-center bg-indigo-600 text-black text-sm py-2 rounded-md hover:bg-indigo-700">
                            View Product
                        </a>
                        @auth
                            @if($product->stock_quantity > 0)
                                <button wire:click="addToCart('{{ $product->id }}')"
                                        class="block w-full text-center bg-green-600 text-sm py-2 rounded-md hover:bg-green-700">
                                    Add to Cart
                                </button>
                            @else
                                <button disabled
                                        class="block w-full text-center bg-gray-300 text-gray-500 text-sm py-2 rounded-md cursor-not-allowed">
                                    Out of Stock
                                </button>
                            @endif
                        @endauth
                    </div>
                </div>
            @empty
                <div class="col-span-4 text-center text-gray-500 py-12">No products found.</div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            @isset($products)
                {{ $products->links() }}
            @endisset
        </div>
    </div>
</div>
