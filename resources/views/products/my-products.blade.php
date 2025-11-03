@extends('layouts.app')

@section('title', 'AgriLink - My Products')

@section('content')
    <div class="flex min-h-screen">
        @include('dashboard.sidebar')

        <main class="flex-1 flex-grow container mx-auto px-6 py-12">
            <div class="w-full max-w-6xl mx-auto">

                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">All Products</h2>
                    <div class="ml-4 flex-shrink-0 flex items-center gap-3">
                        <form method="GET" action="{{ route('products.my') }}" class="flex items-center">
                            <label class="sr-only">Category</label>
                            <select name="category" onchange="this.form.submit()"
                                class="w-48 rounded-lg border-subtle-light dark:border-subtle-dark bg-background-light dark:bg-subtle-dark/60 px-3 py-2 text-sm">
                                <option value="">All categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                        <a href="{{ route('products.create') }}"
                            class="inline-flex items-center rounded-md bg-primary px-3 py-2 text-sm font-medium text-white hover:bg-primary/90">
                            <span class="material-symbols-outlined mr-2 align-middle">add</span>
                            Add Product
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($products as $product)
                @php
                    $isOwner = auth()->check() && auth()->id() == $product->user_id;
                    $canEdit = auth()->check() && auth()->user()->can('update', $product);
                @endphp
                <div class="relative group flex flex-col gap-4 rounded-lg overflow-hidden bg-background-light dark:bg-surface-dark/50 shadow-sm hover:shadow-lg transition-shadow duration-300">
                    @if($canEdit || $isOwner)
                        <a href="{{ route('products.edit', $product) }}" class="absolute z-20 right-3 top-3 inline-flex items-center rounded-full bg-white/90 p-2 shadow hover:bg-white border border-black/5 text-primary">
                            <span class="material-symbols-outlined text-sm">edit</span>
                        </a>
                    @endif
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
        </main>
    </div>

@endsection