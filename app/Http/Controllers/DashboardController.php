<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Notification;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function farmerDashboard()
    {
        $user = auth()->user();
        $stats = [
            'total_products' => Product::where('user_id', $user->id)->count(),
            'active_orders' => Order::whereHas('product', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->whereIn('status', ['pending', 'confirmed', 'shipped'])->count(),
            // Count distinct paid orders (based on successful payments) and sum successful payment amounts as revenue
            'total_sales' => Payment::successful()
                ->whereHas('order.product', function($q) use ($user) { $q->where('user_id', $user->id); })
                ->select('order_id')
                ->distinct()
                ->count('order_id'),
            'revenue' => Payment::successful()
                ->whereHas('order.product', function($q) use ($user) { $q->where('user_id', $user->id); })
                ->sum('amount'),
        ];

        // revenue change over last 30 days vs previous 30 days
        $today = Carbon::now();
        $start30 = $today->copy()->subDays(30)->startOfDay();
        $end = $today->copy()->endOfDay();
        $prevStart = $today->copy()->subDays(60)->startOfDay();
        $prevEnd = $today->copy()->subDays(31)->endOfDay();

        $revenueLast30 = Payment::successful()
            ->whereHas('order.product', function($q) use ($user) { $q->where('user_id', $user->id); })
            ->whereBetween('payments.created_at', [$start30, $end])
            ->sum('amount');

        $revenuePrev30 = Payment::successful()
            ->whereHas('order.product', function($q) use ($user) { $q->where('user_id', $user->id); })
            ->whereBetween('payments.created_at', [$prevStart, $prevEnd])
            ->sum('amount');

        if ($revenuePrev30 > 0) {
            $pctChange = round((($revenueLast30 - $revenuePrev30) / $revenuePrev30) * 100);
        } else {
            $pctChange = $revenueLast30 > 0 ? 100 : 0;
        }

        $stats['revenue_last_30'] = $revenueLast30;
        $stats['revenue_change_pct'] = $pctChange;

        $recentOrders = Order::whereHas('product', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->with('product', 'buyer')->latest()->limit(5)->get();

        $lowStockProducts = Product::where('user_id', $user->id)
            ->where('stock_quantity', '<', 10)
            ->where('is_available', true)
            ->get();

        // Sales by day for last 30 days for charts
        $start = Carbon::now()->subDays(30)->startOfDay();
        $end = Carbon::now()->endOfDay();

        // Use payments as the source of truth for daily sales
        $salesByDay = Payment::successful()
            ->whereHas('order.product', function($q) use ($user) { $q->where('user_id', $user->id); })
            ->whereBetween('payments.created_at', [$start, $end])
            ->selectRaw('DATE(payments.created_at) as day, SUM(amount) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->map(function($r){ return ['date' => $r->day, 'total' => (float) $r->total]; });

        // Top products by revenue (last 30 days)
        // Top products by successful payments (revenue)
        $topProducts = Payment::successful()
            ->whereHas('order.product', function($q) use ($user) { $q->where('user_id', $user->id); })
            ->whereBetween('payments.created_at', [$start, $end])
            ->join('orders', 'payments.order_id', '=', 'orders.id')
            ->selectRaw('orders.product_id, SUM(payments.amount) as total')
            ->groupBy('orders.product_id')
            ->orderByDesc('total')
            ->limit(6)
            ->get()
            ->map(function($row) {
                // Attach product relation for compatibility with the view
                $prod = \App\Models\Product::find($row->product_id);
                return (object) ['product' => $prod, 'total' => (float) $row->total];
            });

        // Build a simple 4-week forecast series using recent weekly sums 
        // Weekly sums based on payments
        $weekly = Payment::successful()
            ->whereHas('order.product', function($q) use ($user) { $q->where('user_id', $user->id); })
            ->whereBetween('payments.created_at', [$start, $end])
            ->selectRaw("YEARWEEK(payments.created_at, 1) as yw, SUM(amount) as total")
            ->groupBy('yw')
            ->orderBy('yw')
            ->get();

        $weeklyValues = $weekly->pluck('total')->map(fn($v) => (float) $v)->toArray();
        $avg = count($weeklyValues) ? array_sum($weeklyValues)/count($weeklyValues) : 0;
        // forecast next 4 weeks as last week's value or average
        $last = end($weeklyValues) ?: $avg;
        $forecastValues = [];
        for ($i=1; $i<=4; $i++) {
            // simple growth of 1% per week for demonstration
            $forecastValues[] = round($last * (1 + 0.01 * $i), 2);
        }

        $forecastSeries = [
            'labels' => ['Next 1','Next 2','Next 3','Next 4'],
            'values' => $forecastValues,
        ];

        return view('dashboard.farmer', compact('stats', 'recentOrders', 'lowStockProducts', 'salesByDay', 'topProducts', 'forecastSeries'));
    }

    public function buyerDashboard()
    {
        $user = auth()->user();
        $stats = [
            'total_orders' => Order::where('buyer_id', $user->id)->count(),
            'pending_orders' => Order::where('buyer_id', $user->id)
                ->whereIn('status', ['pending', 'confirmed', 'shipped'])->count(),
            'completed_orders' => Order::where('buyer_id', $user->id)
                ->where('status', 'delivered')->count(),
            'total_spent' => Order::where('buyer_id', $user->id)
                ->where('status', 'delivered')->sum('total_amount'),
        ];

        $recentOrders = Order::where('buyer_id', $user->id)
            ->with('product.user')
            ->latest()
            ->limit(5)
            ->get();

        $recommendedProducts = Product::available()
            ->where('user_id', '!=', $user->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('dashboard.buyer', compact('stats', 'recentOrders', 'recommendedProducts'));
    }

    public function adminDashboard()
    {
        // Only allow admin users to access the admin dashboard
        if (! auth()->user() || ! auth()->user()->isAdmin()) {
            abort(403);
        }
        $stats = [
            'total_users' => \App\Models\User::count(),
            'total_farmers' => \App\Models\User::farmers()->count(),
            'total_buyers' => \App\Models\User::buyers()->count(),
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'pending_kyc' => \App\Models\KycDocument::pending()->count(),
        ];

        $recentUsers = \App\Models\User::with('kycDocument')->latest()->limit(5)->get();
        $pendingKyc = \App\Models\KycDocument::with('user')->pending()->latest()->get();

        return view('dashboard.admin', compact('stats', 'recentUsers', 'pendingKyc'));
    }

    public function farmerAnalytics(\Illuminate\Http\Request $request)
    {
        $user = auth()->user();
        $startParam = $request->query('start');
        $endParam = $request->query('end');

        try {
            $start = $startParam ? \Carbon\Carbon::createFromFormat('Y-m-d', $startParam)->startOfDay() : now()->subDays(14)->startOfDay();
        } catch (\Exception $e) {
            $start = now()->subDays(14)->startOfDay();
        }

        try {
            $end = $endParam ? \Carbon\Carbon::createFromFormat('Y-m-d', $endParam)->endOfDay() : now()->endOfDay();
        } catch (\Exception $e) {
            $end = now()->endOfDay();
        }

        // Sales by day for selected range (use payments as source of truth)
        $salesByDay = Payment::successful()
            ->whereHas('order.product', function($q) use ($user) { $q->where('user_id', $user->id); })
            ->whereBetween('payments.created_at', [$start, $end])
            ->selectRaw('DATE(payments.created_at) as day, SUM(payments.amount) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->mapWithKeys(function($row) {
                return [$row->day => (float) $row->total];
            });

    // Top products by revenue (payments)
        $topProducts = Payment::successful()
            ->whereHas('order.product', function($q) use ($user) { $q->where('user_id', $user->id); })
            ->whereBetween('payments.created_at', [$start, $end])
            ->join('orders', 'payments.order_id', '=', 'orders.id')
            ->selectRaw('orders.product_id, SUM(payments.amount) as total')
            ->groupBy('orders.product_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(function($row) {
            $prod = \App\Models\Product::find($row->product_id);
            return (object) ['product' => $prod, 'total' => (float) $row->total];
            });


        // Buyer locations: use payments -> orders -> buyer to capture only paying buyers in range
        $payments = Payment::successful()
            ->whereHas('order.product', function($q) use ($user) { $q->where('user_id', $user->id); })
            ->whereBetween('payments.created_at', [$start, $end])
            ->with('order.buyer')
            ->get();

        $buyerAddresses = $payments->pluck('order.buyer.address')->filter();
        $locationKeys = $buyerAddresses->map(function($addr) {
            $parts = array_filter(array_map('trim', explode(',', $addr)));
            return $parts ? end($parts) : trim($addr);
        });

        $locationCounts = $locationKeys->countBy()->sortDesc();
        $totalBuyers = $payments->pluck('order.buyer_id')->unique()->count() ?: 0;

        $buyerLocations = $locationCounts->map(function($count, $loc) use ($totalBuyers) {
            $percent = $totalBuyers ? round(($count / $totalBuyers) * 100) : 0;
            return ['location' => $loc, 'count' => $count, 'percent' => $percent];
        })->values();

    return view('analystics.farmer-analytics', compact('salesByDay', 'topProducts', 'buyerLocations', 'totalBuyers', 'start', 'end'));
    }

    public function markNotificationAsRead(Notification $notification)
    {
        $this->authorize('update', $notification);
        
        $notification->markAsRead();
        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllNotificationsAsRead()
    {
        auth()->user()->notifications()->unread()->update(['is_read' => true]);
        return back()->with('success', 'All notifications marked as read.');
    }
}