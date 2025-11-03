@extends('layouts.app')

@section('title', 'Order #' . $order->id . ' — Order Processing')

@section('content')
    <div class="relative flex min-h-screen w-full">
        @include('dashboard.sidebar')
        <main class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-wrap justify-between gap-3 items-center mb-8">
                    <div>
                        <p class="text-[#111b0d] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">
                            Order #AGL-{{ $order->id }}</p>
                        <p class="text-[#5e9a4c] dark:text-gray-400 text-base font-normal leading-normal">Placed on
                            {{ $order->created_at->format('d/m/Y') }} by {{ $order->buyer->name ?? 'Buyer' }}</p>
                    </div>
                    <a href="{{ route('orders.negotiation', $order) }}"
                        class="flex items-center gap-2 px-4 py-2 bg-[#f0ad4e]/20 dark:bg-[#f0ad4e]/30 text-[#f0ad4e] rounded-lg">
                        <span class="material-symbols-outlined">chat</span>
                        <span>Open negotiation</span>
                    </a>
                </div>

                <div class="mb-8">
                    <div class="flex gap-6 justify-between items-center mb-2">
                        <p class="text-[#111b0d] dark:text-white text-base font-medium leading-normal">Order Progress</p>
                        <p class="text-[#111b0d] dark:text-white text-sm font-normal leading-normal">
                            {{ intval(($order->status === 'delivered') ? 100 : ($order->status === 'shipped' ? 75 : ($order->status === 'confirmed' ? 50 : 25))) }}%
                        </p>
                    </div>
                    <div class="rounded bg-[#d5e7cf] dark:bg-gray-700 h-2">
                        <div class="h-2 rounded bg-primary"
                            style="width: {{ intval(($order->status === 'delivered') ? 100 : ($order->status === 'shipped' ? 75 : ($order->status === 'confirmed' ? 50 : 25))) }}%;">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-1">
                        <div class="bg-[#f9fcf8] dark:bg-background-dark p-6 rounded-xl shadow-[0_0_4px_rgba(0,0,0,0.1)]">
                            <h3 class="text-lg font-bold text-[#111b0d] dark:text-white mb-4">Order Timeline</h3>
                            <div class="grid grid-cols-[auto_1fr] gap-x-4">
                                <div class="flex flex-col items-center gap-1 pt-2">
                                    <span class="material-symbols-outlined text-primary">check_circle</span>
                                    <div class="w-[2px] bg-primary h-12"></div>
                                </div>
                                <div class="flex flex-col pb-6">
                                    <p class="text-[#111b0d] dark:text-white text-base font-medium leading-normal">Confirm
                                        Availability</p>
                                    <p class="text-[#5e9a4c] dark:text-gray-400 text-sm font-normal leading-normal">
                                        Completed on
                                        {{ optional($order->confirmed_at ?? $order->created_at)->format('d/m/Y') }}</p>
                                </div>
                                <div class="flex flex-col items-center gap-1">
                                    <div class="w-[2px] bg-primary h-2"></div>
                                    <span class="material-symbols-outlined text-primary animate-pulse">pending</span>
                                    <div class="w-[2px] bg-[#d5e7cf] dark:bg-gray-700 h-12 grow"></div>
                                </div>
                                <div class="flex flex-col pb-6">
                                    <p class="text-[#111b0d] dark:text-white text-base font-medium leading-normal">Prepare
                                        Shipment</p>
                                    <p class="text-[#5e9a4c] dark:text-gray-400 text-sm font-normal leading-normal">
                                        {{ $order->shipped_at ? 'Shipped on ' . $order->shipped_at->format('d/m/Y') : 'Due on ' . $order->created_at->addDays(1)->format('d/m/Y') }}
                                    </p>
                                </div>
                                <div class="flex flex-col items-center gap-1">
                                    <div class="w-[2px] bg-[#d5e7cf] dark:bg-gray-700 h-2"></div>
                                    <span
                                        class="material-symbols-outlined text-gray-400 dark:text-gray-600">local_shipping</span>
                                    <div class="w-[2px] bg-[#d5e7cf] dark:bg-gray-700 h-12 grow"></div>
                                </div>
                                <div class="flex flex-col pb-6">
                                    <p class="text-[#111b0d] dark:text-gray-400 text-base font-medium leading-normal">Mark
                                        as Shipped</p>
                                    <p class="text-[#5e9a4c] dark:text-gray-500 text-sm font-normal leading-normal">
                                        {{ $order->shipped_at ? 'Shipped on ' . $order->shipped_at->format('d/m/Y H:i') : 'Awaiting' }}
                                    </p>
                                </div>
                                <div class="flex flex-col items-center gap-1">
                                    <div class="w-[2px] bg-[#d5e7cf] dark:bg-gray-700 h-2"></div>
                                    <span
                                        class="material-symbols-outlined text-gray-400 dark:text-gray-600">inventory</span>
                                </div>
                                <div>
                                    <p class="text-[#111b0d] dark:text-gray-400 text-base font-medium leading-normal">
                                        Confirm Delivery</p>
                                    <p class="text-[#5e9a4c] dark:text-gray-500 text-sm font-normal leading-normal">
                                        {{ $order->delivered_at ? 'Delivered on ' . $order->delivered_at->format('d/m/Y H:i') : 'Awaiting' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="lg:col-span-2">
                        <div
                            class="p-6 @container bg-[#f9fcf8] dark:bg-background-dark rounded-xl shadow-[0_0_4px_rgba(0,0,0,0.1)]">
                            <div class="flex flex-col items-stretch justify-start">
                                <div class="flex w-full min-w-72 grow flex-col items-stretch justify-center gap-4">
                                    <div>
                                        <p class="text-[#5e9a4c] dark:text-gray-400 text-sm font-normal leading-normal">Step
                                            2 of 4</p>
                                        <p
                                            class="text-[#111b0d] dark:text-white text-2xl font-bold leading-tight tracking-[-0.015em]">
                                            Prepare Shipment</p>
                                    </div>
                                    <div class="border-t border-[#eaf3e7] dark:border-gray-800 pt-4">
                                        <h4 class="text-[#111b0d] dark:text-white font-semibold mb-2">Buyer Information</h4>
                                        <p class="text-[#5e9a4c] dark:text-gray-400 text-base font-normal leading-normal">
                                            {{ $order->buyer->name ?? 'Buyer' }}</p>
                                        <p class="text-[#5e9a4c] dark:text-gray-400 text-base font-normal leading-normal">
                                            {{ $order->buyer->address ?? '' }}</p>
                                        <p class="text-[#5e9a4c] dark:text-gray-400 text-base font-normal leading-normal">
                                            {{ $order->buyer->email ?? '' }}</p>
                                    </div>
                                    <div class="border-t border-[#eaf3e7] dark:border-gray-800 pt-4">
                                        <h4 class="text-[#111b0d] dark:text-white font-semibold mb-2">Product Details</h4>
                                        <div class="space-y-2">
                                            @if($order->product)
                                                <div class="flex justify-between items-center text-base">
                                                    <span
                                                        class="text-[#111b0d] dark:text-white">{{ $order->product->name }}</span>
                                                    <span
                                                        class="text-[#5e9a4c] dark:text-gray-400">{{ $order->quantity }}{{ $order->product->unit ? $order->product->unit : '' }}
                                                        x {{ number_format($order->original_price_per_unit, 2) }}</span>
                                                    <span class="font-medium text-[#111b0d] dark:text-white">Rs.
                                                        {{ number_format($order->total_amount, 2) }}</span>
                                                </div>

                                                <div class="mt-3 text-sm text-black/70 dark:text-white/70">
                                                    @if($order->tracking_number)
                                                        <p><strong>Tracking #:</strong> {{ $order->tracking_number }}</p>
                                                    @endif
                                                    @if($order->shipping_label_path)
                                                        <p><strong>Shipping label:</strong> <a
                                                                href="{{ Storage::url($order->shipping_label_path) }}"
                                                                target="_blank" class="text-primary">Download</a></p>
                                                    @endif
                                                </div>
                                                <div class="mt-4">
                                                    <h5 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Payment
                                                    </h5>
                                                    @if($order->payment)
                                                        @php $p = $order->payment; @endphp
                                                        <div class="mt-2 flex items-center gap-3">
                                                            @if($p->isSuccessful())
                                                                <span
                                                                    class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded text-sm">Paid</span>
                                                            @elseif($p->isPending())
                                                                <span
                                                                    class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 rounded text-sm">Pending</span>
                                                            @elseif($p->isFailed())
                                                                <span
                                                                    class="inline-block px-3 py-1 bg-red-100 text-red-800 rounded text-sm">Failed</span>
                                                            @else
                                                                <span
                                                                    class="inline-block px-3 py-1 bg-gray-100 text-gray-800 rounded text-sm">{{ ucfirst($p->status) }}</span>
                                                            @endif
                                                            <div class="text-sm text-gray-600 dark:text-gray-300">Rs.
                                                                {{ number_format($p->amount ?? $order->total_amount, 2) }}</div>
                                                        </div>
                                                        @if(!empty($p->stripe_payment_intent_id))
                                                            <div class="mt-2 text-xs text-gray-500">Stripe PI:
                                                                {{ $p->stripe_payment_intent_id }}</div>
                                                        @endif
                                                    @else
                                                        <div class="mt-2 flex items-center gap-3">
                                                            <span
                                                                class="inline-block px-3 py-1 bg-gray-100 text-gray-800 rounded text-sm">Unpaid</span>
                                                            <div class="text-sm text-gray-600 dark:text-gray-300">Rs.
                                                                {{ number_format($order->total_amount, 2) }}</div>
                                                        </div>
                                                    @endif
                                                </div>
                                            @else
                                                <div class="text-sm text-red-600">Product details not available</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="border-t border-[#eaf3e7] dark:border-gray-800 pt-4">
                                        <h4 class="text-[#111b0d] dark:text-white font-semibold mb-2">Action Required</h4>
                                        <p
                                            class="text-[#5e9a4c] dark:text-gray-400 text-base font-normal leading-normal mb-4">
                                            Pack the items and prepare them for shipping. Generate and print the shipping
                                            label, then complete this step.</p>
                                        <div
                                            class="bg-[#eaf3e7] dark:bg-gray-800/50 p-4 rounded-lg flex flex-col sm:flex-row items-center justify-between gap-4 mb-4">
                                            <div class="flex items-center gap-3">
                                                <span class="material-symbols-outlined text-3xl text-primary">print</span>
                                                <div>
                                                    <h5 class="font-semibold text-[#111b0d] dark:text-white">Generate
                                                        Shipping Label</h5>
                                                    <p class="text-sm text-[#5e9a4c] dark:text-gray-400">Click to generate
                                                        and print the shipping label for this order.</p>
                                                </div>
                                            </div>
                                            <form method="POST" action="{{ route('orders.update-status', $order) }}"
                                                onsubmit="return confirm('Generate label and mark as ready to ship?')">
                                                @csrf
                                                <input type="hidden" name="status" value="confirmed">
                                                <button
                                                    class="flex w-full sm:w-auto min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary/20 text-primary text-sm font-medium leading-normal"
                                                    type="submit">Print Label</button>
                                            </form>
                                        </div>
                                        <div class="flex flex-col sm:flex-row gap-4 items-center">
                                            <form method="POST" action="{{ route('orders.update-status', $order) }}"
                                                enctype="multipart/form-data" class="w-full">
                                                @csrf
                                                <input type="hidden" name="status" value="shipped">
                                                <div class="flex gap-2 items-center mb-2">
                                                    <label class="text-sm text-black/60 dark:text-white/60">Tracking
                                                        #</label>
                                                    <input name="tracking_number" type="text"
                                                        placeholder="Optional tracking number"
                                                        class="ml-2 rounded-lg border-gray-300/50 dark:border-gray-700/50 bg-white dark:bg-background-dark p-2 w-48" />
                                                    <label class="ml-4 text-sm text-black/60 dark:text-white/60">Shipping
                                                        label</label>
                                                    <input name="shipping_label" type="file"
                                                        accept="application/pdf,image/*" class="ml-2" />
                                                </div>
                                                <button
                                                    class="w-full flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-6 bg-primary text-[#111b0d] text-base font-medium leading-normal">Mark
                                                    as Shipped</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

@endsection