@extends('layouts.app')

@section('title', 'AgriLink - Sales Analytics')

@section('content')
    <div class="relative flex h-auto min-h-screen w-full flex-col">
        <div class="flex h-full grow flex-col">
            <main class="flex-1 px-4 py-8 sm:px-6 lg:px-8">
                <div class="flex min-h-screen">
                    @include('dashboard.sidebar')
                    <div class="max-w-7xl flex-1 px-6 lg:px-8">
                        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <h1
                                    class="text-3xl font-bold tracking-tight text-background-dark dark:text-background-light">
                                    Sales Analytics</h1>
                                <p class="mt-1 text-sm text-background-dark/70 dark:text-background-light/70">Analyze your
                                    sales performance and trends over time.</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="relative">
                                    <span
                                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-background-dark/50 dark:text-background-light/50">
                                        search </span>
                                    <input
                                        class="w-64 rounded-lg border-primary/30 bg-background-light dark:bg-background-dark pl-10 pr-4 py-2 text-sm text-background-dark dark:text-background-light placeholder:text-background-dark/50 dark:placeholder:text-background-light/50 focus:border-primary focus:ring-primary"
                                        placeholder="Search reports..." type="text" />
                                </div>

                                {{-- Date range form (GET) --}}
                                <form method="GET" action="{{ route('analytics.farmer') }}" class="flex items-center gap-2">
                                    <input type="date" name="start" value="{{ isset($start) ? $start->format('Y-m-d') : '' }}" class="rounded-lg border border-primary/20 px-3 py-2 text-sm" />
                                    <input type="date" name="end" value="{{ isset($end) ? $end->format('Y-m-d') : '' }}" class="rounded-lg border border-primary/20 px-3 py-2 text-sm" />
                                    <button type="submit" class="flex items-center gap-2 rounded-lg border border-primary/30 bg-background-light px-4 py-2 text-sm font-medium text-background-dark dark:bg-background-dark dark:text-background-light hover:bg-primary/10 dark:hover:bg-primary/20">
                                        <span class="material-symbols-outlined text-base"> calendar_today </span>
                                        <span>Apply</span>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <section class="mb-8">
                            <h2 class="mb-4 text-xl font-semibold text-background-dark dark:text-background-light">Overview
                            </h2>
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                                <div
                                    class="rounded-lg border border-primary/20 bg-primary/5 p-6 dark:border-primary/30 dark:bg-primary/10">
                                    <p class="text-sm font-medium text-background-dark/80 dark:text-background-light/80">
                                        Total Revenue</p>
                                    <p class="mt-1 text-3xl font-bold text-background-dark dark:text-background-light">Rs.
                                        {{ number_format((float) ($salesByDay->sum() ?? 0), 2) }}</p>
                                    <div class="mt-2 flex items-center gap-1 text-sm font-medium text-primary">
                                        <span class="material-symbols-outlined text-base">trending_up</span>
                                        <span>+15%</span>
                                    </div>
                                </div>
                                <div
                                    class="rounded-lg border border-primary/20 bg-primary/5 p-6 dark:border-primary/30 dark:bg-primary/10">
                                    <p class="text-sm font-medium text-background-dark/80 dark:text-background-light/80">Top
                                        Selling Product</p>
                                    <p
                                        class="mt-1 truncate text-3xl font-bold text-background-dark dark:text-background-light">
                                        {{ $topProducts->first()->product->name ?? '—' }}</p>
                                    <div class="mt-2 flex items-center gap-1 text-sm font-medium text-primary">
                                        <span class="material-symbols-outlined text-base">trending_up</span>
                                        <span>+5%</span>
                                    </div>
                                </div>
                                <div
                                    class="rounded-lg border border-primary/20 bg-primary/5 p-6 dark:border-primary/30 dark:bg-primary/10">
                                    <p class="text-sm font-medium text-background-dark/80 dark:text-background-light/80">
                                        Average Order Value</p>
                                    <p class="mt-1 text-3xl font-bold text-background-dark dark:text-background-light">Rs.
                                        {{ number_format($topProducts->count() ? ($salesByDay->sum() / $topProducts->count()) : 0, 2) }}
                                    </p>
                                    <div class="mt-2 flex items-center gap-1 text-sm font-medium text-red-500">
                                        <span class="material-symbols-outlined text-base">trending_down</span>
                                        <span>-2%</span>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section class="mb-8">
                            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                                <div
                                    class="rounded-lg border border-primary/20 bg-primary/5 p-6 dark:border-primary/30 dark:bg-primary/10 lg:col-span-2">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <h3
                                                class="text-lg font-semibold text-background-dark dark:text-background-light">
                                                Revenue Over Time</h3>
                                            <p class="text-sm text-background-dark/70 dark:text-background-light/70">Last 14
                                                Days</p>
                                        </div>
                                        <div class="flex items-center gap-1 text-sm font-medium text-primary">
                                            <span class="material-symbols-outlined text-base">trending_up</span>
                                            <span>+15%</span>
                                        </div>
                                    </div>
                                    <div class="mt-6 h-64">
                                        <!-- lightweight SVG chart built from salesByDay -->
                                        <svg fill="none" height="100%" preserveAspectRatio="none" viewBox="0 0 472 150"
                                            width="100%" xmlns="http://www.w3.org/2000/svg">
                                            <defs>
                                                <linearGradient gradientUnits="userSpaceOnUse" id="chart-gradient" x1="0"
                                                    x2="0" y1="0" y2="150">
                                                    <stop stop-color="#3fd411" stop-opacity="0.3"></stop>
                                                    <stop offset="1" stop-color="#3fd411" stop-opacity="0"></stop>
                                                </linearGradient>
                                            </defs>
                                            @php
                                                // normalize sales data into 12 points to fit the SVG (or use actual days count)
                                                $points = $salesByDay->values()->map(fn($v) => (float) $v)->toArray();
                                                $max = max($points ?: [1]);
                                                $width = 472;
                                                $height = 150;
                                                $len = max(1, count($points));
                                                $step = $width / max(1, $len - 1);
                                                $path = [];
                                                foreach ($points as $i => $val) {
                                                    $x = $i * $step;
                                                    $y = $height - ($val / $max) * ($height - 10);
                                                    $path[] = "$x $y";
                                                }
                                                $pathAttr = $path ? 'M' . implode(' L ', $path) : '';
                                              @endphp
                                            <path d="{{ $pathAttr }}" stroke="#3fd411" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2.5"></path>
                                        </svg>
                                    </div>
                                    <div
                                        class="mt-4 flex justify-between text-xs font-medium text-background-dark/60 dark:text-background-light/60">
                                        @foreach(array_reverse(range(1, min(12, $salesByDay->count()))) as $i)
                                            <span>{{ now()->subDays($i - 1)->format('M') }}</span>
                                        @endforeach
                                    </div>
                                </div>

                                <div
                                    class="rounded-lg border border-primary/20 bg-primary/5 p-6 dark:border-primary/30 dark:bg-primary/10">
                                    <h3 class="text-lg font-semibold text-background-dark dark:text-background-light">Buyer
                                        Locations</h3>
                                    <p class="text-sm text-background-dark/70 dark:text-background-light/70">Total Buyers:
                                        {{ $totalBuyers }}</p>
                                    <div class="mt-6 space-y-4">
                                        @forelse($buyerLocations as $loc)
                                            <div>
                                                <div
                                                    class="flex items-center justify-between text-sm font-medium text-background-dark dark:text-background-light">
                                                    <span class="truncate max-w-[65%]">{{ $loc['location'] }}</span>
                                                    <span class="ml-2 flex-shrink-0">{{ $loc['percent'] }}%</span>
                                                </div>
                                                <div class="mt-1 h-2 w-full overflow-hidden rounded-full bg-primary/20">
                                                    <div class="h-2 rounded-full bg-primary" style="width: {{ max(0, min(100, (int) $loc['percent'])) }}%;"></div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-sm text-accent-light">No buyer location data available.</div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section>
                            <h2 class="mb-4 text-xl font-semibold text-background-dark dark:text-background-light">Top
                                Selling Products</h2>
                            <div class="overflow-x-auto rounded-lg border border-primary/20 dark:border-primary/30">
                                <table class="min-w-full divide-y divide-primary/20 dark:divide-primary/30">
                                    <thead class="bg-primary/5 dark:bg-primary/10">
                                        <tr>
                                            <th
                                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-background-dark/80 dark:text-background-light/80">
                                                Product</th>
                                            <th
                                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-background-dark/80 dark:text-background-light/80">
                                                Quantity Sold</th>
                                            <th
                                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-background-dark/80 dark:text-background-light/80">
                                                Revenue</th>
                                        </tr>
                                    </thead>
                                    <tbody
                                        class="divide-y divide-primary/20 bg-background-light dark:divide-primary/30 dark:bg-background-dark">
                                        @forelse($topProducts as $row)
                                            <tr>
                                                <td
                                                    class="whitespace-nowrap px-6 py-4 text-sm font-medium text-background-dark dark:text-background-light">
                                                    {{ $row->product->name ?? '—' }}</td>
                                                <td
                                                    class="whitespace-nowrap px-6 py-4 text-sm text-background-dark/80 dark:text-background-light/80">
                                                    {{ number_format($row->total ?? 0, 2) }}</td>
                                                <td
                                                    class="whitespace-nowrap px-6 py-4 text-sm text-background-dark/80 dark:text-background-light/80">
                                                    Rs. {{ number_format($row->total ?? 0, 2) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td class="px-6 py-4" colspan="3">No product sales found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </div>
                </div>
            </main>
        </div>
    </div>

@endsection