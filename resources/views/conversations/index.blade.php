@extends('layouts.app')

@section('title', 'Conversations - AgriLink')

@section('content')
<main class="flex-1 px-4 sm:px-6 lg:px-8 py-8">
  <div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-3xl font-bold">Conversations</h1>
      <p class="text-sm text-text-secondary-light">Chats and negotiations involving your products or purchases</p>
    </div>

    <div class="bg-white dark:bg-background-dark rounded-lg shadow p-4">
      @forelse($conversations as $order)
        <div class="flex items-center justify-between gap-4 p-3 border-b last:border-b-0">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-gray-100 dark:bg-gray-700"></div>
            <div>
              <div class="font-semibold">Order #AG{{ $order->id }} — {{ $order->product->name ?? 'Product' }}</div>
              <div class="text-sm text-text-secondary-light">{{ $order->quantity }} {{ $order->product->unit ?? '' }} — Last updated {{ $order->updated_at->diffForHumans() }}</div>
            </div>
          </div>
          <div class="flex items-center gap-2">
            @if(auth()->id() === $order->product->user_id)
              <a href="{{ route('orders.negotiation', $order) }}" class="px-3 py-1 bg-primary text-white rounded">Open Negotiation</a>
            @elseif(auth()->id() === $order->buyer_id)
              <a href="{{ route('orders.negotiation.buyer', $order) }}" class="px-3 py-1 bg-primary text-white rounded">Open Negotiation</a>
            @else
              <a href="{{ route('orders.show', $order) }}" class="px-3 py-1 border rounded">View Order</a>
            @endif
          </div>
        </div>
      @empty
        <div class="p-6 text-center text-text-secondary-light">
          No conversations found.
        </div>
      @endforelse

      <div class="mt-4">
        {{ $conversations->links() }}
      </div>
    </div>
  </div>
</main>
@endsection
