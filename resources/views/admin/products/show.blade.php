@extends('layouts.admin')

@section('admin-content')
<div class="p-6">
    <a href="{{ route('admin.moderation.index') }}" class="text-sm text-gray-600">← Back to moderation</a>
    <h1 class="text-2xl font-semibold mt-2 mb-4">{{ $product->name }}</h1>

    @if(session('status'))
        <div class="mb-4 text-green-700">{{ session('status') }}</div>
    @endif

    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-1">
            @if($product->image_path)
                <img src="{{ asset('storage/' . $product->image_path) }}" alt="" class="w-full object-cover rounded">
            @else
                <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400">No image</div>
            @endif

            <div class="mt-4 bg-white p-4 rounded shadow">
                <h3 class="font-medium">Seller</h3>
                @if($product->user)
                    <a href="{{ route('admin.users.show', $product->user) }}" class="text-blue-600">{{ $product->user->name }}</a>
                    <div class="text-sm text-gray-600">{{ $product->user->email }}</div>
                @else
                    <div class="text-sm text-gray-600">(No seller)</div>
                @endif
            </div>
        </div>

        <div class="col-span-2">
            <div class="bg-white p-4 rounded shadow">
                <div class="mb-2 text-gray-700">{{ $product->description }}</div>

                <div class="flex gap-6 border-t pt-4 mt-4">
                    <div>
                        <div class="text-sm text-gray-500">Price</div>
                        <div class="font-medium">{{ $product->formatted_price ?? ('LKR ' . number_format($product->price_per_unit ?? 0,2)) }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Stock</div>
                        <div class="font-medium">{{ $product->formatted_stock ?? number_format($product->stock_quantity ?? 0,2) }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Status</div>
                        <div class="font-medium">@if($product->is_available) <span class="text-green-600">Available</span> @else <span class="text-red-600">Unavailable</span> @endif</div>
                    </div>
                </div>

                <div class="mt-4 flex gap-3">
                    <form method="POST" action="{{ route('admin.moderation.update', $product) }}">
                        @csrf
                        <input type="hidden" name="action" value="toggle_availability">
                        <button class="px-3 py-2 bg-yellow-500 text-white rounded">@if($product->is_available) Make Unavailable @else Make Available @endif</button>
                    </form>

                    <form method="POST" action="{{ route('admin.moderation.update', $product) }}" onsubmit="return confirm('Delete this product?');">
                        @csrf
                        <input type="hidden" name="action" value="delete">
                        <button class="px-3 py-2 bg-red-600 text-white rounded">Delete</button>
                    </form>

                    <form method="POST" action="{{ route('admin.moderation.update', $product) }}" onsubmit="return confirm('Block this seller?');">
                        @csrf
                        <input type="hidden" name="action" value="block_seller">
                        <button class="px-3 py-2 bg-gray-800 text-white rounded">Block Seller</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
