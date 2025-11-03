@extends('layouts.app')

@section('title', 'AgriLink - Orders')

@section('content')
    <div class="flex min-h-screen">
        @include('dashboard.sidebar')
        <main class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <header class="mb-8">
                    <h1 class="text-3xl font-bold text-black dark:text-white">Orders</h1>
                    <p class="text-black/60 dark:text-white/60 mt-1">Manage your incoming and outgoing orders</p>
                </header>

                <div class="mb-6">
                    @php $currentTab = $tab ?? request()->query('tab', 'all'); @endphp
                    <div class="flex border-b border-primary/20 dark:border-primary/10">
                        <a href="{{ route('orders.seller', ['tab' => 'all']) }}" class="px-4 py-3 text-sm font-semibold border-b-2 {{ $currentTab === 'all' ? 'border-primary' : 'border-transparent text-black/60 dark:text-white/60 hover:border-primary/50' }}">All Orders</a>
                        <a href="{{ route('orders.seller', ['tab' => 'incoming']) }}" class="px-4 py-3 text-sm font-medium {{ $currentTab === 'incoming' ? 'font-semibold border-b-2 border-primary' : 'text-black/60 dark:text-white/60 border-b-2 border-transparent hover:border-primary/50' }}">Incoming Orders</a>
                        <a href="{{ route('orders.seller', ['tab' => 'outgoing']) }}" class="px-4 py-3 text-sm font-medium {{ $currentTab === 'outgoing' ? 'font-semibold border-b-2 border-primary' : 'text-black/60 dark:text-white/60 border-b-2 border-transparent hover:border-primary/50' }}">Outgoing Orders</a>
                    </div>
                </div>

                <div
                    class="overflow-x-auto bg-background-light dark:bg-background-dark rounded-xl border border-primary/20 dark:border-primary/10">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-black/60 dark:text-white/60 uppercase bg-primary/10 dark:bg-primary/20">
                            <tr>
                                <th class="px-6 py-4 font-semibold" scope="col">Order ID</th>
                                <th class="px-6 py-4 font-semibold" scope="col">Buyer</th>
                                <th class="px-6 py-4 font-semibold" scope="col">Order Date</th>
                                <th class="px-6 py-4 font-semibold" scope="col">Status</th>
                                <th class="px-6 py-4 font-semibold text-right" scope="col">Total</th>
                                <th class="px-6 py-4 font-semibold text-center" scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr
                                    class="border-b border-primary/20 dark:border-primary/10 hover:bg-primary/5 dark:hover:bg-primary/10">
                                    <td class="px-6 py-4 font-medium">#{{ $order->id }}</td>
                                    <td class="px-6 py-4">{{ $order->buyer->name ?? 'Buyer' }}</td>
                                    <td class="px-6 py-4 text-black/60 dark:text-white/60">
                                        {{ $order->created_at->format('Y-m-d') }}</td>
                                    <td class="px-6 py-4">
                                        <x-status-badge :status="$order->status" />
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-right text-black/80 dark:text-white/80">Rs.
                                        {{ number_format($order->total_amount, 2) }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('orders.show', $order) }}"
                                                class="font-medium text-primary hover:underline">View</a>
                                            @if($order->status === 'negotiating')
                                                {{-- Link to standalone negotiation page --}}
                                                <a href="{{ route('orders.negotiation', $order) }}"
                                                    class="ml-2 inline-block text-xs px-2 py-1 bg-yellow-100 text-yellow-800 rounded">Have
                                                    negotiations</a>
                                            @endif

                                            @can('updateStatus', $order)
                                                @if($order->status === 'pending')
                                                    <form method="POST" action="{{ route('orders.update-status', $order) }}">
                                                        @csrf
                                                        <input type="hidden" name="status" value="confirmed">
                                                        <button type="submit" class="text-sm text-green-600">Accept</button>
                                                    </form>
                                                @endif

                                                @if($order->status === 'confirmed')
                                                    <form method="POST" action="{{ route('orders.update-status', $order) }}">
                                                        @csrf
                                                        <input type="hidden" name="status" value="shipped">
                                                        <button type="submit" class="text-sm text-purple-600">Ship</button>
                                                    </form>
                                                @endif

                                                @if($order->status === 'shipped')
                                                    <form method="POST" action="{{ route('orders.update-status', $order) }}">
                                                        @csrf
                                                        <input type="hidden" name="status" value="delivered">
                                                        <button type="submit" class="text-sm text-blue-600">Deliver</button>
                                                    </form>
                                                @endif
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $orders->links() }}
                </div>
            </div>
        </main>
    </div>

@endsection