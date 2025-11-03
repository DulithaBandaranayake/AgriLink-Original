@extends('layouts.app')

@section('title', 'AgriLink - Add New Product')

@section('content')
<div class="flex min-h-screen flex-col">
    <header class="border-b border-primary/20 dark:border-primary/30">
        <div class="container mx-auto flex items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('products.my') }}" class="text-sm text-primary">My Products</a>
            </div>
        </div>
    </header>
    <main class="flex-grow">
        <div class="container mx-auto px-4 py-8 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl">
                <div class="mb-8">
                    <h2 class="text-3xl font-extrabold text-zinc-900 dark:text-zinc-100">Add New Product</h2>
                    <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">Fill in the details below to add a new product to the marketplace.</p>
                </div>

                <form action="{{ route('products.store') }}" class="space-y-6" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Flash messages and validation summary --}}
                    @if(session('success'))
                        <div class="rounded-md bg-green-50 p-4">
                            <div class="text-sm text-green-700">{{ session('success') }}</div>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="rounded-md bg-red-50 p-4">
                            <ul class="list-disc list-inside text-sm text-red-700">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300" for="name">Product Name</label>
                        <div class="mt-1">
                            <input value="{{ old('name') }}" class="block w-full rounded-lg border-primary/30 bg-background-light p-3 text-zinc-900 placeholder-zinc-400 focus:border-primary focus:ring-primary dark:border-primary/50 dark:bg-background-dark dark:text-zinc-100 dark:placeholder-zinc-500" id="name" name="name" placeholder="e.g., Organic Gala Apples" type="text" required />
                            @error('name')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300" for="description">Description</label>
                        <div class="mt-1">
                            <textarea class="block w-full rounded-lg border-primary/30 bg-background-light p-3 text-zinc-900 placeholder-zinc-400 focus:border-primary focus:ring-primary dark:border-primary/50 dark:bg-background-dark dark:text-zinc-100 dark:placeholder-zinc-500" id="description" name="description" placeholder="Describe the quality, origin, and characteristics of your product." rows="4" required>{{ old('description') }}</textarea>
                            @error('description')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300" for="category">Category</label>
                            <select class="form-select mt-1 block w-full appearance-none rounded-lg border-primary/30 bg-background-light p-3 text-zinc-900 focus:border-primary focus:outline-none focus:ring-primary dark:border-primary/50 dark:bg-background-dark dark:text-zinc-100" id="category" name="category" required>
                                <option value="">Select a category</option>
                                @foreach(App\Models\ProductCategory::all() as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300" for="stock_quantity">Quantity (in kg)</label>
                            <div class="mt-1">
                                <input value="{{ old('stock_quantity') }}" class="block w-full rounded-lg border-primary/30 bg-background-light p-3 text-zinc-900 placeholder-zinc-400 focus:border-primary focus:ring-primary dark:border-primary/50 dark:bg-background-dark dark:text-zinc-100 dark:placeholder-zinc-500" id="stock_quantity" name="stock_quantity" placeholder="e.g., 500" type="number" required />
                                @error('stock_quantity')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300" for="price_per_unit">Price (per kg)</label>
                            <div class="relative mt-1 rounded-lg shadow-sm">
                                <input value="{{ old('price_per_unit') }}" class="block w-full rounded-lg border-primary/30 bg-background-light p-3 pr-12 text-zinc-900 placeholder-zinc-400 focus:border-primary focus:ring-primary dark:border-primary/50 dark:bg-background-dark dark:text-zinc-100 dark:placeholder-zinc-500" id="price_per_unit" name="price_per_unit" placeholder="0.00" type="number" step="0.01" required />
                                @error('price_per_unit')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                    <span class="text-zinc-500 sm:text-sm" id="price-currency">LKR</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300" for="unit">Unit</label>
                            <div class="mt-1">
                                <input value="{{ old('unit') }}" class="block w-full rounded-lg border-primary/30 bg-background-light p-3 text-zinc-900 placeholder-zinc-400 focus:border-primary focus:ring-primary dark:border-primary/50 dark:bg-background-dark dark:text-zinc-100 dark:placeholder-zinc-500" id="unit" name="unit" placeholder="e.g., kg, bag" type="text" required />
                                @error('unit')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300" for="location">Location</label>
                        <div class="mt-1">
                            <input value="{{ old('location') }}" class="block w-full rounded-lg border-primary/30 bg-background-light p-3 text-zinc-900 placeholder-zinc-400 focus:border-primary focus:ring-primary dark:border-primary/50 dark:bg-background-dark dark:text-zinc-100 dark:placeholder-zinc-500" id="location" name="location" placeholder="e.g., Colombo, Galle" type="text" required />
                            @error('location')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Product Images</label>
                        <div class="mt-2 flex justify-center rounded-xl border-2 border-dashed border-primary/30 px-6 pb-6 pt-5 dark:border-primary/50">
                            <div class="text-center">
                                <span class="material-symbols-outlined text-5xl text-zinc-400 dark:text-zinc-600"> cloud_upload </span>
                                <div class="mt-4 flex text-sm leading-6 text-zinc-600 dark:text-zinc-400">
                                    <label class="relative cursor-pointer rounded-md bg-background-light font-semibold text-primary focus-within:outline-none focus-within:ring-2 focus-within:ring-primary focus-within:ring-offset-2 hover:text-primary/80 dark:bg-background-dark" for="image">
                                        <span>Upload files</span>
                                        <input class="sr-only" id="image" name="image" type="file" accept="image/*" />
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs leading-5 text-zinc-500 dark:text-zinc-500">PNG, JPG up to 10MB</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button class="w-full rounded-lg bg-primary px-6 py-3 text-base font-semibold text-white shadow-sm hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary sm:w-auto" type="submit">
                          Add Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

@endsection
