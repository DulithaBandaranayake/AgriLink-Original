@extends('layouts.app')

@section('title', 'AgriLink - Products')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    <div class="flex flex-col gap-8">
        <div class="text-center">
            <h2 class="text-4xl md:text-5xl font-bold tracking-tight">Products</h2>
            <p class="mt-4 max-w-2xl mx-auto text-lg text-subtle-light dark:text-subtle-dark">Browse available products from farmers.</p>
        </div>

        <div class="flex flex-col md:flex-row gap-4 items-center">
            <div class="flex-1 relative">
                <form method="GET" action="{{ route('products.index') }}">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-subtle-light dark:text-subtle-dark">search</span>
                    <input name="search" value="{{ request('search') }}" class="form-input w-full rounded-full h-12 pl-12 pr-4 bg-surface-light dark:bg-surface-dark border-transparent focus:border-primary focus:ring-primary text-content-light dark:text-content-dark placeholder:text-subtle-light dark:placeholder:text-subtle-dark" placeholder="Search for products" type="text"/>
                </form>
            </div>

            <div class="flex items-center gap-2">
                <form method="GET" action="{{ route('products.index') }}" class="flex items-center gap-2">
                    <input type="hidden" name="search" value="{{ request('search') }}" />
                    <label class="sr-only">Category</label>
                    <select name="category" onchange="this.form.submit()" class="rounded-lg border-subtle-light dark:border-subtle-dark bg-background-light dark:bg-subtle-dark/60 px-4 py-2">
                        <option value="">All categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($products as $product)
                <div class="group flex flex-col gap-4 rounded-lg overflow-hidden bg-background-light dark:bg-surface-dark/50 shadow-sm hover:shadow-lg transition-shadow duration-300">
                    <div class="overflow-hidden">
                        <img alt="{{ $product->name }}" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300" src="{{ $product->image_path ? asset('storage/'.$product->image_path) : 'https://via.placeholder.com/640x360' }}"/>
                    </div>
                    <div class="p-4 pt-0 flex flex-col gap-1">
                        <h3 class="text-lg font-bold">{{ $product->name }}</h3>
                        <p class="text-sm text-subtle-light dark:text-subtle-dark">{{ $product->user->name ?? 'Farmer' }}</p>
                        <p class="text-primary font-semibold text-lg mt-2">Rs. {{ number_format($product->price_per_unit, 2) }}{{ $product->unit ? '/'.$product->unit : '' }}</p>
                        <div class="mt-2">
                            <a href="{{ route('products.show', $product) }}" class="text-sm font-medium text-primary">View product</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-4 text-center py-12">
                    <p class="text-lg text-subtle-light">No products found.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $products->withQueryString()->links() }}
        </div>
    </div>
</div>

@endsection
