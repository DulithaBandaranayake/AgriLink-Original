@extends('layouts.app')

@section('title', 'AgriLink - Login')

@section('content')
<main class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-background-light dark:bg-background-dark p-10 rounded-xl border border-border-light dark:border-border-dark">
        <div>
            <h2 class="mt-6 text-center text-3xl font-bold text-content-light dark:text-content-dark">Welcome back</h2>
            <p class="mt-2 text-center text-sm text-subtle-light dark:text-subtle-dark">Sign in to your AgriLink account</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-6">
            @csrf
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

            <input name="remember" type="hidden" value="true" />

            <div class="rounded-lg shadow-sm -space-y-px">
                <div>
                    <label class="sr-only" for="email">Email or Username</label>
                    <input id="email" name="email" value="{{ old('email') }}" placeholder="Email or Username" required type="text" class="appearance-none rounded-t-lg relative block w-full px-4 py-3 border border-border-light dark:border-border-dark placeholder-subtle-light dark:placeholder-subtle-dark text-content-light dark:text-content-dark bg-background-light dark:bg-background-dark focus:outline-none focus:ring-primary focus:border-primary focus:z-10 sm:text-sm" />
                    @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="sr-only" for="password">Password</label>
                    <input id="password" name="password" autocomplete="current-password" placeholder="Password" required type="password" class="appearance-none rounded-b-lg relative block w-full px-4 py-3 border border-border-light dark:border-border-dark placeholder-subtle-light dark:placeholder-subtle-dark text-content-light dark:text-content-dark bg-background-light dark:bg-background-dark focus:outline-none focus:ring-primary focus:border-primary focus:z-10 sm:text-sm" />
                    @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" {{ old('remember') ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-primary bg-background-light dark:bg-background-dark border-border-light dark:border-border-dark rounded focus:ring-primary" />
                    <label class="ml-2 block text-sm text-content-light dark:text-content-dark" for="remember">Remember me</label>
                </div>

                <div class="text-sm">
                    <a class="font-medium text-primary hover:text-opacity-80" href="{{ route('password.request') }}">Forgot your password?</a>
                </div>
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-lg text-white bg-primary hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary focus:ring-offset-background-light dark:focus:ring-offset-background-dark">Sign in</button>
            </div>
        </form>

        <div class="text-center text-sm text-subtle-light dark:text-subtle-dark">Don't have an account? <a class="font-medium text-primary hover:text-opacity-80" href="{{ route('register') }}">Register now</a></div>
    </div>
</main>
@endsection