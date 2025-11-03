@extends('layouts.app')

@section('title', 'AgriLink - Password Reset')

@section('content')

    <main class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md space-y-8">
            <div
                class="bg-card-light dark:bg-card-dark p-8 shadow-lg rounded-xl border border-border-light dark:border-border-dark">
                <div class="text-center">
                    <h1 class="text-3xl font-bold text-foreground-light dark:text-foreground-dark">Set a New Password</h1>
                    <p class="mt-2 text-muted-light dark:text-muted-dark">Your new password must be secure and memorable.
                    </p>
                </div>
                <form method="POST" action="{{ route('password.update') }}" class="mt-8 space-y-6">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token ?? request()->route('token') }}">

                    @if ($errors->any())
                    <div class="mb-4 rounded-md bg-red-50 p-4">
                        <p class="font-medium text-red-800">There were some problems with your input:</p>
                        <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <div class="rounded-lg shadow-sm -space-y-px">
                        <div>
                            <label class="sr-only" for="email">Email</label>
                            <input id="email" name="email" value="{{ old('email', $email ?? '') }}" type="email" required placeholder="Email" class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-border-light dark:border-border-dark placeholder-muted-light dark:placeholder-muted-dark bg-input-light dark:bg-input-dark focus:outline-none focus:ring-primary focus:border-primary focus:z-10 sm:text-sm" />
                            @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-4">
                            <label class="sr-only" for="password">New Password</label>
                            <div class="relative">
                                <input id="password" name="password" type="password" required placeholder="New Password" class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-border-light dark:border-border-dark placeholder-muted-light dark:placeholder-muted-dark bg-input-light dark:bg-input-dark focus:outline-none focus:ring-primary focus:border-primary focus:z-10 sm:text-sm" />
                                @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-muted-light dark:text-muted-dark"><span class="material-symbols-outlined">lock</span></span>
                            </div>
                        </div>

                        <div class="pt-4">
                            <label class="sr-only" for="password-confirmation">Confirm New Password</label>
                            <div class="relative">
                                <input id="password-confirmation" name="password_confirmation" type="password" required placeholder="Confirm New Password" class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-border-light dark:border-border-dark placeholder-muted-light dark:placeholder-muted-dark bg-input-light dark:bg-input-dark focus:outline-none focus:ring-primary focus:border-primary focus:z-10 sm:text-sm" />
                                <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-muted-light dark:text-muted-dark"><span class="material-symbols-outlined">lock</span></span>
                            </div>
                        </div>
                    </div>
                    <div
                        class="text-sm text-muted-light dark:text-muted-dark bg-background-light dark:bg-background-dark p-3 rounded-lg">
                        <p class="font-medium">Password requirements:</p>
                        <ul class="list-disc list-inside mt-1">
                            <li>At least 8 characters long</li>
                            <li>A mix of letters, numbers, and symbols</li>
                        </ul>
                    </div>
                    <div>
                        <button
                            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-lg text-background-dark bg-primary hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-opacity"
                            type="submit">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

@endsection