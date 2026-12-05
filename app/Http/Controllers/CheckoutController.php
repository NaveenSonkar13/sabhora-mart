<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Razorpay\Api\Api;
use Throwable;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'regex:/^[6-9][0-9]{9}$/'],
            'address' => ['required', 'string', 'max:1000'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pincode' => ['required', 'regex:/^[0-9]{6}$/'],
            'landmark' => ['nullable', 'string', 'max:255'],
            'payment' => ['required', 'in:cod,online'],
            'cart' => ['required', 'array', 'min:1'],
            'cart.*.slug' => ['required', 'string'],
            'cart.*.quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $isOnline = $validated['payment'] === 'online';

        // Ensure Razorpay credentials are configured.
        if (
            $isOnline &&
            (!config('services.razorpay.key') ||
             !config('services.razorpay.secret'))
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Razorpay configuration is missing.',
            ], 500);
        }

        $products = collect(config('products'));
        $subtotal = 0;
        $items = [];

        // Calculate prices using the server-side product catalogue.
        foreach ($validated['cart'] as $cartItem) {
            $product = $products->firstWhere('slug', $cartItem['slug']);

            if (!$product) {
                throw ValidationException::withMessages([
                    'cart' => 'A product in your cart is no longer available.',
                ]);
            }

            $quantity = (int) $cartItem['quantity'];
            $price = (float) $product['price'];
            $lineTotal = $price * $quantity;

            $subtotal += $lineTotal;

            $items[] = [
                'product_name' => $product['name'],
                'product_slug' => $product['slug'],
                'price' => $price,
                'quantity' => $quantity,
                'line_total' => $lineTotal,
            ];
        }

        $shipping = $subtotal >= 999 ? 0 : 99;
        $total = $subtotal + $shipping;

        // Create the local order and its items.
        $order = DB::transaction(function () use (
            $validated,
            $items,
            $subtotal,
            $shipping,
            $total,
            $isOnline
        ) {
            $order = Order::create([
                'order_number' => 'SM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'customer_name' => $validated['name'],
                'customer_email' => $validated['email'],
                'customer_phone' => $validated['phone'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'state' => $validated['state'],
                'pincode' => $validated['pincode'],
                'landmark' => $validated['landmark'] ?? null,
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => $total,
                'payment_method' => $isOnline ? 'online' : 'cod',
                'payment_status' => 'pending',
                'order_status' => 'pending',
            ]);

            $order->items()->createMany($items);

            return $order;
        });

        // COD flow remains unchanged.
        if (!$isOnline) {
            return response()->json([
                'success' => true,
                'message' => 'Your order has been placed successfully!',
                'order_number' => $order->order_number,
                'redirect' => route('checkout.success', $order->order_number),
            ]);
        }

        // Create Razorpay Order on the server.
        try {
            $api = new Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            $razorpayOrder = $api->order->create([
                'receipt' => $order->order_number,
                'amount' => (int) round($total * 100),
                'currency' => 'INR',
                'notes' => [
                    'order_number' => $order->order_number,
                ],
            ]);

            $razorpayOrderId = (string) $razorpayOrder['id'];

            $order->update([
                'razorpay_order_id' => $razorpayOrderId,
            ]);

            return response()->json([
                'success' => true,
                'payment_required' => true,
                'key' => config('services.razorpay.key'),
                'razorpay_order_id' => $razorpayOrderId,
                'amount' => (int) $razorpayOrder['amount'],
                'currency' => $razorpayOrder['currency'],
                'name' => 'SABHORA MART',
                'description' => 'Order ' . $order->order_number,
                'order_number' => $order->order_number,
                'prefill' => [
                    'name' => $order->customer_name,
                    'email' => $order->customer_email,
                    'contact' => $order->customer_phone,
                ],
                'theme' => [
                    'color' => '#06432f',
                ],
            ]);

        } catch (Throwable $exception) {
            Log::error('Razorpay order creation failed', [
                'order_number' => $order->order_number,
                'exception' => $exception->getMessage(),
            ]);

            $order->update([
                'payment_status' => 'failed',
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to start online payment. Please try again.',
            ], 502);
        }
    }

    // Verify the payment callback received from Razorpay Checkout.
    public function verifyRazorpayPayment(Request $request)
    {
        $validated = $request->validate([
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_signature' => ['required', 'string'],
        ]);

        // Find the order using the Razorpay Order ID saved on our server.
        $order = Order::where(
            'razorpay_order_id',
            $validated['razorpay_order_id']
        )->firstOrFail();

        if ($order->payment_method !== 'online') {
            return response()->json([
                'success' => false,
                'message' => 'Invalid payment method.',
            ], 422);
        }

        // Make verification idempotent for repeated callbacks.
        if ($order->payment_status === 'paid') {
            return response()->json([
                'success' => true,
                'message' => 'Payment already verified.',
                'redirect' => route('checkout.success', $order->order_number),
            ]);
        }

        $secret = config('services.razorpay.secret');

        // Verify signature using our stored Order ID, not an untrusted ID.
        $expectedSignature = hash_hmac(
            'sha256',
            $order->razorpay_order_id . '|' . $validated['razorpay_payment_id'],
            $secret
        );

        if (!hash_equals($expectedSignature, $validated['razorpay_signature'])) {
            return response()->json([
                'success' => false,
                'message' => 'Payment signature verification failed.',
            ], 422);
        }

        // Fetch payment details directly from Razorpay.
        try {
            $api = new Api(
                config('services.razorpay.key'),
                $secret
            );

            $payment = $api->payment->fetch(
                $validated['razorpay_payment_id']
            );

            // Confirm this payment belongs to our saved Razorpay Order.
            if (
                (string) $payment['order_id'] !== $order->razorpay_order_id ||
                (int) $payment['amount'] !== (int) round($order->total * 100) ||
                (string) $payment['currency'] !== 'INR'
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment details do not match this order.',
                ], 422);
            }

            // Never mark an authorised but uncaptured payment as paid.
            if ((string) $payment['status'] !== 'captured') {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment is not captured yet. Please check the Razorpay payment status.',
                ], 409);
            }

        } catch (Throwable $exception) {
            Log::warning('Razorpay payment verification could not be completed', [
                'order_number' => $order->order_number,
                'exception' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to verify payment right now. Please try again.',
            ], 502);
        }

        // Update the order only after all verification checks pass.
        $order->update([
            'razorpay_payment_id' => $validated['razorpay_payment_id'],
            'razorpay_signature' => $validated['razorpay_signature'],
            'payment_status' => 'paid',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment verified successfully!',
            'order_number' => $order->order_number,
            'redirect' => route('checkout.success', $order->order_number),
        ]);
    }
    public function recordRazorpayFailure(Request $request)
    {
        $validated = $request->validate([
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
        ]);

        $order = Order::where(
            'razorpay_order_id',
            $validated['razorpay_order_id']
        )->firstOrFail();

        if ($order->payment_method !== 'online') {
            return response()->json([
                'success' => false,
                'message' => 'Invalid payment method.',
            ], 422);
        }

        // Never downgrade an already paid order.
        if ($order->payment_status === 'paid') {
            return response()->json([
                'success' => true,
                'message' => 'Order is already paid.',
            ]);
        }

        try {
            $api = new Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            $payment = $api->payment->fetch(
                $validated['razorpay_payment_id']
            );

            // Verify payment belongs to this order.
            if (
                (string) $payment['order_id'] !== $order->razorpay_order_id ||
                (int) $payment['amount'] !== (int) round($order->total * 100) ||
                (string) $payment['currency'] !== 'INR'
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment details do not match.',
                ], 422);
            }

            // Only save failure confirmed by Razorpay.
            if ((string) $payment['status'] !== 'failed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Razorpay has not confirmed payment failure.',
                ], 409);
            }

            $order->update([
                'razorpay_payment_id' => $validated['razorpay_payment_id'],
                'payment_status' => 'failed',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Failed payment recorded.',
            ]);

        } catch (Throwable $exception) {
            Log::error('Razorpay failure verification error', [
                'order_number' => $order->order_number,
                'exception' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to verify payment status.',
            ], 502);
        }
    }
    
    public function success(string $orderNumber)
    {
        $order = Order::with('items')
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        // Do not show the online-payment success page before payment is captured.
        if (
            $order->payment_method === 'online' &&
            $order->payment_status !== 'paid'
        ) {
            abort(403, 'Payment has not been verified.');
        }

        return view('checkout-success', compact('order'));
    }
}
