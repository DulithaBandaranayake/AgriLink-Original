@extends('layouts.app')

@section('title', 'AgriLink - Farmer Dashboard')

@section('content')
<div class="flex min-h-screen">
    @include('dashboard.sidebar')
    <main class="flex-1 p-6 lg:p-8 overflow-y-auto">
        <header class="mb-6">
            <h1 class="text-3xl font-bold">Farmer Dashboard</h1>
            <p class="text-sm text-background-dark/70 dark:text-background-light/70 mt-1">Welcome back, {{ auth()->user()->name ?? 'Farmer' }} — here’s a quick summary of your farm.</p>
        </header>

        <!-- Overview cards -->
        <section class="mb-6">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-lg border border-primary/20 bg-primary/5 p-4">
                    <p class="text-sm font-medium text-background-dark/80">Total Products</p>
                    <p class="mt-2 text-2xl font-bold">{{ number_format($stats['total_products'] ?? 0) }}</p>
                </div>
                <div class="rounded-lg border border-primary/20 bg-primary/5 p-4">
                    <p class="text-sm font-medium text-background-dark/80">Active Orders</p>
                    <p class="mt-2 text-2xl font-bold">{{ number_format($stats['active_orders'] ?? 0) }}</p>
                </div>
                <div class="rounded-lg border border-primary/20 bg-primary/5 p-4">
                    <p class="text-sm font-medium text-background-dark/80">Total Sales</p>
                    <p class="mt-2 text-2xl font-bold">{{ number_format($stats['total_sales'] ?? 0) }}</p>
                </div>
                <div class="rounded-lg border border-primary/20 bg-primary/5 p-4">
                    <p class="text-sm font-medium text-background-dark/80">Revenue (30d)</p>
                    <p class="mt-2 text-2xl font-bold">Rs. {{ number_format($stats['revenue_last_30'] ?? ($stats['revenue'] ?? 0), 2) }}</p>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <!-- Sales performance card -->
                <div class="rounded-lg border border-primary/20 bg-background-light p-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <h2 class="text-lg font-semibold">Sales Performance</h2>
                            <p class="text-sm text-background-dark/70">Last 30 days</p>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold">Rs. {{ number_format($stats['revenue_last_30'] ?? ($stats['revenue'] ?? 0), 2) }}</p>
                            <p class="text-sm text-background-dark/60">{{ $stats['revenue_change_pct'] ?? 0 }}% vs prior period</p>
                        </div>
                    </div>
                    <div class="mt-4 h-64">
                        <canvas id="sales-performance-chart" class="w-full h-full"></canvas>
                    </div>
                </div>

                <!-- Recent orders timeline -->
                <div class="rounded-lg border border-primary/20 bg-background-light p-6">
                    <h3 class="text-lg font-semibold mb-4">Recent Orders</h3>
                    <div class="space-y-3">
                        @forelse($recentOrders as $order)
                            <div class="flex items-center gap-4">
                                <div class="flex-shrink-0 rounded-full bg-primary/10 p-2 text-primary">
                                    <span class="material-symbols-outlined">shopping_bag</span>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="font-medium">Order #{{ $order->id }} • {{ $order->product->name ?? 'Product' }}</p>
                                            <p class="text-xs text-background-dark/60">{{ $order->buyer->name ?? 'Buyer' }} • {{ ucfirst($order->status) }}</p>
                                        </div>
                                        <div class="text-sm font-semibold">Rs. {{ number_format($order->total_amount ?? 0, 2) }}</div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-sm text-accent-light">No recent orders.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <aside class="lg:col-span-1 space-y-6">
                <!-- Top products -->
                <div class="rounded-lg border border-primary/20 bg-background-light p-6">
                    <h3 class="text-lg font-semibold mb-4">Top Products</h3>
                    <div class="space-y-3">
                        @if(isset($topProducts) && $topProducts->count())
                            @foreach($topProducts as $tp)
                                <div class="flex items-center justify-between">
                                    <div class="truncate">
                                        <p class="font-medium truncate">{{ $tp->product->name ?? 'Product' }}</p>
                                        <p class="text-xs text-background-dark/60">{{ $tp->product->is_available ? 'Available' : 'Unavailable' }}</p>
                                    </div>
                                    <div class="text-sm font-semibold">Rs. {{ number_format($tp->total ?? 0, 2) }}</div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-sm text-accent-light">No top products found.</div>
                        @endif
                    </div>
                </div>

                <!-- Notifications / Low stock -->
                <div class="rounded-lg border border-primary/20 bg-background-light p-6">
                    <h3 class="text-lg font-semibold mb-3">Notifications</h3>
                    <div class="space-y-2">
                        @foreach(auth()->user()->unreadNotifications->take(4) as $notification)
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 text-primary">
                                    <span class="material-symbols-outlined">notifications</span>
                                </div>
                                <div class="flex-1 text-sm">
                                    <div class="font-medium">{{ $notification->data['title'] ?? 'Notification' }}</div>
                                    <div class="text-xs text-background-dark/60">{{ $notification->created_at ? $notification->created_at->diffForHumans() : '' }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <hr class="my-4">
                    <h4 class="text-sm font-semibold mb-2">Low Stock</h4>
                    <div class="space-y-2">
                        @forelse($lowStockProducts as $p)
                            <div class="flex items-center justify-between text-sm">
                                <div class="truncate">{{ $p->name }}</div>
                                <div class="text-xs text-background-dark/60">{{ $p->stock_quantity }}</div>
                            </div>
                        @empty
                            <div class="text-sm text-accent-light">All products have healthy stock.</div>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </main>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Prepare data from server variables if available
const salesByDay = {!! json_encode($salesByDay ?? []) !!};
const forecastSeries = {!! json_encode($forecastSeries ?? []) !!};
const topProducts = {!! json_encode($topProducts ?? []) !!};

function drawDemandForecast() {
    const ctx = document.getElementById('demand-forecast-chart').getContext('2d');
    const labels = (forecastSeries && forecastSeries.labels) ? forecastSeries.labels : ['Next 1','Next 2','Next 3','Next 4'];
    const values = (forecastSeries && forecastSeries.values) ? forecastSeries.values : [120, 140, 130, 150];
    if (window._demandChart) window._demandChart.destroy();
        // determine primary color from site styles
        let primaryColor = 'rgb(16,185,129)';
        try {
            const el = document.createElement('span'); el.className = 'text-primary'; el.style.display='none'; document.body.appendChild(el);
            const c = getComputedStyle(el).color; document.body.removeChild(el);
            if (c) primaryColor = c;
        } catch(e){}

        window._demandChart = new Chart(ctx, {
        type: 'line',
        data: { labels: labels, datasets: [{ label: 'Predicted Demand', data: values, borderColor: primaryColor, backgroundColor: primaryColor.replace('rgb(', 'rgba(').replace(')', ',0.12)'), fill: true }] },
        options: { maintainAspectRatio: false, responsive: true, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { display: false } } }, plugins: { legend: { display: false } } }
    });
}

function drawSalesPerformance() {
    const ctx = document.getElementById('sales-performance-chart').getContext('2d');
    const labels = salesByDay.map(s => s.date || s.day || '');
    const values = salesByDay.map(s => Number(s.total ?? s.amount ?? 0));
    if (!labels.length) {
        // show friendly message and fallback demo
        const salesWrap = document.getElementById('sales-performance-chart').closest('.h-48');
        if (salesWrap) salesWrap.innerHTML = '<div class="flex items-center justify-center h-full text-sm text-accent-light dark:text-accent-dark">No sales data for the period.</div>';
        labels.push('Week 1','Week 2','Week 3','Week 4');
        values.push(20000,22000,21000,23000);
    }
    if (window._salesChart) window._salesChart.destroy();
    // determine site primary color for chart
    let sitePrimary = 'rgba(59,130,246,0.8)';
    try {
        const el = document.createElement('span'); el.className = 'text-primary'; el.style.display='none'; document.body.appendChild(el);
        const c = getComputedStyle(el).color; document.body.removeChild(el);
        if (c) sitePrimary = c.replace('rgb(', 'rgba(').replace(')', ',0.9)');
    } catch(e){}

    window._salesChart = new Chart(ctx, {
        type: 'bar',
        data: { labels: labels, datasets: [{ label: 'Sales (LKR)', data: values, backgroundColor: sitePrimary }] },
        options: { maintainAspectRatio: false, responsive: true, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { display: false } } }, plugins: { legend: { display: false } } }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    drawDemandForecast();
    drawSalesPerformance();
    // update forecast when crop selection changes
    const cropSelect = document.getElementById('dashboard-crop-select');
    if (cropSelect) {
        cropSelect.addEventListener('change', async function() {
            const rawValue = this.value;
            const selectedText = this.options[this.selectedIndex].text;
            let pid = null;
            let cropName = selectedText || rawValue;

            // if the option value looks like an integer id, use it as product_id
            if (/^\d+$/.test(String(rawValue))) {
                pid = rawValue;
            } else {
                // if not numeric, try to match topProducts by name to get id
                try {
                    const tps = topProducts || [];
                    for (const tp of tps) {
                        if (tp.product && tp.product.name === rawValue) { pid = tp.product.id; break; }
                        if (tp.product && tp.product.name === selectedText) { pid = tp.product.id; break; }
                    }
                } catch (e) {}
            }

            // build URL
            const url = new URL("{{ url('/forecast/data') }}", window.location.origin);
            url.searchParams.set('crop', cropName);
            if (pid) url.searchParams.set('product_id', pid);

            try {
                const res = await fetch(url.toString());
                if (!res.ok) throw new Error('Fetch failed');
                const json = await res.json();
                // update forecastSeries variable and redraw
                if (json.forecast_series) {
                    // if no matched orders for this product, try a UI-level fallback using topProducts proxy
                    const matchedCount = json.matched_orders_count ?? 0;
                    if (matchedCount === 0 && typeof pid !== 'undefined' && pid !== null) {
                        let proxy = null;
                        try {
                            const tps = topProducts || [];
                            for (const t of tps) {
                                if (t.product && String(t.product.id) === String(pid)) { proxy = t; break; }
                            }
                        } catch (e) { proxy = null; }

                        if (proxy) {
                            // create a simple proxy forecast based on product revenue
                            const total = Number(proxy.total || 0);
                            const perWeek = Math.round((total/4) || 0);
                            forecastSeries.labels = json.forecast_series.labels || ['Next 1','Next 2','Next 3','Next 4'];
                            forecastSeries.values = [perWeek, perWeek, perWeek, perWeek];
                            const metaEl = document.getElementById('forecast-meta');
                            const priceEl = document.getElementById('forecast-price');
                            if (metaEl) metaEl.innerHTML = `Matched product: <strong>${proxy.product.name}</strong> • Orders: <strong>0</strong> <span class="ml-2 text-sm text-yellow-600">(low data — using revenue proxy)</span>`;
                            if (priceEl) priceEl.innerHTML = '';
                            
                            drawDemandForecast();
                            return;
                        }
                    }

                    // normal update
                    forecastSeries.labels = json.forecast_series.labels;
                    forecastSeries.values = json.forecast_series.values;
                    drawDemandForecast();
                    // update forecast meta info
                    const metaEl = document.getElementById('forecast-meta');
                    if (metaEl) {
                        const mp = json.matched_product ? json.matched_product.name : 'N/A';
                        const mo = json.matched_orders_count ?? 0;
                        metaEl.innerHTML = `Matched product: <strong>${mp}</strong> • Orders: <strong>${mo}</strong>`;
                        const priceEl = document.getElementById('forecast-price');
                        if (priceEl) {
                            if (json.forecast_price !== undefined && json.forecast_price !== null) {
                                const unit = (json.forecast_units && json.forecast_units.price) ? json.forecast_units.price : 'LKR per unit';
                                priceEl.innerHTML = `${json.forecast_price} ${unit}`;
                            } else {
                                priceEl.innerHTML = '';
                            }
                        }
                        
                    }
                }
            } catch (e) {
                console.warn('Forecast update failed', e);
            }
        });
    }
    // initial fetch to populate forecast using selected crop on load
    (async function initialFetch() {
        if (!cropSelect) return;
        const selected = cropSelect.value;
        let pid = null;
        try {
            const tps = topProducts || [];
            for (const tp of tps) if ((tp.product && tp.product.name) === selected) { pid = tp.product.id; break; }
        } catch (e) {}
        const url = new URL("{{ url('/forecast/data') }}", window.location.origin);
        url.searchParams.set('crop', selected);
        if (pid) url.searchParams.set('product_id', pid);
        try {
            const res = await fetch(url.toString());
            if (!res.ok) return;
            const json = await res.json();
            if (json.forecast_series) {
                forecastSeries.labels = json.forecast_series.labels;
                forecastSeries.values = json.forecast_series.values;
                drawDemandForecast();
                const metaEl = document.getElementById('forecast-meta');
                if (metaEl) {
                    const mp = json.matched_product ? json.matched_product.name : 'N/A';
                    const mo = json.matched_orders_count ?? 0;
                    metaEl.innerHTML = `Matched product: <strong>${mp}</strong> • Orders: <strong>${mo}</strong>`;
                    
                    const priceEl = document.getElementById('forecast-price');
                    if (priceEl) {
                        if (json.forecast_price !== undefined && json.forecast_price !== null) {
                            const unit = (json.forecast_units && json.forecast_units.price) ? json.forecast_units.price : 'LKR per unit';
                            priceEl.innerHTML = `${json.forecast_price} ${unit}`;
                        } else {
                            priceEl.innerHTML = '';
                        }
                    }
                }
            }
        } catch (e) {}
    })();
});
</script>
@endpush
