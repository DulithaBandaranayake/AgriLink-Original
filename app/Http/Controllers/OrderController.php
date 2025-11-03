<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\Message;
use App\Models\Notification;

class OrderController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|numeric|min:0.01|max:' . $product->stock_quantity,
        ]);

        // Calculate total amount
        $totalAmount = $validated['quantity'] * $product->price_per_unit;

        $order = Order::create([
            'buyer_id' => auth()->id(),
            'product_id' => $product->id,
            'quantity' => $validated['quantity'],
            'original_price_per_unit' => $product->price_per_unit,
            'total_amount' => $totalAmount,
            'status' => 'pending',
        ]);

        // Create notification for seller
        Notification::create([
            'user_id' => $product->user_id,
            'title' => 'New Order',
            'message' => "You have a new order for {$validated['quantity']} {$product->unit} of {$product->name}",
            'type' => 'info',
        ]);

        return redirect()->route('orders.show', $order)->with('success', 'Order placed successfully!');
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);

        // Load relations we'll need in the view
        $order->load('product.user', 'buyer', 'messages.sender', 'payment', 'review');

        // Messages for the negotiation/chat panel (latest first)
        $messages = $order->messages()->with('sender')->latest()->get();

        // Build a simple items array for the order summary (many systems have one product per order here)
        $items = collect([[
            'name' => $order->product->name ?? null,
            'quantity' => $order->quantity,
            'price' => $order->negotiated_price_per_unit ?? $order->original_price_per_unit,
        ]]);

        // Other recent orders for this buyer (to show in the sidebar/history)
        $otherOrders = collect();
        if (auth()->check()) {
            $otherOrders = Order::where('buyer_id', auth()->id())
                ->where('id', '<>', $order->id)
                ->with('product.user')
                ->latest()
                ->limit(3)
                ->get();
        }

        // Create a timeline array from order timestamps for the tracking UI
        $timeline = [
            ['title' => 'Order Placed', 'date' => $order->created_at ? $order->created_at->toDayDateTimeString() : null],
            ['title' => 'Confirmed', 'date' => $order->confirmed_at ? $order->confirmed_at->toDayDateTimeString() : null],
            ['title' => 'Shipped', 'date' => $order->shipped_at ? $order->shipped_at->toDayDateTimeString() : null, 'note' => $order->tracking_number ?? null],
            ['title' => 'Delivered', 'date' => $order->delivered_at ? $order->delivered_at->toDayDateTimeString() : null],
        ];

        // Build summary amounts so the view doesn't show zeros when fields are missing.
        // Subtotal: prefer stored subtotal if present, otherwise compute from items.
        $computedSubtotal = null;
        if (isset($order->subtotal) && $order->subtotal !== null) {
            $computedSubtotal = (float) $order->subtotal;
        } else {
            $computedSubtotal = $items->sum(function ($it) {
                return ($it['price'] ?? 0) * ($it['quantity'] ?? 0);
            });
        }

        // Shipping and taxes: if stored on order use those, otherwise default to 0.
        $computedShipping = isset($order->shipping) ? (float) $order->shipping : 0.0;
        $computedTaxes = isset($order->taxes) ? (float) $order->taxes : 0.0;

        // Total: prefer stored total_amount/total if present, otherwise sum computed values.
        if (isset($order->total_amount) && $order->total_amount !== null) {
            $computedTotal = (float) $order->total_amount;
        } elseif (isset($order->total) && $order->total !== null) {
            $computedTotal = (float) $order->total;
        } else {
            $computedTotal = $computedSubtotal + $computedShipping + $computedTaxes;
        }

        // Currency fallback
        $currency = $order->currency ?? config('app.currency') ?? 'LKR';

        $summary = [
            'subtotal' => $computedSubtotal,
            'shipping' => $computedShipping,
            'taxes' => $computedTaxes,
            'total' => $computedTotal,
            'currency' => $currency,
        ];

        // Try to determine shipping address and payment method label from related models or Stripe
        $shippingAddress = null;
        $paymentMethodLabel = null;

        // Prefer explicit order shipping_address if present
        if (!empty($order->shipping_address)) {
            $shippingAddress = $order->shipping_address;
        }

        // If no shipping on order, fallback to buyer's address
        if (empty($shippingAddress) && $order->buyer) {
            $shippingAddress = $order->buyer->address ?? null;
        }

        // Payment method: prefer stored label on order/payment, otherwise try to fetch from Stripe
        if (!empty($order->payment_method_label)) {
            $paymentMethodLabel = $order->payment_method_label;
        } elseif ($order->payment && !empty($order->payment->stripe_payment_intent_id)) {
            // Try to fetch payment method details from Stripe (best-effort, non-blocking)
            try {
                $stripeSecret = env('STRIPE_SECRET');
                if ($stripeSecret && class_exists(\Stripe\Stripe::class)) {
                    \Stripe\Stripe::setApiKey($stripeSecret);
                    $pi = \Stripe\PaymentIntent::retrieve($order->payment->stripe_payment_intent_id);
                    // Look for card details
                    $card = null;
                    if (!empty($pi->charges->data) && is_array($pi->charges->data) && !empty($pi->charges->data[0])) {
                        $charge = $pi->charges->data[0];
                        $details = $charge->payment_method_details ?? ($pi->payment_method_details ?? null);
                        if (!empty($details->card)) {
                            $card = $details->card;
                        }
                    } elseif (!empty($pi->payment_method_details->card)) {
                        $card = $pi->payment_method_details->card;
                    }

                    if ($card) {
                        $brand = ucfirst($card->brand ?? 'Card');
                        $last4 = $card->last4 ?? null;
                        $paymentMethodLabel = $last4 ? "{$brand} ending in {$last4}" : $brand;
                    }
                }
            } catch (\Exception $e) {
                // Non-fatal: just log and continue with fallback
                \Log::info('Could not fetch Stripe payment method for order view: ' . $e->getMessage());
            }
        }

        // Final fallbacks
        $shippingAddress = $shippingAddress ?? null;
        $paymentMethodLabel = $paymentMethodLabel ?? ($order->payment_method_label ?? ($order->payment->id ?? null ? 'Paid' : null));

        $summary['shipping_address'] = $shippingAddress;
        $summary['payment_method_label'] = $paymentMethodLabel;

        // Provide a display-friendly order number: prefer explicit `number` column, otherwise construct one from id.
        $displayOrderNumber = null;
        if (!empty($order->number)) {
            $displayOrderNumber = (string) $order->number;
        } else {
            // e.g. AG-000123
            $displayOrderNumber = 'AG-' . str_pad((string) $order->id, 6, '0', STR_PAD_LEFT);
        }
        $summary['display_order_number'] = $displayOrderNumber;

        // If the current user is the product owner (seller), render the farmer-specific order page.
        if (auth()->check() && auth()->id() === $order->product->user_id) {
            return view('farmer.orders.show', compact('order', 'messages', 'items', 'otherOrders', 'timeline', 'summary'));
        }

        return view('orders.show', compact('order', 'messages', 'items', 'otherOrders', 'timeline', 'summary'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorize('updateStatus', $order);

        $validated = $request->validate([
            'status' => 'required|in:confirmed,shipped,delivered,cancelled',
            'tracking_number' => 'nullable|string|max:255',
            'shipping_label' => 'nullable|file|mimes:pdf,png,jpg,jpeg|max:5120',
        ]);

        // Update timestamps and optional tracking fields depending on status
        $newStatus = $validated['status'];

        if ($newStatus === 'confirmed') {
            $order->confirmed_at = now();
        }

        if ($newStatus === 'shipped') {
            $order->shipped_at = now();
            if (!empty($validated['tracking_number'])) {
                $order->tracking_number = $validated['tracking_number'];
            }

            // Handle shipping label upload
            if ($request->hasFile('shipping_label')) {
                $path = $request->file('shipping_label')->store('shipping_labels', 'public');
                $order->shipping_label_path = $path;
            }
        }

        if ($newStatus === 'delivered') {
            $order->delivered_at = now();
        }

        $order->status = $newStatus;
        $order->save();

        // If order is delivered, reduce product stock
        if ($newStatus === 'delivered') {
            $order->product->reduceStock($order->quantity);
        }

        return back()->with('success', 'Order status updated successfully!');
    }

    public function sendMessage(Request $request, Order $order)
    {
        $this->authorize('sendMessage', $order);

        $validated = $request->validate([
            // Allow sending a price proposal without an accompanying text message
            'message_text' => 'nullable|string|max:1000',
            'proposed_price' => 'nullable|numeric|min:0',
        ]);

        Message::create([
            'order_id' => $order->id,
            'sender_id' => auth()->id(),
            'message_text' => $validated['message_text'] ?? '',
               // proposed_price is interpreted as per-unit price (e.g. Rs. 200 per kg)
               'proposed_price' => isset($validated['proposed_price']) ? round((float) $validated['proposed_price'], 2) : null,
        ]);

        // Create notification for the other party
        $recipientId = auth()->id() === $order->buyer_id ? $order->product->user_id : $order->buyer_id;
        
        Notification::create([
            'user_id' => $recipientId,
            'title' => 'New Message',
            'message' => 'You have a new message regarding your order',
            'type' => 'info',
        ]);

        // If AJAX request, return JSON payload for immediate UI update
        if ($request->wantsJson() || $request->ajax()) {
            $latest = $order->messages()->with('sender')->latest()->first();
            return response()->json([
                'success' => true,
                'message' => $latest,
            ]);
        }

        return back()->with('success', 'Message sent successfully!');
    }

    /**
     * Return messages for an order as JSON (used by AJAX polling).
     */
    public function messages(Request $request, Order $order)
    {
        $this->authorize('view', $order);

        $messages = $order->messages()->with('sender')->latest()->get()->reverse()->values();

        // Return a lightweight array
        $data = $messages->map(function ($m) {
            return [
                'id' => $m->id,
                'order_id' => $m->order_id,
                'sender_id' => $m->sender_id,
                'sender_name' => $m->sender->name ?? 'User',
                'sender_avatar' => $m->sender->profile_photo_url ?? null,
                'message_text' => $m->message_text,
                // proposed_price is a per-unit value (if present). Provide both per-unit and total for convenience.
                'proposed_price_per_unit' => $m->proposed_price_per_unit ?? $m->proposed_price,
                'proposed_price_total' => $m->proposed_total ?? null,
                'created_at' => $m->created_at ? $m->created_at->toDateTimeString() : null,
            ];
        });

            return response()->json(['messages' => $data]);
    }

    public function acceptPrice(Request $request, Order $order)
    {
        $this->authorize('update', $order);

        $validated = $request->validate([
            'message_id' => 'required|exists:messages,id',
        ]);

        $message = Message::find($validated['message_id']);
        
        if ($message->proposed_price && $message->order_id === $order->id) {
            $perUnit = round((float) $message->proposed_price, 2);
            $total = round($perUnit * (float) $order->quantity, 2);

            $order->update([
                'negotiated_price_per_unit' => $perUnit,
                'total_amount' => $total,
                'status' => 'confirmed',
            ]);

            // Create notifications
            Notification::create([
                'user_id' => $order->buyer_id,
                'title' => 'Price Accepted',
                'message' => 'The seller has accepted your proposed price!',
                'type' => 'success',
            ]);

            return back()->with('success', 'Price accepted and order confirmed!');
        }

        return back()->with('error', 'Invalid price proposal.');
    }

    public function myOrders()
    {
        $orders = Order::where('buyer_id', auth()->id())
            ->with('product.user')
            ->latest()
            ->paginate(10);
            
        return view('orders.my-orders', compact('orders'));
    }

    /**
     * Initiate price negotiation for a product by creating a negotiating order and initial message.
     */
    public function initiateNegotiation(Request $request, Product $product)
    {
        if (! auth()->check() || ! auth()->user()->isBuyer()) {
            return redirect()->back()->with('error', 'Only buyers may initiate negotiations.');
        }

        $validated = $request->validate([
            'quantity' => 'required|numeric|min:1|max:' . ($product->stock_quantity ?? 999999),
            'proposed_price' => 'required|numeric|min:0',
            'message_text' => 'nullable|string|max:1000'
        ]);

        // Ensure requested quantity does not exceed available stock
        $available = (int) ($product->stock_quantity ?? 0);
        if ($available > 0 && $validated['quantity'] > $available) {
            return redirect()->back()->withInput()->with('error', "Cannot start negotiation for {$validated['quantity']} units. Only {$available} unit(s) available.");
        }

        // Create a negotiating order
        $order = Order::create([
            'buyer_id' => auth()->id(),
            'product_id' => $product->id,
            'quantity' => $validated['quantity'],
            'original_price_per_unit' => $product->price_per_unit,
            'total_amount' => $product->price_per_unit * $validated['quantity'],
            'status' => 'negotiating',
        ]);

        // Create an initial message with proposed price
        Message::create([
            'order_id' => $order->id,
            'sender_id' => auth()->id(),
            'message_text' => $validated['message_text'] ?? 'Proposing a price',
               // proposed_price is per-unit price
               'proposed_price' => isset($validated['proposed_price']) ? round((float) $validated['proposed_price'], 2) : null,
        ]);

        // Notify seller
        Notification::create([
            'user_id' => $product->user_id,
            'title' => 'Negotiation started',
            'message' => "A buyer started negotiation for {$product->name}.",
            'type' => 'info',
        ]);

        return redirect()->route('orders.show', $order)->with('success', 'Negotiation started.');
    }

    public function sellerOrders()
    {
        $tab = request()->query('tab', 'all');

        $query = Order::whereHas('product', function($query) {
            $query->where('user_id', auth()->id());
        })->with('product', 'buyer');

        if ($tab === 'incoming') {
            // Incoming -> show negotiation orders
            $query->where('status', 'negotiating');
        } elseif ($tab === 'outgoing') {
            // Outgoing -> shipped or delivered
            $query->whereIn('status', ['shipped', 'delivered']);
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('orders.seller-orders', compact('orders', 'tab'));
    }

    /**
     * Show a standalone negotiation page for the seller (farmer) to manage messages and accept offers.
     */
    public function negotiationPage(Order $order)
    {
        // Only the product owner (seller) may view this page
        if (! auth()->check() || auth()->id() !== $order->product->user_id) {
            abort(403);
        }

        // Load relations
        $order->load('product', 'buyer');

        // Initial messages to render server-side (latest last)
        $messages = $order->messages()->with('sender')->latest()->get()->reverse()->values();

        return view('farmer.orders.negotiation', compact('order', 'messages'));
    }

    /**
     * Show a negotiation page for the buyer (participate in messages, propose prices).
     */
    public function buyerNegotiationPage(Order $order)
    {
        // Only the buyer who owns the order may view this page
        if (! auth()->check() || auth()->id() !== $order->buyer_id) {
            abort(403);
        }

        $order->load('product', 'product.user', 'buyer');

        // Initial messages to render server-side (latest last)
        $messages = $order->messages()->with('sender')->latest()->get()->reverse()->values();

        return view('buyer.orders.negotiation', compact('order', 'messages'));
    }
}