<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                <div class="flex items-center gap-3">
                    <flux:icon.shopping-bag class="size-6 text-neutral-500" />
                    <div>
                        <div class="text-2xl font-bold">{{ $ordersCount ?? 0 }}</div>
                        <div class="text-sm text-neutral-500">Orders placed</div>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('orders.index') }}" class="text-sm text-indigo-600 hover:underline">View orders &rarr;</a>
                </div>
            </div>
            <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                <div class="flex items-center gap-3">
                    <flux:icon.heart class="size-6 text-neutral-500" />
                    <div>
                        <div class="text-2xl font-bold">
                            <a href="{{ route('shop') }}" class="text-indigo-600 hover:underline">Shop</a>
                        </div>
                        <div class="text-sm text-neutral-500">Browse products</div>
                    </div>
                </div>
            </div>
            <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                <div class="flex items-center gap-3">
                    <flux:icon.user class="size-6 text-neutral-500" />
                    <div>
                        <div class="text-sm font-medium">{{ auth()->user()->name }}</div>
                        <div class="text-sm text-neutral-500">{{ auth()->user()->email }}</div>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('profile.edit') }}" class="text-sm text-indigo-600 hover:underline">Manage account &rarr;</a>
                </div>
            </div>
        </div>
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
            <h2 class="text-lg font-semibold mb-4">Recent orders</h2>
            @if (isset($recentOrders) && $recentOrders->isNotEmpty())
                <div class="space-y-3">
                    @foreach ($recentOrders as $order)
                        <div class="flex items-center justify-between border-b border-neutral-100 pb-3">
                            <div>
                                <a href="{{ route('orders.show', $order) }}" class="font-medium hover:underline">{{ $order->product->title }}</a>
                                <div class="text-sm text-neutral-500">Order #{{ $order->id }} &middot; {{ $order->created_at->diffForHumans() }}</div>
                            </div>
                            <div class="text-right">
                                <div class="font-medium">R{{ number_format($order->total_amount, 2) }}</div>
                                <span class="text-xs {{ $order->status->value === 'completed' ? 'text-green-600' : ($order->status->value === 'rejected' ? 'text-red-600' : 'text-amber-600') }}">
                                    {{ ucfirst($order->status->value) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    <a href="{{ route('orders.index') }}" class="text-sm text-indigo-600 hover:underline">View all orders &rarr;</a>
                </div>
            @else
                <p class="text-neutral-500">No orders yet.</p>
                <div class="mt-4">
                    <a href="{{ route('shop') }}" class="text-sm text-indigo-600 hover:underline">Start shopping &rarr;</a>
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>
