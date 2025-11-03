@extends('layouts.admin')

@section('admin-content')
    <header class="mb-6">
        <h1 class="text-2xl font-bold">User Management</h1>
        <p class="text-sm text-black/60 dark:text-white/60">Search, review and manage users.</p>
    </header>

    <div class="mb-4 flex gap-2 items-center">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
            <input name="q" value="{{ $q ?? '' }}" placeholder="Search name or email" class="px-3 py-2 rounded border" />
            <select name="role" class="px-3 py-2 rounded border">
                <option value="">All roles</option>
                <option value="farmer" {{ (isset($role) && $role=='farmer') ? 'selected' : '' }}>Farmer</option>
                <option value="buyer" {{ (isset($role) && $role=='buyer') ? 'selected' : '' }}>Buyer</option>
                <option value="admin" {{ (isset($role) && $role=='admin') ? 'selected' : '' }}>Admin</option>
            </select>
            <button class="px-3 py-2 bg-primary text-white rounded">Filter</button>
        </form>
    </div>

    <div class="bg-background-light dark:bg-background-dark border border-primary/20 dark:border-primary/30 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="border-b border-primary/20 dark:border-primary/30">
                    <tr>
                        <th class="p-4">Name</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Role</th>
                        <th class="p-4">KYC</th>
                        <th class="p-4">Joined</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr class="border-b last:border-b-0">
                            <td class="p-4">{{ $user->name }}</td>
                            <td class="p-4">{{ $user->email }}</td>
                            <td class="p-4">{{ ucfirst($user->role) }}</td>
                            <td class="p-4">{{ optional($user->kycDocument)->status ?? $user->kyc_status }}</td>
                            <td class="p-4">{{ $user->created_at?->format('Y-m-d') }}</td>
                            <td class="p-4">
                                <a href="{{ route('admin.users.show', $user) }}" class="text-primary font-medium">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>

@endsection
