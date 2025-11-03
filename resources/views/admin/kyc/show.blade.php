@extends('layouts.admin')

@section('admin-content')
    <header class="mb-6">
        <h1 class="text-2xl font-bold">Review KYC</h1>
        <p class="text-sm text-black/60 dark:text-white/60">Review submitted documents for {{ $kyc->user?->name ?? 'user' }}.</p>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-background-dark/50 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-6 border-b flex justify-between items-center">
                    <h3 class="text-lg font-semibold">Submitted Documents</h3>
                </div>
                <div class="p-6 space-y-4">
                    @if($kyc->id_document_path)
                        <div class="flex items-center justify-between p-3 rounded-lg border bg-gray-50 dark:bg-gray-700/30">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-gray-500">description</span>
                                <a href="{{ asset('storage/'.$kyc->id_document_path) }}" target="_blank" class="font-medium">ID document</a>
                            </div>
                            <a href="{{ asset('storage/'.$kyc->id_document_path) }}" target="_blank" class="text-primary"><span class="material-symbols-outlined">visibility</span></a>
                        </div>
                    @endif

                    @if($kyc->kyc_document_path)
                        <div class="flex items-center justify-between p-3 rounded-lg border bg-gray-50 dark:bg-gray-700/30">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-gray-500">description</span>
                                <a href="{{ asset('storage/'.$kyc->kyc_document_path) }}" target="_blank" class="font-medium">KYC document</a>
                            </div>
                            <a href="{{ asset('storage/'.$kyc->kyc_document_path) }}" target="_blank" class="text-primary"><span class="material-symbols-outlined">visibility</span></a>
                        </div>
                    @endif

                    @if($kyc->proof_of_address_path)
                        <div class="flex items-center justify-between p-3 rounded-lg border bg-gray-50 dark:bg-gray-700/30">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-gray-500">description</span>
                                <a href="{{ asset('storage/'.$kyc->proof_of_address_path) }}" target="_blank" class="font-medium">Proof of address</a>
                            </div>
                            <a href="{{ asset('storage/'.$kyc->proof_of_address_path) }}" target="_blank" class="text-primary"><span class="material-symbols-outlined">visibility</span></a>
                        </div>
                    @endif

                    @if($kyc->farm_ownership_path)
                        <div class="flex items-center justify-between p-3 rounded-lg border bg-gray-50 dark:bg-gray-700/30">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-gray-500">description</span>
                                <a href="{{ asset('storage/'.$kyc->farm_ownership_path) }}" target="_blank" class="font-medium">Farm ownership proof</a>
                            </div>
                            <a href="{{ asset('storage/'.$kyc->farm_ownership_path) }}" target="_blank" class="text-primary"><span class="material-symbols-outlined">visibility</span></a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-background-dark/50 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 sticky top-8">
                <h3 class="text-lg font-semibold mb-4">Review</h3>
                <p class="text-sm text-black/60 dark:text-white/60 mb-4">Status: <strong>{{ ucfirst($kyc->status) }}</strong></p>

                <form method="POST" action="{{ route('admin.kyc.update', $kyc) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-sm font-medium mb-1">Decision</label>
                        <select name="action" class="w-full rounded border px-3 py-2">
                            <option value="approve">Approve</option>
                            <option value="reject">Reject</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium mb-1">Comments (optional)</label>
                        <textarea name="notes" rows="4" class="w-full rounded border px-3 py-2" placeholder="Add review notes or rejection reason">{{ old('notes', $kyc->admin_notes) }}</textarea>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.kyc.index') }}" class="px-4 py-2 rounded bg-gray-200">Back</a>
                        <button type="submit" class="px-4 py-2 rounded bg-primary text-white">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
