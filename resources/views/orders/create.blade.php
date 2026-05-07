<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Create Order') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">Create a customer order and let the total calculate from quantity and price.</p>
            </div>
            <a href="{{ route('orders.index') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">Order summary</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <form method="POST" action="{{ route('orders.store') }}" class="space-y-6">
                    @csrf

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <x-input-label for="customer_name" :value="__('Customer Name')" />
                            <x-text-input id="customer_name" class="block mt-1 w-full" type="text" name="customer_name" :value="old('customer_name')" required />
                            <x-input-error :messages="$errors->get('customer_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="status" :value="__('Order Status')" />
                            <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500" required>
                                @foreach (['Pending', 'Shipped', 'Delivered'] as $status)
                                    <option value="{{ $status }}" @selected(old('status', 'Pending') === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <x-input-label for="shoe_product_id" :value="__('Shoe Product')" />
                            <select id="shoe_product_id" name="shoe_product_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500" required>
                                <option value="">Select product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" @selected(old('shoe_product_id') == $product->id)>
                                        {{ $product->product_name }} - PHP {{ number_format($product->price, 2) }} - Stock {{ $product->stock_quantity }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('shoe_product_id')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="quantity" :value="__('Quantity')" />
                            <x-text-input id="quantity" class="block mt-1 w-full" type="number" min="1" name="quantity" :value="old('quantity', 1)" required />
                            <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 text-sm text-gray-600">
                        Total cost is computed automatically using quantity multiplied by the selected product price.
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>{{ __('Save Order') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
