<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Order Summary') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">Track customer orders, quantities, and order totals.</p>
            </div>
            <a href="{{ route('orders.create') }}" class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                Create Order
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="border-b text-left text-gray-500">
                            <tr>
                                <th class="py-3 pr-4">Date</th>
                                <th class="py-3 pr-4">Customer</th>
                                <th class="py-3 pr-4">Product</th>
                                <th class="py-3 pr-4">Quantity</th>
                                <th class="py-3 pr-4">Total Cost</th>
                                <th class="py-3 pr-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($orders as $order)
                                <tr>
                                    <td class="py-3 pr-4 text-gray-700">{{ $order->created_at->format('M d, Y') }}</td>
                                    <td class="py-3 pr-4 font-medium text-gray-900">{{ $order->customer_name }}</td>
                                    <td class="py-3 pr-4 text-gray-700">{{ $order->shoeProduct?->product_name ?? 'N/A' }}</td>
                                    <td class="py-3 pr-4 text-gray-700">{{ $order->quantity }}</td>
                                    <td class="py-3 pr-4 text-gray-700">PHP {{ number_format($order->total_cost, 2) }}</td>
                                    <td class="py-3 pr-4 text-gray-700">{{ $order->status }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="py-4 text-gray-500" colspan="6">No orders found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
