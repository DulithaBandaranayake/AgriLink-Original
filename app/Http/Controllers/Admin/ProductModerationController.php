<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;

class ProductModerationController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user() || !auth()->user()->isAdmin()) {
            abort(403);
        }

        $users = User::orderBy('name')->get(['id', 'name']);

        $query = Product::with('user');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        if ($request->filled('search')) {
            $query->search($request->input('search'));
        }

        if ($request->filled('status')) {
            if ($request->input('status') === 'available') {
                $query->where('is_available', true);
            } elseif ($request->input('status') === 'unavailable') {
                $query->where('is_available', false);
            }
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.products.index', compact('products', 'users'));
    }

    public function show(Product $product)
    {
        if (!auth()->user() || !auth()->user()->isAdmin()) {
            abort(403);
        }

        $product->load('user', 'categoryInfo');
        return view('admin.products.show', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        if (!auth()->user() || !auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'action' => 'required|string',
        ]);

        $action = $request->input('action');

        if ($action === 'toggle_availability') {
            $product->is_available = !$product->is_available;
            $product->save();
            return back()->with('status', 'Product availability updated.');
        }

        if ($action === 'delete') {
            $product->delete();
            return redirect()->route('admin.moderation.index')->with('status', 'Product deleted.');
        }

        if ($action === 'block_seller') {
            $seller = $product->user;
            if ($seller) {
                $seller->role = 'blocked';
                $seller->save();
            }
            return back()->with('status', 'Seller has been blocked.');
        }

        return back()->with('error', 'Unknown action');
    }
}
