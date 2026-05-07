<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $paymentsQuery = Payment::with(['order.shoeProduct'])->latest();

        if ($request->filled('order_id')) {
            $paymentsQuery->where('order_id', $request->integer('order_id'));
        }

        if ($request->filled('customer')) {
            $paymentsQuery->whereHas('order', function ($query) use ($request) {
                $query->where('customer_name', 'like', '%'.$request->string('customer').'%');
            });
        }

        $payments = $paymentsQuery->paginate(10)->withQueryString();
        $orders = Order::with('shoeProduct')->latest()->get();

        return view('payments.index', compact('payments', 'orders'));
    }

    public function create(): View
    {
        $orders = Order::with('shoeProduct', 'payments')->latest()->get();

        return view('payments.create', compact('orders'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'amount_paid' => ['required', 'numeric', 'min:0'],
        ]);

        $order = Order::with('payments')->findOrFail($validated['order_id']);
        $paidSoFar = $order->payments->sum('amount_paid');
        $remainingBefore = max($order->total_cost - $paidSoFar, 0);

        if ($validated['amount_paid'] > $remainingBefore) {
            throw ValidationException::withMessages([
                'amount_paid' => 'Payment amount cannot exceed the remaining balance.',
            ]);
        }

        $remainingBalance = max($remainingBefore - $validated['amount_paid'], 0);

        $paymentStatus = $remainingBalance <= 0
            ? 'Paid'
            : ($validated['amount_paid'] > 0 ? 'Partial' : 'Unpaid');

        Payment::create([
            'order_id' => $order->id,
            'amount_paid' => $validated['amount_paid'],
            'remaining_balance' => $remainingBalance,
            'payment_status' => $paymentStatus,
        ]);

        return redirect()->route('payments.index')->with('status', 'Payment recorded successfully.');
    }
}
