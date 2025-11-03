@extends('layouts.app')

@section('title', 'Farmer Notifications - AgriLink')

@section('content')
<main class="flex-1 px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
            <h1 class="text-3xl font-black tracking-tight">Your Notifications</h1>
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="flex min-w-[84px] items-center justify-center rounded-lg h-10 px-4 bg-primary/20 text-primary text-sm font-bold hover:bg-primary/30">Mark All as Read</button>
            </form>
        </div>

        <div class="flex flex-col gap-4">
            @forelse($notifications as $notification)
                @php
                    // Use the project's Notification model fields (title/message/type)
                    $title = $notification->title ?? class_basename($notification->type ?? 'Notification');
                    $message = $notification->message ?? '';
                    $subtitle = $notification->type ?? 'Notification';
                @endphp

                <div class="relative flex items-center gap-4 bg-white p-4 rounded-lg border-l-4 border-primary shadow-sm hover:shadow-md transition-shadow duration-300">
                    <div class="flex items-center justify-center rounded-full bg-primary/20 shrink-0 h-12 w-12">
                        <span class="material-symbols-outlined text-primary">notifications</span>
                    </div>
                    <div class="flex-grow">
                        <p class="font-bold">{{ $title }}</p>
                        <p class="text-sm text-text-secondary-light">{{ $message }} &middot; {{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            <button type="submit" class="text-sm font-medium text-primary hover:underline">Mark as Read</button>
                        </form>
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            <button type="submit" class="text-sm font-medium text-text-secondary-light hover:text-text-light">Dismiss</button>
                        </form>
                    </div>
                </div>

            @empty
                <div class="text-center py-12">
                    <span class="material-symbols-outlined text-6xl text-gray-400">notifications_off</span>
                    <h3 class="mt-4 text-xl font-semibold">All caught up!</h3>
                    <p class="mt-1 text-text-secondary-light">You have no new notifications.</p>
                </div>
            @endforelse
        </div>
    </div>
</main>
@endsection
