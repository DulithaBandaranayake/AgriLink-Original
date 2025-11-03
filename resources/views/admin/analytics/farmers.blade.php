@extends('layouts.admin')

@section('admin-content')
<div class="p-6">
    <header class="mb-4">
        <h1 class="text-2xl font-bold">Farmer Analytics</h1>
        <p class="text-sm text-gray-600">View transactions and orders for farmers. Filter by farmer and date.</p>
    </header>

    <form method="GET" action="{{ route('admin.analytics.farmers') }}" class="mb-4 flex gap-3 items-end">
        <div>
            <label class="text-sm">Farmer</label>
            <select name="seller_id" class="block border rounded px-2 py-1">
                <option value="">All farmers</option>
                @foreach($farmers as $f)
                    <option value="{{ $f->id }}" @if(isset($sellerId) && $sellerId == $f->id) selected @endif>{{ $f->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-sm">From</label>
            <input type="date" name="from" value="{{ $from ?? '' }}" class="block border rounded px-2 py-1">
        </div>
        <div>
            <label class="text-sm">To</label>
            <input type="date" name="to" value="{{ $to ?? '' }}" class="block border rounded px-2 py-1">
        </div>
        <div>
            <button class="px-3 py-2 bg-primary text-white rounded">Apply</button>
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
        <div class="p-4 bg-background-light dark:bg-background-dark border rounded">
            <div class="text-sm text-gray-500">Total Transactions</div>
            <div class="text-xl font-bold">{{ number_format($totalTransactions) }}</div>
        </div>
        <div class="p-4 bg-background-light dark:bg-background-dark border rounded">
            <div class="text-sm text-gray-500">Total Revenue</div>
            <div class="text-xl font-bold">LKR {{ number_format($totalRevenue,2) }}</div>
        </div>
    </div>

    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-xs text-gray-500">
                <tr>
                    <th class="p-2">Order</th>
                    <th class="p-2">Product</th>
                    <th class="p-2">Buyer</th>
                    <th class="p-2">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $o)
                    <tr class="border-t">
                        <td class="p-2">#{{ $o->id }}</td>
                        <td class="p-2">{{ $o->product?->name ?? '—' }}</td>
                        <td class="p-2">{{ $o->buyer?->name ?? '—' }}</td>
                        <td class="p-2">{{ $o->created_at?->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-4 text-center text-gray-500">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $orders->links() }}</div>
</div>
@endsection
