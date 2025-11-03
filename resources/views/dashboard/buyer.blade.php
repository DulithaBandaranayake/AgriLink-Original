@extends('layouts.app')

@section('title', 'Buyer Dashboard - AgriLink')

@section('content')
<div class="relative flex min-h-screen w-full flex-col bg-background-light font-display text-gray-800 dark:bg-background-dark dark:text-gray-200">
    <div class="flex h-full flex-1">
        @include('dashboard.partials.buyer-sidebar')
        {{-- Mobile overlay (shows when sidebar opened) --}}
        <div id="buyer-sidebar-overlay" class="fixed inset-0 z-30 hidden bg-black/40 md:hidden"></div>

        <main class="flex-1 overflow-y-auto p-8">
            <div class="md:hidden mb-4">
                <button id="buyer-sidebar-toggle" class="inline-flex items-center justify-center rounded-lg p-2 bg-primary/20 text-primary">
                    <span class="material-symbols-outlined">menu</span>
                </button>
            </div>
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-900 dark:text-white">Buyer Dashboard</h1>
                <p class="text-primary">Welcome back, {{ auth()->user()->name ?? 'Buyer' }}</p>
            </div>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <div class="lg:col-span-2">
                    <div class="grid grid-cols-1 gap-8">
                        <div class="rounded-lg bg-background-light p-6 shadow-sm dark:bg-background-dark/50">
                            <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">Recent Activity</h2>
                            <div class="relative pl-6">
                                <div class="absolute left-0 top-0 h-full w-0.5 bg-primary/20 dark:bg-primary/30"></div>
                                @forelse($recentOrders as $order)
                                    <div class="relative mb-6">
                                        <div class="absolute -left-[37px] top-0 flex size-7 items-center justify-center rounded-full bg-primary text-white">
                                            <svg fill="currentColor" height="16" viewBox="0 0 256 256" width="16" xmlns="http://www.w3.org/2000/svg"><path d="M223.68,66.15,135.68,18a15.88,15.88,0,0,0-15.36,0l-88,48.17a16,16,0,0,0-8.32,14v95.64a16,16,0,0,0,8.32,14l88,48.17a15.88,15.88,0,0,0,15.36,0l88-48.17a16,16,0,0,0,8.32-14V80.18A16,16,0,0,0,223.68,66.15ZM128,32l80.34,44-29.77,16.3-80.35-44ZM128,120,47.66,76l33.9-18.56,80.34,44ZM40,90l80,43.78v85.79L40,175.82Zm176,85.78h0l-80,43.79V133.82l32-17.51V152a8,8,0,0,0,16,0V107.55L216,90v85.77Z"></path></svg>
                                        </div>
                                        <div class="ml-6">
                                            <p class="font-medium text-gray-800 dark:text-gray-200">Order #{{ $order->id }} placed ({{ $order->status }})</p>
                                            <p class="text-sm text-primary">{{ $order->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-600">No recent activity.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="rounded-lg bg-background-light p-6 shadow-sm dark:bg-background-dark/50">
                            <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">Personalized Product Recommendations</h2>
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                @foreach($recommendedProducts as $p)
                                    <div class="rounded-lg border border-primary/20 bg-background-light p-4 dark:border-primary/30 dark:bg-background-dark">
                                        <div class="mb-4 aspect-video overflow-hidden rounded-lg bg-gray-200 dark:bg-gray-700">
                                            <img alt="{{ $p->name }}" class="h-full w-full object-cover" src="{{ $p->image_path ? asset('storage/' . $p->image_path) : asset('images/placeholder.png') }}" />
                                        </div>
                                        <h3 class="mb-1 font-bold text-gray-900 dark:text-white">{{ $p->name }}</h3>
                                        <p class="mb-3 text-sm text-primary">From {{ $p->user->name ?? 'Farmer' }}</p>
                                        <div class="flex items-center justify-between">
                                            <span class="font-bold text-gray-900 dark:text-white">Rs. {{ number_format($p->price_per_unit ?? 0, 2) }}/{{ $p->unit ?? '' }}</span>
                                            <form method="POST" action="{{ route('cart.add', $p) }}">
                                                @csrf
                                                <button class="rounded-md bg-primary/20 px-3 py-1.5 text-xs font-medium text-primary transition-colors hover:bg-primary/30">Add to Cart</button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="rounded-lg bg-background-light p-6 shadow-sm dark:bg-background-dark/50">
                        <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">Notifications</h2>
                        <div class="space-y-4">
                            @foreach(auth()->user()->notifications()->latest()->limit(5)->get() as $note)
                                <div class="flex items-start gap-4">
                                    <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-primary/20 text-primary dark:bg-primary/30">
                                        <svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M247.42,117l-14-35A15.93,15.93,0,0,0,218.58,72H184V64a8,8,0,0,0-8-8H24A16,16,0,0,0,8,72V184a16,16,0,0,0,16,16H41a32,32,0,0,0,62,0h50a32,32,0,0,0,62,0h17a16,16,0,0,0,16-16V120A7.94,7.94,0,0,0,247.42,117ZM184,88h34.58l9.6,24H184ZM24,72H168v64H24ZM72,208a16,16,0,1,1,16-16A16,16,0,0,1,72,208Zm81-24H103a32,32,0,0,0-62,0H24V152H168v12.31A32.11,32.11,0,0,0,153,184Zm31,24a16,16,0,1,1,16-16A16,16,0,0,1,184,208Zm48-24H215a32.06,32.06,0,0,0-31-24V128h48Z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800 dark:text-gray-200">{{ $note->title ?? 'Notification' }}</p>
                                        <p class="text-sm text-primary">{{ Str::limit($note->body ?? '', 80) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

@endsection

    @push('scripts')
    <script>
        (function(){
            const toggle = document.getElementById('buyer-sidebar-toggle');
            const sidebar = document.getElementById('buyer-sidebar');
            const overlay = document.getElementById('buyer-sidebar-overlay');

            if (!toggle || !sidebar) return;

            function openSidebar(){
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');
                overlay.classList.remove('hidden');
            }
            function closeSidebar(){
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                overlay.classList.add('hidden');
            }

            toggle.addEventListener('click', function(){
                if (sidebar.classList.contains('-translate-x-full')) openSidebar(); else closeSidebar();
            });

            overlay.addEventListener('click', closeSidebar);
            // Close on Escape
            document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeSidebar(); });
        })();
    </script>
    @endpush
