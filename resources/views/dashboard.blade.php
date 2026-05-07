<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Shoe Store Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid gap-4 md:grid-cols-3">
                <div class="bg-white border border-gray-200 rounded-lg p-5">
                    <p class="text-sm text-gray-500">Shoe Products</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $shoeProductsCount }}</p>
                </div>
                <div class="bg-white border border-gray-200 rounded-lg p-5">
                    <p class="text-sm text-gray-500">Orders</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $ordersCount }}</p>
                </div>
                <div class="bg-white border border-gray-200 rounded-lg p-5">
                    <p class="text-sm text-gray-500">Payments</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $paymentsCount }}</p>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900">Recent Shoe Products</h3>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-500 border-b">
                            <tr>
                                <th class="py-3 pr-4">Product</th>
                                <th class="py-3 pr-4">Category</th>
                                <th class="py-3 pr-4">Stock</th>
                                <th class="py-3 pr-4">Price</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($recentProducts as $product)
                                <tr>
                                    <td class="py-3 pr-4 font-medium text-gray-900">{{ $product->product_name }}</td>
                                    <td class="py-3 pr-4 text-gray-700">{{ $product->category }}</td>
                                    <td class="py-3 pr-4 text-gray-700">{{ $product->stock_quantity }}</td>
                                    <td class="py-3 pr-4 text-gray-700">PHP {{ number_format($product->price, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="py-3 text-gray-500" colspan="4">No shoe products yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Orders</h3>
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="text-left text-gray-500 border-b">
                                <tr>
                                    <th class="py-3 pr-4">Customer</th>
                                    <th class="py-3 pr-4">Product</th>
                                    <th class="py-3 pr-4">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($recentOrders as $order)
                                    <tr>
                                        <td class="py-3 pr-4 font-medium text-gray-900">{{ $order->customer_name }}</td>
                                        <td class="py-3 pr-4 text-gray-700">{{ $order->shoeProduct?->product_name ?? 'N/A' }}</td>
                                        <td class="py-3 pr-4 text-gray-700">PHP {{ number_format($order->total_cost, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="py-3 text-gray-500" colspan="3">No orders yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Payments</h3>
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="text-left text-gray-500 border-b">
                                <tr>
                                    <th class="py-3 pr-4">Customer</th>
                                    <th class="py-3 pr-4">Amount</th>
                                    <th class="py-3 pr-4">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($recentPayments as $payment)
                                    <tr>
                                        <td class="py-3 pr-4 font-medium text-gray-900">{{ $payment->order?->customer_name ?? 'N/A' }}</td>
                                        <td class="py-3 pr-4 text-gray-700">PHP {{ number_format($payment->amount_paid, 2) }}</td>
                                        <td class="py-3 pr-4 text-gray-700">{{ $payment->payment_status }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="py-3 text-gray-500" colspan="3">No payments yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
