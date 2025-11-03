@extends('layouts.app')

@section('title', 'AgriLink - Request Password Reset')

@section('content')
<main class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
  <div class="w-full max-w-md space-y-8">
    <div class="text-center">
      <h1 class="text-3xl font-bold tracking-tight text-black dark:text-white sm:text-4xl">Forgot your password?</h1>
      <p class="mt-4 text-base text-gray-500 dark:text-gray-400">No problem. Enter the email address associated with your account and we'll send you a link to reset your password.</p>
    </div>

    @if (session('status'))
    <div class="rounded-md bg-green-50 p-4">
      <p class="text-sm text-green-700">{{ session('status') }}</p>
    </div>
    @endif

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

    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-6">
      @csrf
      <div class="rounded-lg shadow-sm -space-y-px">
        <div>
          <label class="sr-only" for="email">Email address</label>
          <input id="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="Email address" required type="email" class="appearance-none rounded-lg relative block w-full px-3 py-4 border-2 border-primary/20 bg-background-light dark:bg-background-dark placeholder-gray-500 dark:placeholder-gray-400 text-black dark:text-white focus:outline-none focus:ring-primary focus:border-primary focus:z-10 text-base" />
          @error('email')
          <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
          @enderror
        </div>
      </div>

      <div>
        <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-base font-medium rounded-lg text-black bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">Send Reset Link</button>
      </div>
    </form>

    <div class="text-center">
      <p class="text-base text-gray-500 dark:text-gray-400">Remember your password? <a class="font-medium text-primary hover:text-primary/90" href="{{ route('login') }}">Log in</a></p>
    </div>
  </div>
</main>
@endsection
