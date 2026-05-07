<?php

use App\Domain\ProductCatalog\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public function deleteProduct(string $productId): void
    {
        $vendor = auth()->user()->vendor;
        $product = Product::where('vendor_id', $vendor->id)->findOrFail($productId);
        $product->delete();
        session()->flash('success', 'Product deleted.');
    }

    public function with(): array
    {
        $vendor = auth()->user()->vendor;
        return [
            'products' => Product::where('vendor_id', $vendor->id)
                ->latest()
                ->paginate(10),
        ];
    }
}; ?>

<div>
    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">My Products</h1>
            <a href="{{ route('vendor.products.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                + Add Product
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        @if($products->isEmpty())
            <div class="bg-white rounded-lg shadow-sm p-12 text-center text-gray-500">
                No products yet. <a href="{{ route('vendor.products.create') }}" class="text-indigo-600 hover:underline">Add your first product!</a>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="text-left px-4 py-3 text-gray-600">Product</th>
                        <th class="text-left px-4 py-3 text-gray-600">Price</th>
                        <th class="text-left px-4 py-3 text-gray-600">Stock</th>
                        <th class="text-left px-4 py-3 text-gray-600">Status</th>
                        <th class="text-right px-4 py-3 text-gray-600">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $product)
                        <tr class="border-b last:border-0 hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $product->name }}</td>
                            <td class="px-4 py-3 text-gray-600">${{ number_format($product->price, 2) }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $product->stock_quantity }}</td>
                            <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        {{ $product->status->value === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($product->status->value) }}
                                    </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('vendor.products.edit', $product) }}" class="text-indigo-600 hover:underline">Edit</a>
                                <button wire:click="deleteProduct('{{ $product->id }}')" wire:confirm="Are you sure?" class="text-red-500 hover:underline">Delete</button>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <div class="p-4">{{ $products->links() }}</div>
            </div>
        @endif
    </div>
</div>