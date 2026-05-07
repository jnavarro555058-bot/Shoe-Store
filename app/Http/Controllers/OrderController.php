<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ShoeProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('shoeProduct', 'payments')->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        $products = ShoeProduct::orderBy('product_name')->get();

        return view('orders.create', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'shoe_product_id' => ['required', 'exists:shoe_products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'string', Rule::in(['Pending', 'Shipped', 'Delivered'])],
        ]);

        $product = ShoeProduct::findOrFail($validated['shoe_product_id']);

        if ($product->stock_quantity < $validated['quantity']) {
            throw ValidationException::withMessages([
                'quantity' => 'Not enough stock is available for this shoe product.',
            ]);
        }

        $totalCost = $validated['quantity'] * $product->price;

        Order::create([
            'customer_name' => $validated['customer_name'],
            'shoe_product_id' => $product->id,
            'quantity' => $validated['quantity'],
            'total_cost' => $totalCost,
            'status' => $validated['status'],
        ]);

        $product->decrement('stock_quantity', $validated['quantity']);

        return redirect()->route('orders.index')->with('status', 'Order created successfully.');
    }
}
