<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;

class PaymentController extends Controller
{
    /**
     * Show the checkout page (reads cart from session)
     */
    public function showCheckout(Request $request)
    {
        if (!auth()->check() || !auth()->user()->isBuyer()) {
            return redirect()->route('login');
        }
        $order = null;
        $items = $request->session()->get('cart.items', []);

        // If an order id is supplied (e.g. after negotiation), show checkout for that order
        if ($request->query('order')) {
            $order = \App\Models\Order::with('product')->find($request->query('order'));
            if (! $order) {
                return redirect()->route('cart.index')->with('error', 'Order not found.');
            }
            // Only the buyer may pay for this order
            if ($order->buyer_id !== auth()->id()) {
                return redirect()->route('cart.index')->with('error', 'You are not authorized to pay for this order.');
            }

            $items = [[
                'name' => $order->product->name ?? 'Product',
                'quantity' => $order->quantity,
                'price' => $order->total_amount ? round((float) $order->total_amount / max(1, $order->quantity), 2) : ($order->negotiated_price_per_unit ?? $order->original_price_per_unit),
                'image' => $order->product->image_path ? asset('storage/' . $order->product->image_path) : asset('images/placeholder.png'),
            ]];

            $total = $order->total_amount ?? (($items[0]['price'] ?? 0) * ($items[0]['quantity'] ?? 1));
        } else {
            \Log::info('Cart items in checkout:', ['items' => $items, 'user_id' => auth()->id()]);

            if (empty($items)) {
                \Log::warning('Empty cart redirect', ['user_id' => auth()->id()]);
                return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
            }

            $total = collect($items)->reduce(function ($carry, $item) {
                return $carry + (($item['price'] ?? 0) * ($item['quantity'] ?? 0));
            }, 0);
        }

        // Validate total amount
        if ($total <= 0) {
            \Log::warning('Invalid cart total', ['total' => $total, 'user_id' => auth()->id()]);
            return redirect()->route('cart.index')->with('error', 'Invalid cart total.');
        }

        \Log::info('Rendering checkout page', ['total' => $total, 'item_count' => count($items)]);

        return view('checkout.payment', [
            'items' => $items,
            'total' => $total,
            'stripeKey' => env('STRIPE_KEY', ''),
            'order' => $order,
        ]);
    }

    /**
     * Create a Stripe PaymentIntent and return client secret
     */
    public function createPaymentIntent(Request $request)
    {
        if (!auth()->check() || !auth()->user()->isBuyer()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $payload = $request->json()->all();
        $orderId = $payload['order_id'] ?? $request->input('order_id') ?? null;

        if ($orderId) {
            $order = \App\Models\Order::with('product')->find($orderId);
            if (! $order) return response()->json(['error' => 'Order not found'], 404);
            if ($order->buyer_id !== auth()->id()) return response()->json(['error' => 'Unauthorized for order'], 403);

            $total = $order->total_amount ?? (($order->negotiated_price_per_unit ?? $order->original_price_per_unit) * $order->quantity);
        } else {
            $items = $request->session()->get('cart.items', []);

            if (empty($items)) {
                return response()->json(['error' => 'Cart is empty'], 400);
            }

            $total = collect($items)->reduce(function ($carry, $item) {
                return $carry + (($item['price'] ?? 0) * ($item['quantity'] ?? 0));
            }, 0);
        }

        // Validate total amount
        if ($total <= 0) {
            return response()->json(['error' => 'Invalid cart total'], 400);
        }

        // Amount in the smallest currency unit (cents)
        $amount = (int) round($total * 100);

        // Minimum amount check for Stripe
        if ($amount < 50) { // Stripe minimum is usually 50 cents/equivalent
            return response()->json(['error' => 'Amount too small for processing'], 400);
        }

        // Check Stripe configuration
        $stripeSecret = env('STRIPE_SECRET');
        if (!$stripeSecret) {
            Log::error('STRIPE_SECRET is not configured in .env');
            return response()->json(['error' => 'Payment gateway not configured'], 500);
        }

        // Ensure Stripe library is available
        if (!class_exists(\Stripe\Stripe::class)) {
            Log::error('Stripe PHP library not found');
            return response()->json(['error' => 'Payment system error'], 500);
        }

        try {
            \Stripe\Stripe::setApiKey($stripeSecret);

            $metadata = ['user_id' => auth()->id()];
            if (!empty($orderId)) $metadata['order_id'] = $orderId;
            if (empty($orderId) && isset($items)) $metadata['cart_items'] = json_encode(array_keys($items));

            $intent = \Stripe\PaymentIntent::create([
                'amount' => $amount,
                'currency' => 'lkr', 
                'metadata' => $metadata,
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
            ]);

            Log::info('PaymentIntent created', ['intent_id' => $intent->id, 'user_id' => auth()->id()]);

            return response()->json([
                'clientSecret' => $intent->client_secret,
                'intent_id' => $intent->id
            ]);
        } catch (\Stripe\Exception\ApiErrorException $e) {
            Log::error('Stripe API Error: ' . $e->getMessage());
            return response()->json(['error' => 'Payment processing error: ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            Log::error('Create PaymentIntent error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to create payment intent'], 500);
        }
    }

    /**
     * Complete the checkout after Stripe confirms payment
     */
    public function complete(Request $request)
    {
        if (!auth()->check() || !auth()->user()->isBuyer()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'payment_intent' => 'required|string',
        ]);

        $paymentIntentId = $validated['payment_intent'];

        // Allow completing checkout for a specific order_id (sent from client) or for the session cart
        $orderId = $request->input('order_id') ?? $request->json('order_id') ?? null;

        if (! $orderId) {
            $items = $request->session()->get('cart.items', []);

            if (empty($items)) {
                return response()->json(['error' => 'Cart is empty'], 400);
            }
        }

        // Verify payment with Stripe
        $stripeSecret = env('STRIPE_SECRET');
        if (!$stripeSecret) {
            return response()->json(['error' => 'Payment verification failed'], 500);
        }

        try {
            \Stripe\Stripe::setApiKey($stripeSecret);
            $paymentIntent = \Stripe\PaymentIntent::retrieve($paymentIntentId);

            if ($paymentIntent->status !== 'succeeded') {
                return response()->json(['error' => 'Payment not confirmed: ' . $paymentIntent->status], 400);
            }

            // Start database transaction for data consistency
            \DB::beginTransaction();

            $orderIds = [];

            if ($orderId) {
                // Completing an existing order 
                $order = Order::with('product')->lockForUpdate()->find($orderId);
                if (! $order) throw new \Exception('Order not found');
                if ($order->buyer_id !== auth()->id()) throw new \Exception('Unauthorized for order');

                // Determine total from order 
                $totalAmount = $order->total_amount ?? (($order->negotiated_price_per_unit ?? $order->original_price_per_unit) * $order->quantity);

                // Ensure stock is available and reduce it
                $product = $order->product;
                if (! $product) throw new \Exception('Product not found for order');
                $available = $product->stock_quantity ?? 0;
                if ($available < $order->quantity) {
                    throw new \Exception("Insufficient stock for product {$product->id}. Requested: {$order->quantity}, available: {$available}");
                }

                // Update order status to confirmed (if not already)
                if (($order->status ?? null) !== 'confirmed') {
                    $order->status = 'confirmed';
                    $order->save();
                }

                // Create payment record linked to this order
                Payment::create([
                    'order_id' => $order->id,
                    'amount' => $totalAmount,
                    'stripe_payment_intent_id' => $paymentIntentId,
                    'status' => 'succeeded',
                    'currency' => 'lkr',
                ]);

                // Reduce stock
                $product->reduceStock($order->quantity);

                $orderIds[] = $order->id;

                // Clear cart if it exists
                $request->session()->forget('cart.items');
            } else {
                // Session cart checkout path (existing behavior)
                $items = $request->session()->get('cart.items', []);
                $totalAmount = collect($items)->reduce(function ($carry, $item) {
                    return $carry + (($item['price'] ?? 0) * ($item['quantity'] ?? 1));
                }, 0);

                // Create orders for each item and reduce stock
                foreach ($items as $prodId => $item) {
                    $quantity = $item['quantity'] ?? 1;

                    // Lock the product row to avoid race conditions
                    $product = Product::where('id', $prodId)->lockForUpdate()->first();
                    if (! $product) {
                        throw new \Exception("Product {$prodId} not found");
                    }

                    // Check stock availability
                    $available = $product->stock_quantity ?? 0;
                    if ($available < $quantity) {
                        throw new \Exception("Insufficient stock for product {$product->id}. Requested: {$quantity}, available: {$available}");
                    }

                    // Create order
                    $order = Order::create([
                        'buyer_id' => auth()->id(),
                        'product_id' => $prodId,
                        'quantity' => $quantity,
                        'original_price_per_unit' => $item['price'] ?? 0,
                        'total_amount' => ($item['price'] ?? 0) * ($quantity),
                        'status' => 'confirmed',
                    ]);

                    $orderIds[] = $order->id;

                    // Reduce product stock
                    $product->reduceStock($quantity);
                }

                // Create payment record for the first order 
                if (!empty($orderIds)) {
                    Payment::create([
                        'order_id' => $orderIds[0], 
                        'amount' => $totalAmount,
                        'stripe_payment_intent_id' => $paymentIntentId,
                        'status' => 'succeeded',
                        'currency' => 'lkr',
                    ]);
                }

                // Clear cart
                $request->session()->forget('cart.items');
            }

            \DB::commit();

            Log::info('Checkout completed successfully', [
                'user_id' => auth()->id(),
                'payment_intent' => $paymentIntentId,
                'orders_created' => count($orderIds)
            ]);

            return response()->json(['success' => true, 'orders' => $orderIds]);

        } catch (\Stripe\Exception\ApiErrorException $e) {
            \DB::rollBack();
            Log::error('Stripe verification error: ' . $e->getMessage());
            return response()->json(['error' => 'Payment verification failed'], 500);
        } catch (\Exception $e) {
            \DB::rollBack();
            Log::error('Checkout completion error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to complete checkout: ' . $e->getMessage()], 500);
        }
    }
}