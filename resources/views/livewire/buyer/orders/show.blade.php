<?php

use App\Domain\OrderManagement\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public Order $order;

    public function mount(Order $order): void
    {
        abort_if($order->user_id !== auth()->id(), 403);
        $this->order = $order->load('items.product.vendor');
    }

    public function with(): array
    {
        return ['order' => $this->order];
    }
}; ?>

<div>
    <div class="max-w-3xl mx-auto px-4 py-8">
        <a href="{{ route('buyer.orders.index') }}" class="text-indigo-600 text-sm hover:underline mb-6 block">← Back to Orders</a>

        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-xl font-bold">Order #{{ substr($order->id, 0, 8) }}</h1>
                    <p class="text-sm text-gray-500">{{ $order->created_at->format('M d, Y H:i') }}</p>
                    <p class="text-sm text-gray-500">Payment: {{ ucfirst(str_replace('_', ' ', $order->payment_method->value)) }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-sm font-medium
                    {{ $order->status->value === 'paid' ? 'bg-green-100 text-green-800' : '' }}
                    {{ $order->status->value === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                    {{ $order->status->value === 'shipped' ? 'bg-blue-100 text-blue-800' : '' }}
                    {{ $order->status->value === 'delivered' ? 'bg-gray-100 text-gray-800' : '' }}
                ">
                    {{ ucfirst($order->status->value) }}
                </span>
            </div>

            <table class="w-full text-sm">
                <thead>
                <tr class="border-b text-gray-500">
                    <th class="text-left pb-2">Product</th>
                    <th class="text-left pb-2">Vendor</th>
                    <th class="text-center pb-2">Qty</th>
                    <th class="text-right pb-2">Price</th>
                    <th class="text-right pb-2">Subtotal</th>
                </tr>
                </thead>
                <tbody>
                @foreach($order->items as $item)
                    <tr class="border-b last:border-0">
                        <td class="py-3">{{ $item->product->name }}</td>
                        <td class="py-3 text-gray-500">{{ $item->product->vendor->shop_name }}</td>
                        <td class="py-3 text-center">{{ $item->quantity }}</td>
                        <td class="py-3 text-right">${{ number_format($item->unit_price, 2) }}</td>
                        <td class="py-3 text-right font-medium">${{ number_format($item->unit_price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                <tr>
                    <td colspan="4" class="pt-4 text-right font-bold">Total</td>
                    <td class="pt-4 text-right font-bold text-indigo-600">${{ number_format($order->total_amount, 2) }}</td>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>