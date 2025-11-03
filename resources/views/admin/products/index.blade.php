@extends('layouts.admin')

@section('admin-content')
<div class="p-6">
    <h1 class="text-2xl font-semibold mb-4">Product Moderation</h1>

    <form method="GET" action="{{ route('admin.moderation.index') }}" class="flex gap-3 mb-4 items-end">
        <div>
            <label class="text-sm">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" class="block border rounded px-2 py-1" placeholder="name, description, location">
        </div>

        <div>
            <label class="text-sm">Seller</label>
            <select name="user_id" class="block border rounded px-2 py-1">
                <option value="">All sellers</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" @if(request('user_id') == $u->id) selected @endif>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-sm">Status</label>
            <select name="status" class="block border rounded px-2 py-1">
                <option value="">Any</option>
                <option value="available" @if(request('status')=='available') selected @endif>Available</option>
                <option value="unavailable" @if(request('status')=='unavailable') selected @endif>Unavailable</option>
            </select>
        </div>

        <div>
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
        </div>
    </form>

    @if(session('status'))
        <div class="mb-4 text-green-700">{{ session('status') }}</div>
    @endif

    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Image</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Name</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Seller</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Price</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Stock</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Status</th>
                    <th class="px-4 py-2 text-right text-sm font-medium text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($products as $product)
                    <tr>
                        <td class="px-4 py-2">
                            @if($product->image_path)
                                <img src="{{ asset('storage/' . $product->image_path) }}" alt="" class="h-16 w-20 object-cover rounded">
                            @else
                                <div class="h-16 w-20 bg-gray-100 flex items-center justify-center text-sm text-gray-400">No</div>
                            @endif
                        </td>
                        <td class="px-4 py-2">
                            <a href="{{ route('admin.moderation.show', $product) }}" class="text-blue-600">{{ $product->name }}</a>
                            <div class="text-xs text-gray-500">{{ \Illuminate\Support\Str::limit($product->description, 80) }}</div>
                        </td>
                        <td class="px-4 py-2">
                            @if($product->user)
                                <a href="{{ route('admin.users.show', $product->user) }}" class="text-sm text-gray-700">{{ $product->user->name }}</a>
                            @else
                                <span class="text-sm text-gray-500">(no seller)</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $product->formatted_price ?? ('LKR ' . number_format($product->price_per_unit ?? 0,2)) }}</td>
                        <td class="px-4 py-2">{{ $product->formatted_stock ?? number_format($product->stock_quantity ?? 0,2) }}</td>
                        <td class="px-4 py-2">
                            @if($product->is_available)
                                <span class="text-green-600">Available</span>
                            @else
                                <span class="text-red-600">Unavailable</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-right space-x-2">
                            <a href="{{ route('admin.moderation.show', $product) }}" class="text-sm text-blue-600">View</a>

                            <form method="POST" action="{{ route('admin.moderation.update', $product) }}" style="display:inline">
                                @csrf
                                <input type="hidden" name="action" value="toggle_availability">
                                <button class="text-sm text-gray-700">@if($product->is_available) Make Unavailable @else Make Available @endif</button>
                            </form>

                            <form method="POST" action="{{ route('admin.moderation.update', $product) }}" style="display:inline" onsubmit="return confirm('Delete this product?');">
                                @csrf
                                <input type="hidden" name="action" value="delete">
                                <button class="text-sm text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
