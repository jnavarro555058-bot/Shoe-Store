<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Process Payment') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">Record a payment and automatically update the remaining balance.</p>
            </div>
            <a href="{{ route('payments.index') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">Payment history</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <form method="POST" action="{{ route('payments.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="order_id" :value="__('Order')" />
                        <select id="order_id" name="order_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500" required>
                            <option value="">Select order</option>
                            @foreach ($orders as $order)
                                @php
                                    $paidSoFar = $order->payments->sum('amount_paid');
                                    $balance = max($order->total_cost - $paidSoFar, 0);
                                @endphp
                                <option value="{{ $order->id }}" @selected(old('order_id') == $order->id)>
                                    #{{ $order->id }} - {{ $order->customer_name }} - {{ $order->shoeProduct?->product_name ?? 'N/A' }} - Balance PHP {{ number_format($balance, 2) }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('order_id')" class="mt-2" />
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <x-input-label for="amount_paid" :value="__('Amount Paid')" />
                            <x-text-input id="amount_paid" class="block mt-1 w-full" type="number" step="0.01" min="0" name="amount_paid" :value="old('amount_paid')" required />
                            <x-input-error :messages="$errors->get('amount_paid')" class="mt-2" />
                        </div>
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 text-sm text-gray-600">
                            Payments are logged against the selected order and the system calculates the remaining balance for you.
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>{{ __('Save Payment') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
