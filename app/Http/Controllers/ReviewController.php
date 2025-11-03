<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Order;
use App\Models\Product;

class ReviewController extends Controller
{
    public function create(\Illuminate\Http\Request $request)
    {
        // Allow order to be passed as a query parameter or route-model if available
        $order = null;
        if ($request->route('order')) {
            $order = $request->route('order');
        } elseif ($request->query('order')) {
            $order = Order::find($request->query('order'));
        }

        if (!$order) {
            abort(404, 'Order not found');
        }

        $this->authorize('create', [Review::class, $order]);

        return view('reviews.create', compact('order'));
    }

    /**
     * List reviews for the authenticated seller (farmer).
     */
    public function index()
    {
        $sellerId = auth()->id();

        $reviews = Review::whereHas('order.product', function ($q) use ($sellerId) {
            $q->where('user_id', $sellerId);
        })->with(['order.product', 'order.buyer'])->latest()->paginate(12);

        return view('farmer.reviews.index', compact('reviews'));
    }

    /**
     * Allow seller to post a response to a review.
     */
    public function respond(Request $request, Review $review)
    {
        // Verify current user owns the product for this review
        if (auth()->id() !== $review->order->product->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'seller_response' => 'required|string|max:1000',
        ]);

        $review->seller_response = $validated['seller_response'];
        $review->seller_responded_at = now();
        $review->save();

        // If this is an AJAX request, return JSON for immediate UI update
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'seller_response' => $review->seller_response,
                'seller_responded_at' => $review->seller_responded_at->toDateTimeString(),
                'review_id' => $review->id,
            ]);
        }

        return back()->with('success', 'Response posted.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        $this->authorize('create', [Review::class, $order]);

        $review = Review::create([
            'order_id' => $order->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        // Return JSON response for AJAX requests
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Review submitted successfully!',
                'review' => [
                    'id' => $review->id,
                    'rating' => $review->rating,
                    'comment' => $review->comment,
                    'created_at' => $review->created_at->diffForHumans(),
                ]
            ]);
        }

        return redirect()->route('orders.show', $order)->with('success', 'Review submitted successfully!');
    }

    public function show(Product $product)
    {
        $reviewOrderForUser = null;
        $candidateOrders = collect();

        if (auth()->check()) {
            // Find an order that qualifies for review
            $candidateOrders = Order::where('buyer_id', auth()->id())
                ->whereHas('items', function ($query) use ($product) {
                    $query->where('product_id', $product->id);
                })
                ->with('review')
                ->get();

            // Find the first order that can be reviewed (delivered and no review yet)
            $reviewOrderForUser = $candidateOrders->first(function ($order) {
                return (($order->status === 'delivered') || $order->delivered_at) && !$order->review;
            });
        }

        $reviews = Review::whereHas('order.items', function ($query) use ($product) {
            $query->where('product_id', $product->id);
        })->with(['order.buyer'])->latest()->paginate(10);

        $averageRating = $reviews->avg('rating') ?? 0;

        return view('products.show', compact(
            'product',
            'reviews',
            'averageRating',
            'reviewOrderForUser',
            'candidateOrders'
        ));
    }
}