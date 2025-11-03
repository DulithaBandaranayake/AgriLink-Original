@extends('layouts.app')

@section('title', 'My Orders - AgriLink')

@section('content')

    <div
        class="relative flex min-h-screen w-full flex-col bg-background-light font-display text-gray-800 dark:bg-background-dark dark:text-gray-200">
        <div class="flex h-full flex-1">
            @include('dashboard.partials.buyer-sidebar')
            <div id="buyer-sidebar-overlay" class="fixed inset-0 z-30 hidden bg-black/40 md:hidden"></div>

            <main class="flex-1 overflow-y-auto p-8">
                <div class="md:hidden mb-4">
                    <button id="buyer-sidebar-toggle"
                        class="inline-flex items-center justify-center rounded-lg p-2 bg-primary/20 text-primary">
                        <span class="material-symbols-outlined">My Orders</span>
                    </button>
                </div>
                <div class="layout-content-container flex flex-col w-full max-w-[960px] flex-1">
                    <div class="flex flex-wrap justify-between gap-3 p-4">
                        <h1 class="text-4xl font-black text-gray-900 dark:text-white">My Orders</h1>
                    </div>

                    <div class="px-4 py-3 @container">
                        <div
                            class="flex overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                                        <th
                                            class="px-4 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-400 w-[200px]">
                                            Order ID</th>
                                        <th
                                            class="px-4 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-400 w-[200px]">
                                            Date</th>
                                        <th
                                            class="px-4 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-400 w-[200px]">
                                            Total</th>
                                        <th
                                            class="px-4 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-400 w-[120px]">
                                            Status</th>
                                        <th
                                            class="px-4 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-400 w-60">
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse($orders as $order)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                            <td class="h-[72px] px-4 py-2 w-[200px] text-sm font-medium text-primary">
                                                #AG{{ $order->id }}</td>
                                            <td class="h-[72px] px-4 py-2 w-[200px] text-sm text-gray-600 dark:text-gray-400">
                                                {{ $order->created_at->format('M d, Y') }}</td>
                                            <td class="h-[72px] px-4 py-2 w-[200px] text-sm text-gray-600 dark:text-gray-400">
                                                Rs. {{ number_format($order->total_amount ?? 0, 2) }}</td>
                                            <td class="h-[72px] px-4 py-2 w-[120px]">
                                                @php $status = $order->status; @endphp
                                                @if($status === 'delivered')
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-600">Delivered</span>
                                                @elseif($status === 'pending')
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-600">Pending</span>
                                                @elseif($status === 'shipped')
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-600">In
                                                        Transit</span>
                                                @elseif($status === 'confirmed')
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-600">Confirmed</span>
                                                @elseif($status === 'cancelled')
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-600">Cancelled</span>
                                                @else
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">{{ ucfirst($status) }}</span>
                                                @endif
                                            </td>
                                            <td class="h-[72px] px-4 py-2 w-60 text-right">
                                                <a href="{{ route('orders.show', $order) }}"
                                                    class="inline-flex items-center justify-center rounded-md h-9 px-3 bg-primary/10 text-primary text-sm font-bold hover:bg-primary/20">View
                                                    Details</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="p-6 text-center text-sm text-gray-600">You have no orders
                                                yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="flex px-4 py-3 justify-end">
                        {{ $orders->links() }}
                    </div>
                </div>

            </main>
        </div>
    </div>
@endsection