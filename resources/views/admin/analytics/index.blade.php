@extends('layouts.admin')

@section('admin-content')
<div class="p-6">
    <header class="mb-6">
        <h1 class="text-2xl font-bold">Analytics & Reporting</h1>
        <p class="text-sm text-gray-600">Overview of platform metrics and recent activity.</p>
    </header>

    

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-6">
        <div class="bg-background-light dark:bg-background-dark border border-primary/20 dark:border-primary/30 p-4 rounded-lg">
            <div class="text-sm text-gray-500">Total Users</div>
            <div class="text-2xl font-bold">{{ number_format($totalUsers) }}</div>
        </div>
        <div class="bg-background-light dark:bg-background-dark border border-primary/20 dark:border-primary/30 p-4 rounded-lg">
            <div class="text-sm text-gray-500">Active Farmers</div>
            <div class="text-2xl font-bold">{{ number_format($activeFarmers) }}</div>
        </div>
        <div class="bg-background-light dark:bg-background-dark border border-primary/20 dark:border-primary/30 p-4 rounded-lg">
            <div class="text-sm text-gray-500">Successful Transactions</div>
            <div class="text-2xl font-bold">{{ number_format($totalTransactions) }}</div>
        </div>
        <div class="bg-background-light dark:bg-background-dark border border-primary/20 dark:border-primary/30 p-4 rounded-lg">
            <div class="text-sm text-gray-500">Total Revenue</div>
            <div class="text-2xl font-bold">LKR {{ number_format($totalRevenue, 2) }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-background-light dark:bg-background-dark border border-primary/20 dark:border-primary/30 p-4 rounded-lg">
            <h2 class="text-lg font-semibold mb-3">Recent Signups</h2>
            <ul class="space-y-2">
                @foreach($recentUsers as $u)
                    <li class="flex items-center justify-between">
                        <div>
                            <div class="font-medium">{{ $u->name }}</div>
                            <div class="text-xs text-gray-500">{{ $u->email }}</div>
                        </div>
                        <div class="text-xs text-gray-500">{{ $u->created_at?->format('Y-m-d') }}</div>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="bg-background-light dark:bg-background-dark border border-primary/20 dark:border-primary/30 p-4 rounded-lg">
            <h2 class="text-lg font-semibold mb-3">Recent Orders</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="text-xs text-gray-500">
                        <tr>
                            <th class="p-2">Order</th>
                            <th class="p-2">Product</th>
                            <th class="p-2">Buyer</th>
                            <th class="p-2">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $o)
                            <tr class="border-t">
                                <td class="p-2">#{{ $o->id }}</td>
                                <td class="p-2">{{ $o->product?->name ?? '—' }}</td>
                                <td class="p-2">{{ $o->buyer?->name ?? '—' }}</td>
                                <td class="p-2">{{ $o->created_at?->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $recentOrders->links() }}</div>
        </div>
    </div>

    <div class="mt-6 bg-background-light dark:bg-background-dark border border-primary/20 dark:border-primary/30 p-4 rounded-lg">
        <h2 class="text-lg font-semibold mb-3">Top Products by Orders</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach($topProducts as $p)
                <div class="p-3 bg-white rounded shadow-sm">
                    <div class="font-medium">{{ $p->name }}</div>
                    <div class="text-xs text-gray-500">Orders: {{ $p->orders_count }}</div>
                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
