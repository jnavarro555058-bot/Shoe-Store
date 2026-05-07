<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Payment History') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">Review transactions and filter logs by order or customer.</p>
            </div>
            <a href="{{ route('payments.create') }}" class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                Process Payment
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <form method="GET" action="{{ route('payments.index') }}" class="bg-white border border-gray-200 rounded-lg p-4">
                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="customer">Customer</label>
                        <input type="text" name="customer" id="customer" value="{{ request('customer') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500" placeholder="Search customer">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="order_id">Order ID</label>
                        <input type="number" name="order_id" id="order_id" value="{{ request('order_id') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500" placeholder="Filter by order">
                    </div>
                    <div class="flex items-end gap-3">
                        <button type="submit" class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Filter</button>
                        <a href="{{ route('payments.index') }}" class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Reset</a>
                    </div>
                </div>
            </form>

            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="border-b text-left text-gray-500">
                            <tr>
                                <th class="py-3 pr-4">Date</th>
                                <th class="py-3 pr-4">Order</th>
                                <th class="py-3 pr-4">Customer</th>
                                <th class="py-3 pr-4">Product</th>
                                <th class="py-3 pr-4">Amount Paid</th>
                                <th class="py-3 pr-4">Remaining Balance</th>
                                <th class="py-3 pr-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($payments as $payment)
                                <tr>
                                    <td class="py-3 pr-4 text-gray-700">{{ $payment->created_at->format('M d, Y') }}</td>
                                    <td class="py-3 pr-4 font-medium text-gray-900">#{{ $payment->order_id }}</td>
                                    <td class="py-3 pr-4 text-gray-700">{{ $payment->order?->customer_name ?? 'N/A' }}</td>
                                    <td class="py-3 pr-4 text-gray-700">{{ $payment->order?->shoeProduct?->product_name ?? 'N/A' }}</td>
                                    <td class="py-3 pr-4 text-gray-700">PHP {{ number_format($payment->amount_paid, 2) }}</td>
                                    <td class="py-3 pr-4 text-gray-700">PHP {{ number_format($payment->remaining_balance, 2) }}</td>
                                    <td class="py-3 pr-4 text-gray-700">{{ $payment->payment_status }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="py-4 text-gray-500" colspan="7">No payment records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $payments->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
