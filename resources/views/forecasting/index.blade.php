@extends('layouts.app')

@section('title', 'AgriLink - Demand Forecasting')

@section('content')
<div class="flex min-h-screen">
    @include('dashboard.sidebar')
    <div class="max-w-7xl flex-1 px-6 lg:px-8 pt-8 pb-12">
        <div class="mx-auto max-w-5xl mb-12">

    <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <h2 class="text-xl font-bold text-background-dark dark:text-background-light">Filters</h2>
        <div class="flex flex-wrap gap-4">
            <div class="w-full md:w-56">
                <select id="crop-type" class="w-full rounded-lg border border-primary/20 px-4 py-2">
                    @if(auth()->check() && auth()->user()->products->count())
                        @foreach(auth()->user()->products as $p)
                            <option value="{{ $p->name }}">{{ $p->name }}</option>
                        @endforeach
                    @else
                        @foreach(App\Models\Product::select('name')->distinct()->orderBy('name')->get() as $p)
                            <option value="{{ $p->name }}">{{ $p->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>
    </div>

    <div id="forecast-summary" class="grid gap-6 md:grid-cols-4"></div>

    <div class="mt-8">
        <h2 class="text-xl font-bold text-background-dark dark:text-background-light mb-4">Historical Data Comparison</h2>
        <div class="grid gap-6 md:grid-cols-2">
            <div id="historical-table" class="overflow-hidden rounded-lg border border-primary/20 shadow-sm dark:border-primary/30"></div>
            <div class="overflow-hidden rounded-lg border border-primary/20 p-4 shadow-sm dark:border-primary/30">
                <div class="w-full h-40 md:h-64">
                    <canvas id="historical-chart" class="w-full h-full block"></canvas>
                </div>
                <p class="mt-2 text-xs text-background-dark/60 dark:text-background-light/60">Chart shows historical yearly demand. Forecast adjusts recent demand by expected weather impact.</p>
            </div>
            <div class="overflow-hidden rounded-lg border border-primary/20 p-4 shadow-sm dark:border-primary/30">
                <div class="w-full h-40 md:h-64">
                    <canvas id="price-chart" class="w-full h-full block"></canvas>
                </div>
                <p class="mt-2 text-xs text-background-dark/60 dark:text-background-light/60">Estimated recent price trend and short-term projection ({{ config('app.currency', 'LKR') }} per unit).</p>
            </div>
        </div>
    </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let userCoords = null;

function getUserLocation(timeout = 5000) {
    return new Promise((resolve) => {
        if (!navigator.geolocation) return resolve(null);
        let resolved = false;
        const timer = setTimeout(() => {
            if (!resolved) {
                resolved = true;
                resolve(null);
            }
        }, timeout);

        navigator.geolocation.getCurrentPosition((pos) => {
            if (resolved) return;
            resolved = true;
            clearTimeout(timer);
            resolve({ lat: pos.coords.latitude, lon: pos.coords.longitude });
        }, (err) => {
            if (resolved) return;
            resolved = true;
            clearTimeout(timer);
            resolve(null);
        }, { enableHighAccuracy: false, maximumAge: 60000, timeout: timeout });
    });
}

async function fetchForecast() {
    const crop = document.getElementById('crop-type').value;
    // region selection removed; keep a placeholder value for backwards compatibility
    const region = 'global';

    // choose a default lat/lon per region (simple mapping)
    const regionCoords = { 'global': {lat: 0, lon: 0} };
    const coords = userCoords || regionCoords['global'];

    const url = new URL("{{ url('/forecast/data') }}", window.location.origin);
    url.searchParams.set('crop', crop);
    url.searchParams.set('region', region);
    url.searchParams.set('lat', coords.lat);
    url.searchParams.set('lon', coords.lon);

    let data = null;
    try {
        const res = await fetch(url.toString());
        if (!res.ok) throw new Error('Fetch failed');
        data = await res.json();
    } catch (e) {
        console.warn('Forecast data fetch error', e);
        const histEl = document.getElementById('historical-table');
        const summaryEl = document.getElementById('forecast-summary');
        summaryEl.innerHTML = '<div class="p-6">No data available.</div>';
        histEl.innerHTML = '<div class="p-6">No historical data available.</div>';
        return;
    }

    if (!data || (!data.historical || !data.historical.length) && !data.recent_demand) {
        const histEl = document.getElementById('historical-table');
        const summaryEl = document.getElementById('forecast-summary');
        summaryEl.innerHTML = '<div class="p-6">No data available.</div>';
        histEl.innerHTML = '<div class="p-6">No historical data available.</div>';
        return;
    }

    // Render summary
    const summaryEl = document.getElementById('forecast-summary');

    summaryEl.innerHTML = `
        <div class="rounded-lg border border-primary/20 bg-primary/5 p-6">
            <p class="text-sm font-medium">Crop</p>
            <p class="mt-1 text-2xl font-bold">${data.crop}</p>
        </div>
        <div class="rounded-lg border border-primary/20 bg-primary/5 p-6">
            <p class="text-sm font-medium">Recent Demand</p>
            <p class="mt-1 text-2xl font-bold">${data.recent_demand}</p>
        </div>
        <div class="rounded-lg border border-primary/20 bg-primary/5 p-6">
            <p class="text-sm font-medium">Forecast Demand</p>
            <p class="mt-1 text-2xl font-bold">${data.forecast_demand}</p>
        </div>
        
    `;

    // Render historical table
    const histEl = document.getElementById('historical-table');
    if (data.historical && data.historical.length) {
        let rows = data.historical.map(h => `<tr class="border-b border-primary/10 bg-background-light dark:border-primary/20 dark:bg-background-dark/50"><th class="px-6 py-4">${h.year}</th><td class="px-6 py-4">${h.total}</td></tr>`).join('');
        histEl.innerHTML = `
            <table class="w-full text-left text-sm text-background-dark/80 dark:text-background-light/80">
                <thead class="bg-primary/10 text-xs uppercase text-background-dark/60 dark:bg-primary/20 dark:text-background-light/60"><tr><th class="px-6 py-3">Year</th><th class="px-6 py-3">Demand</th></tr></thead>
                <tbody>${rows}</tbody>
            </table>
        `;

        // draw chart with color pulled from site's CSS (text-primary) if available
        const ctx = document.getElementById('historical-chart').getContext('2d');
        if (window._historicalChart) {
            window._historicalChart.destroy();
        }
        const labels = data.historical.map(h => h.year);
        const values = data.historical.map(h => Number(h.total));

        // determine chart color by creating a hidden element with the 'text-primary' class and reading its computed color
        let chartColor = 'rgba(59,130,246,0.7)';
        try {
            const marker = document.createElement('span');
            marker.className = 'text-primary';
            marker.style.display = 'none';
            document.body.appendChild(marker);
            const c = getComputedStyle(marker).color; // usually 'rgb(r, g, b)'
            document.body.removeChild(marker);
            if (c) {
                const m = c.match(/rgba?\((\d+)\s*,\s*(\d+)\s*,\s*(\d+)/);
                if (m) chartColor = `rgba(${m[1]}, ${m[2]}, ${m[3]}, 0.7)`;
            }
        } catch (e) {
            // fallback remains
        }

        window._historicalChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{ label: 'Demand', data: values, backgroundColor: chartColor, borderColor: chartColor.replace('0.7', '1'), borderWidth: 1 }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, grid: { display: false } }
                }
            }
        });
        // price chart (if available)
        try {
            const priceCtx = document.getElementById('price-chart').getContext('2d');
            if (window._priceChart) window._priceChart.destroy();
            const priceValues = (data.price_series && data.price_series.values) ? data.price_series.values.map(v => v ? Number(v) : null) : [null,null,null,null];
            // build day-based labels: previous days + Now for current day
            const nowDate = new Date();
            const n = priceValues.length || 4;
            const priceLabels = [];
            for (let idx = 0; idx < n; idx++) {
                // offsets so last label is offset 0 (today)
                const offset = idx - (n - 1);
                const d = new Date(nowDate);
                d.setDate(nowDate.getDate() + offset);
                if (offset === 0) {
                    priceLabels.push('Now');
                } else {
                    priceLabels.push(d.toLocaleDateString(undefined, { month: 'short', day: 'numeric' }));
                }
            }
            const priceColor = chartColor.replace('0.7', '0.9');
            window._priceChart = new Chart(priceCtx, {
                type: 'line',
                data: { labels: priceLabels, datasets: [{ label: 'Price', data: priceValues, borderColor: priceColor, backgroundColor: priceColor, tension: 0.2 }] },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: false } } }
            });

            // show forecast price in summary if present
            if (data.forecast_price !== undefined && data.forecast_price !== null) {
                const fs = document.querySelector('#forecast-summary');
                const priceCard = document.createElement('div');
                priceCard.className = 'rounded-lg border border-primary/20 bg-primary/5 p-6';
                priceCard.innerHTML = `<p class="text-sm font-medium">Forecast Price</p><p class="mt-1 text-2xl font-bold">${data.forecast_price} ${data.forecast_units && data.forecast_units.price ? data.forecast_units.price : ''}</p>`;
                // insert as third card (after demand)
                fs.insertBefore(priceCard, fs.children[3] || null);
            }
        } catch (e) {
            // ignore chart errors
        }
    } else {
        histEl.innerHTML = '<div class="p-6">No historical data available.</div>';
    }
}

document.getElementById('crop-type').addEventListener('change', fetchForecast);

// Try to obtain user location first, then fetch
getUserLocation(6000).then((c) => {
    if (c) userCoords = c;
    fetchForecast();
});
</script>
@endpush

@endsection
