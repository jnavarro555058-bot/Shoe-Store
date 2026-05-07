<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Shoe Products') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">Manage the shoe catalog with full CRUD control.</p>
            </div>
            <a href="{{ route('shoe-products.create') }}" class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                Add Product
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
                                <th class="py-3 pr-4">Product</th>
                                <th class="py-3 pr-4">Brand</th>
                                <th class="py-3 pr-4">Category</th>
                                <th class="py-3 pr-4">Size</th>
                                <th class="py-3 pr-4">Color</th>
                                <th class="py-3 pr-4">Stock</th>
                                <th class="py-3 pr-4">Price</th>
                                <th class="py-3 pr-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($products as $product)
                                <tr>
                                    <td class="py-3 pr-4 font-medium text-gray-900">{{ $product->product_name }}</td>
                                    <td class="py-3 pr-4 text-gray-700">{{ $product->brand }}</td>
                                    <td class="py-3 pr-4 text-gray-700">{{ $product->category }}</td>
                                    <td class="py-3 pr-4 text-gray-700">{{ $product->size }}</td>
                                    <td class="py-3 pr-4 text-gray-700">{{ $product->color }}</td>
                                    <td class="py-3 pr-4 text-gray-700">{{ $product->stock_quantity }}</td>
                                    <td class="py-3 pr-4 text-gray-700">PHP {{ number_format($product->price, 2) }}</td>
                                    <td class="py-3 pr-4">
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('shoe-products.edit', $product) }}" class="text-sm font-medium text-gray-900 hover:text-gray-600">Edit</a>
                                            <form action="{{ route('shoe-products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-500">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="py-4 text-gray-500" colspan="8">No shoe products found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
