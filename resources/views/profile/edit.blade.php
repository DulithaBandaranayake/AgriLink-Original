@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="flex min-h-screen">
    @if(isset($user) && (method_exists($user, 'hasRole') ? $user->hasRole('farmer') : (isset($user->role) && $user->role === 'farmer')))
        @include('dashboard.sidebar')
    @elseif(isset($user) && (method_exists($user, 'hasRole') ? $user->hasRole('buyer') : (isset($user->role) && $user->role === 'buyer')))
        @include('dashboard.partials.buyer-sidebar')
    @elseif(isset($user) && (method_exists($user, 'hasRole') ? $user->hasRole('admin') : (isset($user->role) && $user->role === 'admin')))
        @include('layouts.sidebar')
    @else
        @include('dashboard.sidebar')
    @endif
    <main class="flex-1 px-6 lg:px-8 py-8">
        <div class="mx-auto max-w-3xl">
            <h1 class="text-3xl font-bold mb-4">Edit Profile</h1>

            @if(session('success'))
                <div class="mb-4 rounded-lg bg-primary/10 p-4 text-primary">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Full name</label>
                        <input name="name" value="{{ old('name', $user->name) }}" class="mt-1 block w-full rounded-lg border-primary/30 bg-background-light dark:bg-background-dark px-3 py-2" />
                        @error('name')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Phone</label>
                        <input name="phone" value="{{ old('phone', $user->phone) }}" class="mt-1 block w-full rounded-lg border-primary/30 bg-background-light dark:bg-background-dark px-3 py-2" />
                        @error('phone')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Address</label>
                        <textarea name="address" class="mt-1 block w-full rounded-lg border-primary/30 bg-background-light dark:bg-background-dark px-3 py-2">{{ old('address', $user->address) }}</textarea>
                        @error('address')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Language</label>
                        <select name="language_preference" class="mt-1 block w-full rounded-lg border-primary/30 bg-background-light dark:bg-background-dark px-3 py-2">
                            <option value="en" {{ old('language_preference', $user->language_preference) === 'en' ? 'selected' : '' }}>English</option>
                            <option value="si" {{ old('language_preference', $user->language_preference) === 'si' ? 'selected' : '' }}>Sinhala</option>
                            <option value="ta" {{ old('language_preference', $user->language_preference) === 'ta' ? 'selected' : '' }}>Tamil</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Profile Photo</label>
                        <div class="mt-2 flex items-center gap-4">
                            <img src="{{ $user->profile_photo_url }}" class="w-16 h-16 rounded-full object-cover" alt="avatar">
                            <input type="file" name="profile_photo" accept="image/*">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="rounded-lg bg-primary px-6 py-2.5 text-sm font-semibold text-white">Save changes</button>
                    </div>
                </div>
            </form>

            <div class="mt-6 border-t pt-6">
                <form id="delete-account-form" method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('DELETE')
                    <p class="text-sm text-subtle-light mb-3">Deleting your account will remove all your data. This action cannot be undone.</p>
                    <button id="delete-account-btn" type="submit" class="rounded-lg bg-red-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-red-700">Delete account</button>
                </form>
            </div>
        </div>
    </main>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('delete-account-form');
    if (!form) return;
    form.addEventListener('submit', function(e) {
        const ok = confirm('Are you sure you want to delete your account? This action cannot be undone.');
        if (!ok) e.preventDefault();
    });
});
</script>
@endpush
