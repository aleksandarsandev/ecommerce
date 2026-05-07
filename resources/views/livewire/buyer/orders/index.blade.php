<?php

use App\Domain\OrderManagement\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;

new #[Layout('layouts.app')] class extends Component {
    use WithPagination;

    public function with(): array
    {
        return [
            'orders' => Order::where('user_id', auth()->id())
                ->with('items.product')
                ->latest()
                ->paginate(10),
        ];
    }
}; ?>

<div>
    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">My Orders</h1>

        @if($orders->count() === 0)
            <div class="bg-white rounded-lg shadow-sm p-12 text-center text-gray-500">
                No orders yet. <a href="{{ route('market.index') }}" class="text-indigo-600 hover:underline">Start
                    shopping!</a>
            </div>
        @else
            <div class="space-y-4">
                @foreach($orders ?? [] as $order)
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <p class="text-sm text-gray-500">Order #{{ substr($order->id, 0, 8) }}</p>
                                <p class="text-xs text-gray-400">{{ $order->created_at->format('M d, Y') }}</p>
                            </div>
                            <div class="text-right">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium
                                    {{ $order->status->value === 'paid' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $order->status->value === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $order->status->value === 'shipped' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $order->status->value === 'delivered' ? 'bg-gray-100 text-gray-800' : '' }}
                                ">
                                    {{ ucfirst($order->status->value) }}
                                </span>
                                <p class="font-bold text-gray-900 mt-1">
                                    ${{ number_format($order->total_amount, 2) }}</p>
                            </div>
                        </div>
                        <div class="text-sm text-gray-600 mb-3">
                            {{ $order->items->count() }} item(s): {{ $order->items->pluck('product.name')->join(', ') }}
                        </div>
                        <a href="{{ route('buyer.orders.show', $order) }}"
                           class="text-indigo-600 text-sm hover:underline">View Details →</a>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">
                @isset($orders)
                    {{ $orders->links() }}
                @endisset

            </div>
        @endif
    </div>
</div>
