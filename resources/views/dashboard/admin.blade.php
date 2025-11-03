@extends('layouts.admin')

@section('admin-content')
    <header class="mb-8">
        <h1 class="text-3xl font-bold">Admin Dashboard</h1>
    </header>

    <section class="mb-8">
        <h2 class="text-2xl font-bold mb-4">Overview</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-background-light dark:bg-background-dark border border-primary/20 dark:border-primary/30 rounded-xl p-6">
                <p class="text-base font-medium text-black/60 dark:text-white/60">Total Users</p>
                <p class="text-3xl font-bold mt-2">{{ number_format($stats['total_users'] ?? 0) }}</p>
            </div>
            <div class="bg-background-light dark:bg-background-dark border border-primary/20 dark:border-primary/30 rounded-xl p-6">
                <p class="text-base font-medium text-black/60 dark:text-white/60">Pending KYC</p>
                <p class="text-3xl font-bold mt-2">{{ number_format($stats['pending_kyc'] ?? 0) }}</p>
            </div>
            <div class="bg-background-light dark:bg-background-dark border border-primary/20 dark:border-primary/30 rounded-xl p-6">
                <p class="text-base font-medium text-black/60 dark:text-white/60">Total Products</p>
                <p class="text-3xl font-bold mt-2">{{ number_format($stats['total_products'] ?? 0) }}</p>
            </div>
        </div>
    </section>

    <section class="mb-8">
        <h2 class="text-2xl font-bold mb-4">Recent Users</h2>
        <div class="overflow-x-auto bg-background-light dark:bg-background-dark border border-primary/20 dark:border-primary/30 rounded-xl">
            <table class="w-full text-left">
                <thead class="border-b border-primary/20 dark:border-primary/30">
                    <tr>
                        <th class="p-4 font-medium">Name</th>
                        <th class="p-4 font-medium">Email</th>
                        <th class="p-4 font-medium">Role</th>
                        <th class="p-4 font-medium">KYC</th>
                        <th class="p-4 font-medium">Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentUsers as $user)
                        <tr class="border-b border-primary/20 dark:border-primary/30 last:border-b-0">
                            <td class="p-4">{{ $user->name }}</td>
                            <td class="p-4">{{ $user->email }}</td>
                            <td class="p-4 text-primary">{{ ucfirst($user->role ?? 'user') }}</td>
                            <td class="p-4">{{ optional($user->kycDocument)->status ?? ($user->hasVerifiedKyc() ? 'verified' : 'n/a') }}</td>
                            <td class="p-4">{{ $user->created_at ? $user->created_at->format('Y-m-d') : '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section>
        <h2 class="text-2xl font-bold mb-4">Pending KYC Documents</h2>
        <div class="grid grid-cols-1 gap-4">
            @forelse($pendingKyc as $doc)
                <div class="bg-background-light dark:bg-background-dark border border-primary/20 dark:border-primary/30 rounded-xl p-4 flex justify-between items-center">
                    <div>
                        <div class="font-medium">{{ $doc->user->name ?? 'Unknown user' }} <span class="text-xs text-black/60 dark:text-white/60">({{ $doc->user->email ?? '—' }})</span></div>
                        <div class="text-sm text-black/60 dark:text-white/60">Submitted: {{ $doc->created_at ? $doc->created_at->format('Y-m-d') : '—' }}</div>
                    </div>
                    <div class="flex gap-2">
                        <form method="POST" action="#">
                            @csrf
                            <button class="px-3 py-1 rounded bg-primary text-white">Review</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-black/60 dark:text-white/60">No pending KYC documents.</div>
            @endforelse
        </div>
    </section>

@endsection
