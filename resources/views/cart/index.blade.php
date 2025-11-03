@extends('layouts.app')

@section('title', 'Your Cart - AgriLink')

@section('content')
<main class="flex-1">
    <section class="py-12 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
                    @if(empty($items) || count($items) === 0)
                        <div class="p-6 bg-white rounded shadow text-center">
                            <p class="text-gray-700">Your cart is empty.</p>
                            <a href="{{ route('products.index') }}" class="inline-block mt-4 bg-primary text-white px-4 py-2 rounded">Browse products</a>
                        </div>
                    @else
                        <div class="space-y-6">
                            @foreach($items as $id => $item)
                                <div class="flex gap-4 p-4 bg-white rounded-lg shadow-sm items-center">
                                    <div class="w-24 h-24 bg-gray-100 rounded overflow-hidden flex items-center justify-center">
                                        <img src="{{ $item['image'] ?? asset('images/placeholder.png') }}" alt="{{ $item['name'] ?? 'Product' }}" class="w-full h-full object-cover" />
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-start justify-between">
                                            <div>
                                                <p class="font-semibold text-lg">{{ $item['name'] ?? 'Product' }}</p>
                                                <p class="text-sm text-gray-600">Unit price: Rs. {{ number_format($item['price'] ?? 0, 2) }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-semibold">Rs. {{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 0), 2) }}</p>
                                                <p class="text-sm text-gray-500">Qty: {{ $item['quantity'] }}</p>
                                            </div>
                                        </div>
                                        <div class="mt-3 flex items-center gap-3">
                                            {{-- Update quantity form --}}
                                            <form method="POST" action="{{ route('cart.update', $id) }}" class="flex items-center gap-2">
                                                @csrf
                                                <label for="qty_{{ $id }}" class="sr-only">Quantity</label>
                                                <input id="qty_{{ $id }}" name="quantity" type="number" min="1" value="{{ $item['quantity'] }}" class="w-20 border rounded px-2 py-1 text-sm" />
                                                <button type="submit" class="px-3 py-1 rounded border text-sm">Update</button>
                                            </form>

                                            {{-- Add one more quickly --}}
                                            <form method="POST" action="{{ route('cart.add', $id) }}">@csrf
                                                <input type="hidden" name="quantity" value="1" />
                                                <button type="submit" class="px-3 py-1 rounded border text-sm">+ 1</button>
                                            </form>

                                            {{-- Remove item --}}
                                            <form method="POST" action="{{ route('cart.remove', $id) }}">@csrf
                                                <button type="submit" class="px-3 py-1 rounded border text-sm text-red-600">Remove</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <aside class="lg:col-span-1">
                    <div class="p-6 bg-white rounded-lg shadow">
                        <h3 class="text-lg font-semibold">Order summary</h3>
                        <div class="mt-4 space-y-3">
                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span>Items</span>
                                <span>{{ array_sum(array_column($items ?? [], 'quantity')) ?? 0 }}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span>Subtotal</span>
                                <span>Rs. {{ number_format($total ?? 0, 2) }}</span>
                            </div>
                            <div class="border-t pt-4">
                                <div class="flex items-center justify-between font-bold">
                                    <span>Total</span>
                                    <span>Rs. {{ number_format($total ?? 0, 2) }}</span>
                                </div>
                                <div class="mt-4">
                                    <a href="{{ route('products.index') }}" class="block text-center w-full px-4 py-2 rounded border">Continue shopping</a>
                                    <a href="{{ route('checkout.show') }}" class="block text-center w-full mt-3 px-4 py-2 rounded bg-primary text-white">Checkout</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</main>
@endsection
