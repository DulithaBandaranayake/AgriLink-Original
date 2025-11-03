<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Payment;
use App\Models\Order;
use App\Models\Product;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user() || !auth()->user()->isAdmin()) {
            abort(403);
        }

        // Filters: seller (farmer), buyer, date range
        $sellerId = $request->input('seller_id');
        $buyerId = $request->input('buyer_id');
        $from = $request->input('from');
        $to = $request->input('to');

        $totalUsers = User::count();
        $activeFarmers = User::farmers()->count();

        // Payments filtered by buyer/seller/date
        $paymentsQuery = Payment::successful();
        if ($buyerId) {
            $paymentsQuery->whereHas('order', function($q) use ($buyerId) {
                $q->where('buyer_id', $buyerId);
            });
        }
        if ($sellerId) {
            $paymentsQuery->whereHas('order.product', function($q) use ($sellerId) {
                $q->where('user_id', $sellerId);
            });
        }
        if ($from) {
            $paymentsQuery->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $paymentsQuery->whereDate('created_at', '<=', $to);
        }

        $totalTransactions = $paymentsQuery->count();
        $totalRevenue = $paymentsQuery->sum('amount');

        $recentUsers = User::orderBy('created_at', 'desc')->take(6)->get();

        $ordersQuery = Order::with('buyer', 'product');
        if ($buyerId) {
            $ordersQuery->where('buyer_id', $buyerId);
        }
        if ($sellerId) {
            $ordersQuery->whereHas('product', function($q) use ($sellerId) {
                $q->where('user_id', $sellerId);
            });
        }
        if ($from) {
            $ordersQuery->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $ordersQuery->whereDate('created_at', '<=', $to);
        }

        $recentOrders = $ordersQuery->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        $topProductsQuery = Product::withCount('orders');
        if ($from || $to) {
            // narrow top products by orders in date range
            $topProductsQuery->whereHas('orders', function($q) use ($from, $to) {
                if ($from) $q->whereDate('created_at', '>=', $from);
                if ($to) $q->whereDate('created_at', '<=', $to);
            });
        }
        if ($sellerId) {
            $topProductsQuery->where('user_id', $sellerId);
        }

        $topProducts = $topProductsQuery->orderByDesc('orders_count')->take(6)->get();

        // Lists for filter dropdowns
        $farmers = User::farmers()->orderBy('name')->get(['id','name']);
        $buyers = User::buyers()->orderBy('name')->get(['id','name']);

        return view('admin.analytics.index', compact(
            'totalUsers', 'activeFarmers', 'totalTransactions', 'totalRevenue', 'recentUsers', 'recentOrders', 'topProducts', 'farmers', 'buyers', 'sellerId', 'buyerId', 'from', 'to'
        ));
    }

    /**
     * Farmer-focused analytics page. Supports optional seller_id and date range.
     */
    public function farmers(Request $request)
    {
        if (!auth()->user() || !auth()->user()->isAdmin()) {
            abort(403);
        }

        $sellerId = $request->input('seller_id');
        $from = $request->input('from');
        $to = $request->input('to');

        $farmers = User::farmers()->orderBy('name')->get(['id','name']);

        $ordersQuery = Order::with('buyer', 'product')->whereHas('product', function($q) {
            $q->whereHas('user', function($q2) { $q2->where('role', 'farmer'); });
        });

        if ($sellerId) {
            $ordersQuery->whereHas('product', function($q) use ($sellerId) {
                $q->where('user_id', $sellerId);
            });
        }
        if ($from) $ordersQuery->whereDate('created_at', '>=', $from);
        if ($to) $ordersQuery->whereDate('created_at', '<=', $to);

        $orders = $ordersQuery->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        $paymentsQuery = Payment::successful()->whereHas('order.product', function($q) {
            $q->whereHas('user', function($q2) { $q2->where('role','farmer'); });
        });
        if ($sellerId) {
            $paymentsQuery->whereHas('order.product', function($q) use ($sellerId) {
                $q->where('user_id', $sellerId);
            });
        }
        if ($from) $paymentsQuery->whereDate('created_at','>=',$from);
        if ($to) $paymentsQuery->whereDate('created_at','<=',$to);

        $totalTransactions = $paymentsQuery->count();
        $totalRevenue = $paymentsQuery->sum('amount');

        return view('admin.analytics.farmers', compact('farmers','orders','sellerId','from','to','totalTransactions','totalRevenue'));
    }

    /**
     * Buyer-focused analytics page. Supports optional buyer_id and date range.
     */
    public function buyers(Request $request)
    {
        if (!auth()->user() || !auth()->user()->isAdmin()) {
            abort(403);
        }

        $buyerId = $request->input('buyer_id');
        $from = $request->input('from');
        $to = $request->input('to');

        $buyers = User::buyers()->orderBy('name')->get(['id','name']);

        $ordersQuery = Order::with('buyer', 'product');
        if ($buyerId) $ordersQuery->where('buyer_id', $buyerId);
        if ($from) $ordersQuery->whereDate('created_at','>=',$from);
        if ($to) $ordersQuery->whereDate('created_at','<=',$to);

        $orders = $ordersQuery->orderBy('created_at','desc')->paginate(20)->withQueryString();

        $paymentsQuery = Payment::successful();
        if ($buyerId) {
            $paymentsQuery->whereHas('order', function($q) use ($buyerId) {
                $q->where('buyer_id', $buyerId);
            });
        }
        if ($from) $paymentsQuery->whereDate('created_at','>=',$from);
        if ($to) $paymentsQuery->whereDate('created_at','<=',$to);

        $totalTransactions = $paymentsQuery->count();
        $totalRevenue = $paymentsQuery->sum('amount');

        return view('admin.analytics.buyers', compact('buyers','orders','buyerId','from','to','totalTransactions','totalRevenue'));
    }
}
