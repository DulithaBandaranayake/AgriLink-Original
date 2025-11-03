<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Review;
use App\Models\Order;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('user')->available();
        
        // Search filter (only apply when non-empty)
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Category filter (only apply when non-empty)
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Location filter (only apply when non-empty)
        if ($request->filled('location')) {
            $query->where('location', 'like', "%{$request->location}%");
        }

        // Sorting
        $sort = $request->get('sort');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price_per_unit', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price_per_unit', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'popularity':
                if (Schema::hasColumn('products', 'sales_count')) {
                    $query->orderBy('sales_count', 'desc');
                } else {
                    $query->orderBy('created_at', 'desc');
                }
                break;
            default:
                $query->latest();
        }

        $products = $query->paginate(12);
        $categories = ProductCategory::all();
        
        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = ProductCategory::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            'price_per_unit' => 'required|numeric|min:0',
            'stock_quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:20',
            'location' => 'required|string|max:255',
            // Allow up to 10MB images; ensure PHP ini settings (upload_max_filesize/post_max_size) permit this
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            try {
                $imagePath = $request->file('image')->store('products', 'public');
                // sanity check: ensure file exists on disk
                if (! \Illuminate\Support\Facades\Storage::disk('public')->exists($imagePath)) {
                    \Log::warning('Product image file not found after store()', ['path' => $imagePath]);
                    $imagePath = null;
                }
            } catch (\Exception $e) {
                \Log::error('Failed to store product image', ['error' => $e->getMessage()]);
                $imagePath = null;
            }
        } else {
            // helpful debug log when no file is present on request
            if ($request->has('image')) {
                \Log::info('Request contains image field but no uploaded file instance', ['has' => $request->has('image')]);
            }
        }

        Product::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'price_per_unit' => $validated['price_per_unit'],
            'stock_quantity' => $validated['stock_quantity'],
            'unit' => $validated['unit'],
            'location' => $validated['location'],
            'image_path' => $imagePath,
        ]);

        return redirect()->route('products.my')->with('success', 'Product listed successfully!');
    }

    public function show(Product $product)
    {
        $product->load('user', 'forecasts');
        $relatedProducts = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->available()
            ->limit(4)
            ->get();
            
        // Load reviews for this product (through order relationship)
        $reviews = Review::whereHas('order.product', function($q) use ($product) {
            $q->where('id', $product->id);
        })->with('order.buyer')->latest()->paginate(8);

        // Compute average rating for product
        $averageRating = (float) (Review::forProduct($product->id)->avg('rating') ?? 0);

        // If the authenticated buyer has a delivered/completed order for this product without a review, offer a CTA to leave a review
        $reviewOrderForUser = null;
        if (auth()->check()) {
            $reviewOrderForUser = Order::where('buyer_id', auth()->id())
                ->where('product_id', $product->id)
                ->where(function($q) {
                    $q->where('status', 'delivered')
                      ->orWhereNotNull('delivered_at');
                })
                ->whereDoesntHave('review')
                ->latest()
                ->first();
        }
            
        // Also pass candidate orders for debugging why CTA may be hidden
        $candidateOrders = collect();
        if (auth()->check()) {
            $candidateOrders = Order::where('buyer_id', auth()->id())
                ->where('product_id', $product->id)
                ->with('review')
                ->latest()
                ->get();
        }

        return view('products.show', compact('product', 'relatedProducts', 'reviews', 'averageRating', 'reviewOrderForUser', 'candidateOrders'));
    }

    public function edit(Product $product)
    {
        $this->authorize('update', $product);
        $categories = ProductCategory::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            'price_per_unit' => 'required|numeric|min:0',
            'stock_quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:20',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            try {
                $imagePath = $request->file('image')->store('products', 'public');
                if (! Storage::disk('public')->exists($imagePath)) {
                    \Log::warning('Product image not found after update store()', ['path' => $imagePath]);
                } else {
                    $validated['image_path'] = $imagePath;
                }
            } catch (\Exception $e) {
                \Log::error('Failed to store updated product image', ['error' => $e->getMessage()]);
            }
        }

        // Handle image removal
        if ($request->boolean('remove_image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $validated['image_path'] = null;
        }

        $product->update($validated);

        return redirect()->route('products.show', $product)->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);
        
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        
        $product->delete();
        
        return redirect()->route('products.my')->with('success', 'Product deleted successfully!');
    }

    public function myProducts(Request $request)
    {
        // Fetch products belonging to the authenticated user 
        $query = Product::with(['user', 'forecasts'])
            ->where('user_id', auth()->id());

        // Category filter for my-products 
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Sorting
        $sort = $request->get('sort');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price_per_unit', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price_per_unit', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'popularity':
                if (Schema::hasColumn('products', 'sales_count')) {
                    $query->orderBy('sales_count', 'desc');
                } else {
                    $query->orderBy('created_at', 'desc');
                }
                break;
            default:
                $query->latest();
        }

        $products = $query->paginate(10);

        $categories = ProductCategory::all();
        return view('products.my-products', compact('products', 'categories'));
    }
}