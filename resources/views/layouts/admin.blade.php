@extends('layouts.app')

@section('title', 'Admin Dashboard - AgriLink')

@section('content')
    <div class="flex min-h-screen">
        @include('layouts.sidebar')

        <main class="flex-1 p-8">
            @yield('admin-content')
        </main>
    </div>
@endsection
