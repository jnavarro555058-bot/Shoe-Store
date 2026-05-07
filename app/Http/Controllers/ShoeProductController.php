<?php

namespace App\Http\Controllers;

use App\Models\ShoeProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ShoeProductController extends Controller
{
    public function index(): View
    {
        $products = ShoeProduct::latest()->paginate(10);

        return view('shoe products.index', compact('products'));
    }

    public function create(): View
    {
        return view('shoe products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in(['Sneakers', 'Running Shoes', 'Sandals', 'Boots', 'Formal Shoes'])],
            'size' => ['required', 'string', 'max:50'],
            'color' => ['required', 'string', 'max:100'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        ShoeProduct::create($validated);

        return redirect()->route('shoe-products.index')->with('status', 'Shoe product added successfully.');
    }

    public function edit(ShoeProduct $shoeProduct): View
    {
        return view('shoe products.edit', compact('shoeProduct'));
    }

    public function update(Request $request, ShoeProduct $shoeProduct): RedirectResponse
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in(['Sneakers', 'Running Shoes', 'Sandals', 'Boots', 'Formal Shoes'])],
            'size' => ['required', 'string', 'max:50'],
            'color' => ['required', 'string', 'max:100'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $shoeProduct->update($validated);

        return redirect()->route('shoe-products.index')->with('status', 'Shoe product updated successfully.');
    }

    public function destroy(ShoeProduct $shoeProduct): RedirectResponse
    {
        $shoeProduct->delete();

        return redirect()->route('shoe-products.index')->with('status', 'Shoe product deleted successfully.');
    }
}
