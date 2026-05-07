<?php

use App\Domain\ProductCatalog\Actions\CreateProductAction;
use App\Domain\ProductCatalog\DTOs\CreateProductDTO;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public string $name = '';
    public string $description = '';
    public string $price = '';
    public string $stock_quantity = '';
    public string $image_url = '';

    public function save(CreateProductAction $action): void
    {
        $validated = $this->validate([
            'name'           => ['required', 'string', 'max:255'],
            'description'    => ['required', 'string'],
            'price'          => ['required', 'numeric', 'min:0.01'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'image_url'      => ['nullable', 'url'],
        ]);

        $vendor = auth()->user()->vendor;

        $dto = CreateProductDTO::fromArray([
            ...$validated,
            'vendor_id' => $vendor->id,
        ]);

        $action->execute($dto);

        session()->flash('success', 'Product created successfully!');
        $this->redirect(route('vendor.products.index'));
    }
}; ?>

<div>
    <div class="max-w-2xl mx-auto px-4 py-8">
        <a href="{{ route('vendor.products.index') }}" class="text-indigo-600 text-sm hover:underline mb-6 block">← Back to Products</a>
        <h1 class="text-2xl font-bold mb-6">Add New Product</h1>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <form wire:submit="save">
                <div class="mb-4">
                    <x-input-label for="name" value="Product Name" />
                    <x-text-input wire:model="name" id="name" class="block mt-1 w-full" type="text" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div class="mb-4">
                    <x-input-label for="description" value="Description" />
                    <textarea wire:model="description" id="description" rows="4" class="block mt-1 w-full border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:ring-indigo-500"></textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <x-input-label for="price" value="Price ($)" />
                        <x-text-input wire:model="price" id="price" class="block mt-1 w-full" type="number" step="0.01" min="0" />
                        <x-input-error :messages="$errors->get('price')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="stock_quantity" value="Stock Quantity" />
                        <x-text-input wire:model="stock_quantity" id="stock_quantity" class="block mt-1 w-full" type="number" min="0" />
                        <x-input-error :messages="$errors->get('stock_quantity')" class="mt-2" />
                    </div>
                </div>
                <div class="mb-6">
                    <x-input-label for="image_url" value="Image URL (optional)" />
                    <x-text-input wire:model="image_url" id="image_url" class="block mt-1 w-full" type="url" />
                    <x-input-error :messages="$errors->get('image_url')" class="mt-2" />
                </div>
                <div class="flex justify-end">
                    <x-primary-button>Create Product</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</div>