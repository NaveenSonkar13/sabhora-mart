<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // Show COD orders and only successfully paid online orders.
        $query = Order::query()
            ->where(function ($paymentQuery) {
                $paymentQuery
                    ->where('payment_method', 'cod')
                    ->orWhere(function ($onlineQuery) {
                        $onlineQuery
                            ->where('payment_method', 'online')
                            ->where('payment_status', 'paid');
                    });
            })
            ->latest();

        // Search orders and customers.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', '%' . $search . '%')
                    ->orWhere('customer_name', 'like', '%' . $search . '%')
                    ->orWhere('customer_email', 'like', '%' . $search . '%');
            });
        }

        // Preserve existing order-status filter.
        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Unpaid online orders cannot be opened in Admin Order Details.
        if (
            $order->payment_method === 'online' &&
            $order->payment_status !== 'paid'
        ) {
            abort(404);
        }

        $order->load('items');

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        // Prevent shipping or delivering unpaid online orders.
        if (
            $order->payment_method === 'online' &&
            $order->payment_status !== 'paid'
        ) {
            abort(404);
        }

        $validated = $request->validate([
            'order_status' => [
                'required',
                'in:pending,processing,shipped,delivered,cancelled'
            ],
        ]);

        $order->update($validated);

        return back()->with(
            'success',
            'Order status updated successfully.'
        );
    }
}
