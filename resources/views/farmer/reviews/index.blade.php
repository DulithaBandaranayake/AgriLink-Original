@extends('layouts.app')

@section('title', 'My Product Reviews')

@section('content')
<div class="container mx-auto p-6">
    @include('dashboard.sidebar')
    <main class="ml-0 lg:ml-72">
        <div class="max-w-5xl mx-auto">
            <h1 class="text-4xl font-black text-primary mb-6">My Reviews</h1>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-background-dark p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-bold text-primary mb-4">Your Average Rating</h2>
                        @php
                            $avg = round($reviews->avg('rating') ?: 0, 1);
                            $count = $reviews->total();
                        @endphp
                        <div class="flex items-center gap-4">
                            <p class="text-5xl font-black text-primary">{{ $avg }}</p>
                            <div class="flex flex-col">
                                <div class="flex text-accent">
                                    @for ($i = 0; $i < 5; $i++)
                                        <span class="material-symbols-outlined">star</span>
                                    @endfor
                                </div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Based on {{ $count }} reviews</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-background-dark p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 mt-6">
                        <h2 class="text-lg font-bold text-primary mb-4">Sort & Filter</h2>
                        <p class="text-sm text-gray-500">Use controls on the right in future iterations.</p>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <div class="space-y-6">
                        @foreach($reviews as $review)
                        <div class="bg-white dark:bg-background-dark p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                            <div class="flex items-start gap-4">
                                <img class="w-12 h-12 rounded-full" src="{{ $review->order->buyer->profile_photo_url ?? asset('images/default-avatar.png') }}" alt="{{ $review->order->buyer->name ?? 'Buyer' }}" />
                                <div class="flex-1">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <a href="{{ route('products.show', $review->order->product->id) }}" class="font-bold text-text-light dark:text-text-dark hover:underline">{{ $review->order->product->name }}</a>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $review->order->buyer->name ?? 'Buyer' }} • {{ $review->created_at->diffForHumans() }}</p>
                                        </div>
                                        <div class="text-right">
                                            <div class="flex text-accent justify-end">
                                                @for ($i=0; $i < $review->rating; $i++)
                                                    <span class="material-symbols-outlined">star</span>
                                                @endfor
                                                @for ($i=$review->rating; $i < 5; $i++)
                                                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 0;">star</span>
                                                @endfor
                                            </div>
                                            <p class="text-sm text-gray-500">{{ $review->rating }} / 5</p>
                                        </div>
                                    </div>

                                    <p class="text-gray-700 dark:text-gray-300 mt-2">{{ $review->comment }}</p>

                                    @if($review->seller_response)
                                        <div class="mt-4 p-3 bg-gray-50 dark:bg-gray-800 rounded">
                                            <p class="text-sm font-semibold">Your response</p>
                                            <p class="text-sm text-gray-700 dark:text-gray-300 mt-2">{{ $review->seller_response }}</p>
                                            <p class="text-xs text-gray-400 mt-1">Responded {{ $review->seller_responded_at->diffForHumans() }}</p>
                                        </div>
                                    @else
                                        <div class="mt-4">
                                            <form method="POST" action="{{ route('reviews.respond', $review) }}">
                                                @csrf
                                                <textarea name="seller_response" rows="3" class="w-full p-2 border border-gray-300 dark:border-gray-700 rounded-md bg-background-light dark:bg-gray-800 text-text-light dark:text-text-dark" placeholder="Write your response to the buyer..." required></textarea>
                                                <div class="flex justify-end mt-2">
                                                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md">Post Response</button>
                                                </div>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach

                        <div class="mt-6">
                            {{ $reviews->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
