<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Edit Shoe Product') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">Update the shoe details currently in stock.</p>
            </div>
            <a href="{{ route('shoe-products.index') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">Back to list</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <form method="POST" action="{{ route('shoe-products.update', $shoeProduct) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <x-input-label for="product_name" :value="__('Product Name')" />
                            <x-text-input id="product_name" class="block mt-1 w-full" type="text" name="product_name" :value="old('product_name', $shoeProduct->product_name)" required />
                            <x-input-error :messages="$errors->get('product_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="brand" :value="__('Brand')" />
                            <x-text-input id="brand" class="block mt-1 w-full" type="text" name="brand" :value="old('brand', $shoeProduct->brand)" required />
                            <x-input-error :messages="$errors->get('brand')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <x-input-label for="category" :value="__('Category')" />
                            <select id="category" name="category" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500" required>
                                @foreach (['Sneakers', 'Running Shoes', 'Sandals', 'Boots', 'Formal Shoes'] as $category)
                                    <option value="{{ $category }}" @selected(old('category', $shoeProduct->category) === $category)>{{ $category }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="size" :value="__('Size')" />
                            <x-text-input id="size" class="block mt-1 w-full" type="text" name="size" :value="old('size', $shoeProduct->size)" required />
                            <x-input-error :messages="$errors->get('size')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <x-input-label for="color" :value="__('Color')" />
                            <x-text-input id="color" class="block mt-1 w-full" type="text" name="color" :value="old('color', $shoeProduct->color)" required />
                            <x-input-error :messages="$errors->get('color')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="stock_quantity" :value="__('Stock Quantity')" />
                            <x-text-input id="stock_quantity" class="block mt-1 w-full" type="number" min="0" name="stock_quantity" :value="old('stock_quantity', $shoeProduct->stock_quantity)" required />
                            <x-input-error :messages="$errors->get('stock_quantity')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="price" :value="__('Price')" />
                        <x-text-input id="price" class="block mt-1 w-full" type="number" step="0.01" min="0" name="price" :value="old('price', $shoeProduct->price)" required />
                        <x-input-error :messages="$errors->get('price')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" :value="__('Description')" />
                        <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">{{ old('description', $shoeProduct->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>{{ __('Update Product') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
