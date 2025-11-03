@extends('layouts.admin')

@section('admin-content')
    <header class="mb-6">
        <h1 class="text-2xl font-bold">User profile</h1>
        <p class="text-sm text-black/60 dark:text-white/60">Manage user details and KYC.</p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 bg-background-light dark:bg-background-dark border border-primary/20 dark:border-primary/30 rounded-xl p-6">
            <h3 class="font-semibold">{{ $user->name }}</h3>
            <p class="text-sm text-black/60 dark:text-white/60">{{ $user->email }}</p>
            <p class="mt-4">Role: <strong>{{ ucfirst($user->role) }}</strong></p>
            <p>KYC status: <strong>{{ optional($user->kycDocument)->status ?? $user->kyc_status }}</strong></p>

            <hr class="my-4" />

            <h4 class="font-medium">Change role</h4>
            <form method="POST" action="{{ route('admin.users.change-role', $user) }}" class="flex gap-2 mt-2">
                @csrf
                <select name="role" class="px-3 py-2 rounded border">
                    <option value="farmer" {{ $user->role=='farmer' ? 'selected' : '' }}>Farmer</option>
                    <option value="buyer" {{ $user->role=='buyer' ? 'selected' : '' }}>Buyer</option>
                    <option value="admin" {{ $user->role=='admin' ? 'selected' : '' }}>Admin</option>
                </select>
                <button class="px-3 py-2 bg-primary text-white rounded">Save</button>
            </form>

            <hr class="my-4" />

            <h4 class="font-medium">KYC</h4>
            @if($user->kycDocument)
                <div class="mt-2">
                    <p>Submitted: {{ $user->kycDocument->submitted_at?->format('Y-m-d H:i') }}</p>
                    <p>Status: <strong>{{ $user->kycDocument->status }}</strong></p>
                    <p class="mt-2">Notes: {{ $user->kycDocument->admin_notes ?? '—' }}</p>

                    <form method="POST" action="{{ route('admin.users.kyc', $user) }}" class="mt-4 flex gap-2">
                        @csrf
                        <input type="hidden" name="action" value="approve" />
                        <button class="px-3 py-2 bg-green-600 text-white rounded">Approve</button>
                    </form>

                    <form method="POST" action="{{ route('admin.users.kyc', $user) }}" class="mt-2">
                        @csrf
                        <input type="hidden" name="action" value="reject" />
                        <textarea name="notes" placeholder="Reason for rejection (optional)" class="w-full p-2 border rounded"></textarea>
                        <button class="mt-2 px-3 py-2 bg-red-600 text-white rounded">Reject</button>
                    </form>
                </div>
            @else
                <div class="mt-2 text-black/60 dark:text-white/60">No KYC document submitted.</div>
            @endif
        </div>

        <aside class="bg-background-light dark:bg-background-dark border border-primary/20 dark:border-primary/30 rounded-xl p-6">
            <p class="text-sm">Joined: {{ $user->created_at?->format('Y-m-d') }}</p>
            <p class="text-sm mt-2">Phone: {{ $user->phone ?? '—' }}</p>
            <p class="text-sm mt-2">Address: {{ $user->address ?? '—' }}</p>
        </aside>
    </div>

@endsection
