<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function add(Request $request, Product $product)
    {
        // Only buyers may add to cart
        if (! auth()->check() || ! auth()->user()->isBuyer()) {
            return redirect()->back()->with('error', 'Only buyers can add items to the cart.');
        }

        $validated = $request->validate([
            'quantity' => 'required|numeric|min:1',
        ]);

        $quantity = (int) $validated['quantity'];

        // Check existing quantity in session cart for this product
        $cart = $request->session()->get('cart.items', []);
        $existingQty = isset($cart[$product->id]) ? (int) $cart[$product->id]['quantity'] : 0;

        $available = (int) ($product->stock_quantity ?? 0);

        if ($available > 0 && ($existingQty + $quantity) > $available) {
            $remaining = max(0, $available - $existingQty);
            $msg = $remaining > 0
                ? "Cannot add {$quantity} items. Only {$remaining} unit(s) left in stock for this product."
                : 'This product is out of stock or you already have the maximum allowed in your cart.';

            return redirect()->back()->withInput()->with('error', $msg);
        }


        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price_per_unit,
                // Store a ready-to-use image URL for the cart (fallback to placeholder)
                'image' => $product->image_path ? asset('storage/' . $product->image_path) : asset('images/placeholder.png'),
                'quantity' => $quantity,
            ];
        }

        $request->session()->put('cart.items', $cart);

        return redirect()->back()->with('success', "Added {$product->name} (x{$quantity}) to cart.");
    }

    /**
     * Simple cart view that reads items from session and displays them to buyers.
     */
    public function index(Request $request)
    {
        if (! auth()->check() || ! auth()->user()->isBuyer()) {
            return redirect()->route('login');
        }

        $items = $request->session()->get('cart.items', []);

        // Calculate totals
        $total = collect($items)->reduce(function ($carry, $item) {
            return $carry + (($item['price'] ?? 0) * ($item['quantity'] ?? 0));
        }, 0);

        return view('cart.index', [
            'items' => $items,
            'total' => $total,
        ]);
    }

    /**
     * Update quantity for a cart item.
     * Accepts POST /cart/update/{product} with 'quantity'.
     */
    public function update(Request $request, Product $product)
    {
        if (! auth()->check() || ! auth()->user()->isBuyer()) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'quantity' => 'required|numeric|min:1',
        ]);

        $newQty = (int) $validated['quantity'];

        $cart = $request->session()->get('cart.items', []);

        if (! isset($cart[$product->id])) {
            $msg = 'Product not found in cart.';
            if ($request->wantsJson()) {
                return response()->json(['error' => $msg], 404);
            }
            return redirect()->back()->with('error', $msg);
        }

        $available = (int) ($product->stock_quantity ?? 0);

        if ($newQty > $available) {
            $msg = "Cannot set quantity to {$newQty}. Only {$available} unit(s) available in stock.";
            if ($request->wantsJson()) {
                return response()->json(['error' => $msg], 422);
            }
            return redirect()->back()->withInput()->with('error', $msg);
        }

        // Update session
        $cart[$product->id]['quantity'] = $newQty;
        $request->session()->put('cart.items', $cart);

        // Recalculate totals for response
        $itemTotal = ($cart[$product->id]['price'] ?? 0) * $newQty;
        $cartTotal = collect($cart)->reduce(function ($carry, $item) {
            return $carry + (($item['price'] ?? 0) * ($item['quantity'] ?? 0));
        }, 0);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'product_id' => $product->id,
                'quantity' => $newQty,
                'item_total' => $itemTotal,
                'cart_total' => $cartTotal,
            ]);
        }

        return redirect()->back()->with('success', "Updated {$product->name} quantity to {$newQty}.");
    }

    /**
     * Remove an item from the cart (POST /cart/remove/{product}).
     */
    public function remove(Request $request, Product $product)
    {
        if (! auth()->check() || ! auth()->user()->isBuyer()) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            return redirect()->route('login');
        }

        $cart = $request->session()->get('cart.items', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            $request->session()->put('cart.items', $cart);
        }

        if ($request->wantsJson()) {
            $cartTotal = collect($cart)->reduce(function ($carry, $item) {
                return $carry + (($item['price'] ?? 0) * ($item['quantity'] ?? 0));
            }, 0);
            return response()->json(['success' => true, 'cart_total' => $cartTotal]);
        }

        return redirect()->back()->with('success', "Removed {$product->name} from cart.");
    }
}
