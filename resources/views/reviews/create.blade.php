@extends('layouts.app')

@section('title', 'Write a review')

@section('content')
<main class="flex flex-1 justify-center py-8 px-4">
    <div class="flex w-full max-w-6xl flex-col gap-8">
        <div class="flex items-center gap-2 text-sm">
            <a class="text-primary/80 hover:underline" href="{{ route('products.index') }}">Marketplace</a>
            <span class="text-primary/50">/</span>
            <a class="text-primary/80 hover:underline" href="#">{{ optional($order->product->categoryInfo)->name ?? $order->product->category ?? 'Produce' }}</a>
            <span class="text-primary/50">/</span>
            <span class="font-medium">{{ $order->product->name ?? 'Product' }}</span>
        </div>

        <div class="grid grid-cols-1 gap-12 lg:grid-cols-5">
            <div class="lg:col-span-3">
                <div class="grid grid-cols-3 grid-rows-2 gap-4">
                    <div class="col-span-3 row-span-2 rounded-xl overflow-hidden shadow-lg">
                        <div class="w-full h-full bg-center bg-no-repeat bg-cover aspect-[4/3]" style="background-image: url('{{ $order->product->image_path ? asset('storage/' . $order->product->image_path) : asset('images/placeholder.png') }}')"></div>
                    </div>
                    @if($order->product->gallery && is_array($order->product->gallery))
                        @foreach(array_slice($order->product->gallery, 0, 2) as $img)
                            <div class="rounded-xl overflow-hidden shadow-md">
                                <div class="w-full bg-center bg-no-repeat bg-cover aspect-square" style="background-image: url('{{ asset('storage/' . $img) }}')"></div>
                            </div>
                        @endforeach
                    @else
                        <div class="rounded-xl overflow-hidden shadow-md">
                            <div class="w-full bg-center bg-no-repeat bg-cover aspect-square" style="background-image: url('{{ $order->product->image_path ? asset('storage/' . $order->product->image_path) : asset('images/placeholder.png') }}')"></div>
                        </div>
                        <div class="rounded-xl overflow-hidden shadow-md">
                            <div class="w-full bg-center bg-no-repeat bg-cover aspect-square" style="background-image: url('{{ $order->product->image_path ? asset('storage/' . $order->product->image_path) : asset('images/placeholder.png') }}')"></div>
                        </div>
                    @endif
                    <button class="flex items-center justify-center rounded-xl bg-primary/20 text-black hover:bg-primary/30 transition-colors">
                        <span class="material-symbols-outlined">add_photo_alternate</span>
                        <span class="ml-2 text-sm font-medium">Show all</span>
                    </button>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="flex flex-col gap-6">
                    <div>
                        <h1 class="text-4xl font-bold tracking-tight">{{ $order->product->name }}</h1>
                        <p class="mt-2 text-base text-primary/80">{{ Str::limit($order->product->excerpt ?? $order->product->description, 120) }}</p>
                    </div>

                    <div class="border-t border-primary/20 pt-6">
                        <h3 class="text-lg font-bold">Write a review</h3>
                        <form method="POST" action="{{ route('reviews.store') }}" class="mt-4 space-y-4">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}" />

                            <div>
                                <label class="block text-sm font-medium text-primary/80" for="rating">Your rating</label>
                                <select name="rating" id="rating" class="mt-1 w-40 border rounded px-3 py-2">
                                    @for ($r = 5; $r >= 1; $r--)
                                        <option value="{{ $r }}">{{ $r }} star{{ $r > 1 ? 's' : '' }}</option>
                                    @endfor
                                </select>
                                @error('rating') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-primary/80" for="comment">Your review</label>
                                <textarea name="comment" id="comment" rows="4" class="form-textarea mt-1 block w-full rounded-lg border-primary/20 bg-background-light focus:border-primary focus:ring-primary" placeholder="Share your experience...">{{ old('comment') }}</textarea>
                                @error('comment') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="flex justify-end">
                                <a href="{{ route('products.show', $order->product) }}" class="mr-2 px-4 py-2 border rounded">Cancel</a>
                                <button type="submit" class="flex items-center justify-center rounded-lg bg-primary py-2 px-4 text-sm font-bold text-white">Submit Review</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</main>
@endsection
