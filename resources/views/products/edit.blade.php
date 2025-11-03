@extends('layouts.app')

@section('title', 'AgriLink - Edit Product')

@section('content')
<div class="flex flex-col min-h-screen">
    <main class="flex-1 container mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto">
            <div class="mb-8">
                <h2 class="text-3xl font-bold">Edit Product</h2>
                <p class="text-text-light/70 dark:text-text-dark/70 mt-1">Modify the details of your product listing.</p>
            </div>

            @if(session('success'))
                <div class="rounded-md bg-green-50 p-4 mb-4">
                    <div class="text-sm text-green-700">{{ session('success') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-md bg-red-50 p-4 mb-4">
                    <ul class="list-disc list-inside text-sm text-red-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="space-y-6" action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium mb-1" for="name">Product Name</label>
                    <input name="name" value="{{ old('name', $product->name) }}" class="block w-full rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark focus:ring-primary focus:border-primary" id="name" type="text" />
                    @error('name')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1" for="description">Description</label>
                    <textarea name="description" class="block w-full rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark focus:ring-primary focus:border-primary" id="description" rows="4">{{ old('description', $product->description) }}</textarea>
                    @error('description')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-1" for="category">Category</label>
                        <select name="category" id="category" class="form-select block w-full rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark focus:ring-primary focus:border-primary">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (old('category', $product->category) == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1" for="stock_quantity">Quantity (in kg)</label>
                        <input name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" class="block w-full rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark focus:ring-primary focus:border-primary" id="stock_quantity" type="number" />
                        @error('stock_quantity')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-1" for="price_per_unit">Price per kg (LKR)</label>
                        <input name="price_per_unit" value="{{ old('price_per_unit', $product->price_per_unit) }}" class="block w-full rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark focus:ring-primary focus:border-primary" id="price_per_unit" step="0.01" type="number" />
                        @error('price_per_unit')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1" for="unit">Unit</label>
                        <input name="unit" value="{{ old('unit', $product->unit) }}" class="block w-full rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark focus:ring-primary focus:border-primary" id="unit" type="text" />
                        @error('unit')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1" for="location">Location</label>
                    <input name="location" value="{{ old('location', $product->location) }}" class="block w-full rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark focus:ring-primary focus:border-primary" id="location" type="text" />
                    @error('location')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-2">Existing Images</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @if($product->image_path)
                            <div class="relative group">
                                <div class="w-full h-32 rounded-lg bg-cover bg-center" style='background-image: url("{{ asset('storage/' . $product->image_path) }}");'></div>
                                <input type="hidden" name="remove_image" id="remove_image" value="0" />
                                <button type="button" id="remove-image-btn" class="absolute top-1 right-1 bg-black/50 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg fill="currentColor" height="16" viewBox="0 0 256 256" width="16" xmlns="http://www.w3.org/2000/svg"><path d="M208.49,191.51a12,12,0,0,1-17,17L128,145,64.49,208.49a12,12,0,0,1-17-17L111,128,47.51,64.49a12,12,0,0,1,17-17L128,111l63.51-63.52a12,12,0,0,1,17,17L145,128Z"></path></svg>
                                </button>
                            </div>
                        @else
                            <div class="col-span-2 text-center py-6">No images</div>
                        @endif
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-2">Upload New Images</h3>
                    <div class="flex items-center justify-center w-full">
                        <label class="flex flex-col items-center justify-center w-full h-64 border-2 border-border-light dark:border-border-dark border-dashed rounded-lg cursor-pointer bg-background-light dark:bg-subtle-dark/20 hover:bg-subtle-light/50 dark:hover:bg-subtle-dark/40" for="images">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <svg aria-hidden="true" class="w-8 h-8 mb-4 text-text-light/50 dark:text-text-dark/50" fill="none" viewBox="0 0 20 16" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                </svg>
                                <p class="mb-2 text-sm text-text-light/70 dark:text-text-dark/70"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                <p class="text-xs text-text-light/50 dark:text-text-dark/50">SVG, PNG, JPG or GIF (MAX. 800x400px)</p>
                            </div>
                            <input class="hidden" id="images" name="image" type="file" />
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-4 pt-4">
                    <button id="delete-product-btn" type="button" class="px-6 py-2 rounded-lg bg-subtle-light dark:bg-subtle-dark hover:bg-subtle-light/80 dark:hover:bg-subtle-dark/80 text-text-light dark:text-text-dark font-semibold">Delete Product</button>
                    <button class="px-6 py-2 rounded-lg bg-primary text-white font-semibold hover:bg-primary/90" type="submit">Update Product</button>
                </div>
            </form>

            <script>
                document.getElementById('delete-product-btn').addEventListener('click', function () {
                    if (!confirm('Are you sure you want to delete this product? This action cannot be undone.')) return;

                    // Find CSRF token from the existing form
                    var tokenInput = document.querySelector('form input[name="_token"]');
                    var csrf = tokenInput ? tokenInput.value : '';

                    var form = document.createElement('form');
                    form.method = 'POST';
                    form.action = "{{ route('products.destroy', $product) }}";

                    var csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = csrf;
                    form.appendChild(csrfInput);

                    var methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';
                    form.appendChild(methodInput);

                    document.body.appendChild(form);
                    form.submit();
                });

                // Remove image button
                var removeBtn = document.getElementById('remove-image-btn');
                if (removeBtn) {
                    removeBtn.addEventListener('click', function () {
                        if (!confirm('Remove this image from the product?')) return;
                        document.getElementById('remove_image').value = '1';
                        // hide the image preview
                        var preview = this.closest('.group');
                        if (preview) preview.style.display = 'none';
                    });
                }
            </script>
        </div>
    </main>
</div>

@endsection
