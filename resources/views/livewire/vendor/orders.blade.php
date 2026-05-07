<?php

use App\Domain\OrderManagement\Actions\UpdateOrderStatusAction;
use App\Domain\OrderManagement\Enums\OrderStatus;
use App\Domain\OrderManagement\Models\OrderItem;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public function markShipped(string $orderItemId, UpdateOrderStatusAction $action): void
    {
        $vendor = auth()->user()->vendor;
        $item = OrderItem::where('vendor_id', $vendor->id)->findOrFail($orderItemId);
        $order = $item->order;

        try {
            $action->execute($order, OrderStatus::Shipped);
            session()->flash('success', 'Order marked as shipped.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function with(): array
    {
        $vendor = auth()->user()->vendor;
        return [
            'items' => OrderItem::where('vendor_id', $vendor->id)
                ->with(['order.user', 'product'])
                ->latest()
                ->paginate(15),
        ];
    }
}; ?>

<div>
    <div class="max-w-5xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">Orders for My Products</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-800 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        @if($items->isEmpty())
            <div class="bg-white rounded-lg shadow-sm p-12 text-center text-gray-500">No orders yet.</div>
        @else
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="text-left px-4 py-3 text-gray-600">Order</th>
                        <th class="text-left px-4 py-3 text-gray-600">Buyer</th>
                        <th class="text-left px-4 py-3 text-gray-600">Product</th>
                        <th class="text-center px-4 py-3 text-gray-600">Qty</th>
                        <th class="text-right px-4 py-3 text-gray-600">Total</th>
                        <th class="text-left px-4 py-3 text-gray-600">Status</th>
                        <th class="text-right px-4 py-3 text-gray-600">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($items as $item)
                        <tr class="border-b last:border-0 hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-500">#{{ substr($item->order->id, 0, 8) }}</td>
                            <td class="px-4 py-3">{{ $item->order->user->name }}</td>
                            <td class="px-4 py-3 font-medium">{{ $item->product->name }}</td>
                            <td class="px-4 py-3 text-center">{{ $item->quantity }}</td>
                            <td class="px-4 py-3 text-right">${{ number_format($item->unit_price * $item->quantity, 2) }}</td>
                            <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        {{ $item->order->status->value === 'paid' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $item->order->status->value === 'shipped' ? 'bg-blue-100 text-blue-800' : '' }}
                                        {{ $item->order->status->value === 'delivered' ? 'bg-gray-100 text-gray-800' : '' }}
                                    ">
                                        {{ ucfirst($item->order->status->value) }}
                                    </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if($item->order->status === OrderStatus::Paid)
                                    <button wire:click="markShipped('{{ $item->id }}')" class="text-indigo-600 hover:underline text-xs">
                                        Mark Shipped
                                    </button>
                                @else
                                    <span class="text-gray-400 text-xs">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <div class="p-4">{{ $items->links() }}</div>
            </div>
        @endif
    </div>
</div>