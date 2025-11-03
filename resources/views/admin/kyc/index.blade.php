@extends('layouts.admin')

@section('admin-content')
    <header class="mb-6">
        <h1 class="text-2xl font-bold">KYC Submissions</h1>
        <p class="text-sm text-black/60 dark:text-white/60">Review submitted documents and manage verification status.</p>
    </header>

    <div class="mb-4">
        <form method="GET" action="{{ route('admin.kyc.index') }}" class="flex gap-2">
            <input name="q" value="{{ $q ?? '' }}" placeholder="Search farmer name" class="px-3 py-2 rounded border" />
            <button class="px-3 py-2 bg-primary text-white rounded">Search</button>
        </form>
    </div>

    <div class="bg-background-light dark:bg-background-dark border border-primary/20 dark:border-primary/30 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="border-b border-primary/20 dark:border-primary/30">
                    <tr>
                        <th class="p-4">Farmer</th>
                        <th class="p-4">Submitted</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kycs as $kyc)
                        <tr class="border-b last:border-b-0">
                            <td class="p-4">{{ $kyc->user?->name ?? '—' }} <div class="text-xs text-black/60 dark:text-white/60">{{ $kyc->user?->email }}</div></td>
                            <td class="p-4">{{ $kyc->submitted_at?->format('Y-m-d') }}</td>
                            <td class="p-4">{{ ucfirst($kyc->status) }}</td>
                            <td class="p-4"><a href="{{ route('admin.kyc.show', $kyc) }}" class="text-primary font-medium">Review</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $kycs->links() }}</div>

@endsection
