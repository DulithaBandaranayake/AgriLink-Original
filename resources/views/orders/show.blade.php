@extends('layouts.app')

@section('title', 'Order Details - AgriLink')

@section('content')
        <main class="flex-1 container mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @php
                // Normalize first item and seller name to avoid printing raw arrays/objects in the view
                $firstItemName = null;
                $firstItemQty = null;
                if (!empty($items)) {
                        if (is_array($items)) {
                                $first = $items[0] ?? null;
                                if ($first) {
                                        $firstItemName = $first['name'] ?? $first['title'] ?? null;
                                        $firstItemQty = $first['quantity'] ?? $first['qty'] ?? null;
                                }
                        } elseif ($items instanceof \Illuminate\Support\Collection) {
                                $first = $items->first();
                                if ($first) {
                                        $firstItemName = $first->name ?? $first->title ?? null;
                                        $firstItemQty = $first->quantity ?? $first->qty ?? null;
                                }
                        }
                }

                $sellerName = optional($order->product->user)->name ?? $order->seller_name ?? ($order['seller'] ?? 'Seller');
            @endphp
        <div class="flex flex-col md:flex-row justify-between md:items-center gap-4 mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 dark:text-white">Order Tracking</h2>
            </div>
            <div class="flex flex-wrap items-center gap-4">
                <div class="relative">
                    <select
                        class="form-select appearance-none w-full md:w-auto bg-white dark:bg-background-dark/50 border border-primary/20 dark:border-primary/30 rounded-lg pl-4 pr-10 py-2 text-sm text-gray-600 dark:text-gray-300 focus:ring-primary/50 focus:border-primary/50">
                        <option>Past 30 days</option>
                        <option>Past 60 days</option>
                        <option>Past year</option>
                        <option>Custom range</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white dark:bg-background-dark/50 rounded-xl shadow-md overflow-hidden">
                    <div class="p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Order
                                    #{{ $summary['display_order_number'] ?? ('AG-' . str_pad($order->id, 6, '0', STR_PAD_LEFT)) }}</p>
                                <h3 class="text-xl font-bold text-gray-800 dark:text-white mt-1">
                                    {{ $order->title ?? $order['title'] ?? $firstItemName ?? 'Order Item' }}</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">From: {{ $sellerName }}</p>
                            </div>
                            <span
                                class="px-3 py-1 text-sm font-medium rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300">{{ $order->status ?? $order['status'] ?? 'Shipped' }}</span>
                        </div>

                        <div class="mt-6">
                            <div class="relative">
                                <div class="absolute left-4 top-4 bottom-0 w-0.5 bg-primary/30"></div>
                                <div class="relative pl-8 space-y-8">
                                    @php
                                        // Prefer timeline passed by controller; otherwise fallback to order-provided timeline or example data
                                        $timeline = $timeline ?? $order->timeline ?? $order['timeline'] ?? [
                                            ['title' => 'Order Placed', 'date' => $order->placed_at ?? ($order['placed_at'] ?? 'July 20, 2024')],
                                            ['title' => 'Shipped', 'date' => $order->shipped_at ?? ($order['shipped_at'] ?? 'July 21, 2024'), 'note' => 'Tracking ID: ' . ($order->tracking_id ?? ($order['tracking_id'] ?? 'XYZ123456789'))],
                                            ['title' => 'Out for Delivery', 'date' => $order->out_for_delivery_at ?? ($order['out_for_delivery_at'] ?? 'Estimated: July 23, 2024')],
                                            ['title' => 'Delivered', 'date' => $order->delivered_at ?? ($order['delivered_at'] ?? null)],
                                        ];
                                    @endphp

                                    @foreach($timeline as $item)
                                        <div class="flex items-start">
                                            <div
                                                class="w-8 h-8 rounded-full {{ isset($item['date']) && $item['date'] ? 'bg-primary text-white' : 'bg-primary/20 text-gray-600' }} flex items-center justify-center -ml-12 ring-4 ring-background-light dark:ring-background-dark">
                                                <span
                                                    class="material-symbols-outlined text-base">{{ $loop->first ? 'check' : ($loop->last ? 'task_alt' : 'local_shipping') }}</span>
                                            </div>
                                            <div class="ml-4">
                                                <p
                                                    class="font-bold text-{{ isset($item['date']) && $item['date'] ? 'gray-800 dark:text-white' : 'gray-500 dark:text-gray-400' }}">
                                                    {{ $item['title'] }}</p>
                                                @if(!empty($item['date']))
                                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $item['date'] }}</p>
                                                @endif
                                                @if(!empty($item['note']))
                                                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">{{ $item['note'] }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional orders / history list (example) -->
                @if(!empty($otherOrders ?? null))
                    @foreach($otherOrders as $idx => $o)
                        @php $oid = is_object($o) ? ($o->id ?? $o->number ?? $idx) : ($o['number'] ?? $o['id'] ?? $idx); @endphp
                        <div class="bg-white dark:bg-background-dark/50 rounded-xl shadow-md overflow-hidden"
                            id="order-card-{{ $oid }}">
                            <div class="p-6">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Order
                                            #{{ is_array($o) ? ($o['number'] ?? ($o['id'] ?? 'N/A')) : ($o->number ?? ($o->id ?? 'N/A')) }}</p>
                                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mt-1">
                                            {{ is_array($o) ? ($o['title'] ?? '—') : ($o->title ?? '—') }}</h3>
                                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">From:
                                            {{ is_array($o) ? ($o['seller'] ?? '—') : ($o->seller->name ?? ($o->seller_name ?? '—')) }}
                                        </p>
                                    </div>
                                    <span
                                        class="px-3 py-1 text-sm font-medium rounded-full bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300">{{ is_array($o) ? ($o['status'] ?? '—') : ($o->status ?? '—') }}</span>
                                </div>
                                <div class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                                    @php
                                        $meta = is_array($o) ? ($o['meta'] ?? null) : ($o->meta ?? null);
                                      @endphp
                                    @if(is_array($meta) || is_object($meta))
                                        <ul class="list-disc pl-5">
                                            @foreach((array) $meta as $k => $v)
                                                <li><strong>{{ $k }}:</strong> {{ is_array($v) || is_object($v) ? json_encode($v) : $v }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p>{{ $meta ?? '' }}</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Hidden details panel -->
                            <div class="border-t border-primary/20 dark:border-primary/30 p-4 bg-primary/5 dark:bg-primary/10"
                                id="order-details-{{ $oid }}" style="display:none">
                                <div class="grid grid-cols-1 gap-3">
                                    <div>
                                        <p class="text-sm text-gray-600 dark:text-gray-300">Items</p>
                                        @php $itemsList = is_array($o) ? ($o['items'] ?? []) : ($o->items ?? []); @endphp
                                        @if(!empty($itemsList))
                                            <ul class="divide-y">
                                                @foreach($itemsList as $it)
                                                    @php $iname = is_array($it) ? ($it['name'] ?? $it['title'] ?? 'Item') : ($it->name ?? 'Item'); @endphp
                                                    @php $iqty = is_array($it) ? ($it['quantity'] ?? $it['qty'] ?? 1) : ($it->quantity ?? ($it->qty ?? 1)); @endphp
                                                    @php $iprice = is_array($it) ? ($it['price'] ?? null) : ($it->price ?? null); @endphp
                                                    <li class="py-2 flex justify-between">
                                                        <div>
                                                            <div class="font-medium text-gray-800 dark:text-white">{{ $iname }}</div>
                                                            <div class="text-sm text-gray-500">Qty: {{ $iqty }}</div>
                                                        </div>
                                                        <div class="text-sm font-medium text-gray-800 dark:text-white">
                                                            {{ $iprice !== null ? (number_format($iprice, 2)) : '' }}</div>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <p class="text-sm text-gray-600">No item details available.</p>
                                        @endif
                                    </div>

                                    <div>
                                        <p class="text-sm text-gray-600">Tracking & Dates</p>
                                        <p class="text-sm">Tracking:
                                            {{ is_array($o) ? ($o['tracking_id'] ?? '-') : ($o->tracking_id ?? '-') }}</p>
                                        <p class="text-sm">Placed:
                                            {{ is_array($o) ? ($o['placed_at'] ?? '-') : ($o->placed_at ?? '-') }}</p>
                                        <p class="text-sm">Shipped:
                                            {{ is_array($o) ? ($o['shipped_at'] ?? '-') : ($o->shipped_at ?? '-') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="bg-primary/5 dark:bg-primary/10 p-4 border-t border-primary/20 dark:border-primary/30 flex justify-end gap-2">
                                <button onclick="toggleOrderDetails('{{ $oid }}')"
                                    class="px-4 py-2 text-sm text-primary dark:text-primary font-medium hover:bg-primary/10 dark:hover:bg-primary/20 rounded-lg transition-colors">View
                                    Details</button>
                                <a href="#"
                                    class="px-4 py-2 text-sm font-medium text-white bg-primary rounded-lg hover:bg-opacity-90 transition-colors">Reorder</a>
                            </div>
                        </div>
                    @endforeach
                @endif

            </div>

            <aside class="space-y-8">
                <div class="bg-white dark:bg-background-dark/50 p-6 rounded-xl shadow-md">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Order Summary</h3>
                    <div class="divide-y divide-primary/20 dark:divide-primary/30">
                        <div class="py-3">
                            <p class="text-sm font-bold text-gray-800 dark:text-white mb-1">
                                {{ $order->title ?? $order['title'] ?? $firstItemName ?? 'Item' }} ({{ $order->quantity ?? $order['quantity'] ?? $firstItemQty ?? '1' }})
                            </p>
                            <div class="flex justify-between text-sm text-gray-600 dark:text-gray-300">
                                <span>From {{ $sellerName }}</span>
                                <span class="font-medium text-gray-800 dark:text-white">{{ $summary['currency'] ?? '$' }}{{ number_format($summary['subtotal'] ?? 0, 2) }}</span>
                            </div>
                        </div>
                        <div class="py-3 text-sm">
                            <div class="flex justify-between text-gray-600 dark:text-gray-300">
                                <span>Subtotal</span>
                                <span>{{ $summary['currency'] ?? '$' }}{{ number_format($summary['subtotal'] ?? 0, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600 dark:text-gray-300 mt-1">
                                <span>Shipping</span>
                                <span>{{ $summary['currency'] ?? '$' }}{{ number_format($summary['shipping'] ?? 0, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600 dark:text-gray-300 mt-1">
                                <span>Taxes</span>
                                <span>{{ $summary['currency'] ?? '$' }}{{ number_format($summary['taxes'] ?? 0, 2) }}</span>
                            </div>
                        </div>
                        <div class="py-3 flex justify-between font-bold text-gray-800 dark:text-white">
                            <span>Total</span>
                            <span>{{ $summary['currency'] ?? '$' }}{{ number_format($summary['total'] ?? 0, 2) }}</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h4 class="font-bold text-gray-800 dark:text-white mb-2">Shipping Address</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            {!! nl2br(e($summary['shipping_address'] ?? ($order->shipping_address ?? $order['shipping_address'] ?? "123 Buyer Lane\nFoodville, ST 54321\nUnited States"))) !!}
                        </p>
                    </div>

                    <div class="mt-6">
                        <h4 class="font-bold text-gray-800 dark:text-white mb-2">Payment Method</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            {{ $summary['payment_method_label'] ?? ($order->payment_method_label ?? $order['payment_method'] ?? 'Visa ending in 1234') }}</p>
                    </div>
                    @if(auth()->check() && auth()->id() === $order->buyer_id)
                        @php
                            $hasPaid = $order->payment && $order->payment->status === 'succeeded';
                        @endphp
                        @if(! $hasPaid && ($order->status ?? '') !== 'cancelled')
                            <div class="mt-6">
                                <a href="{{ route('checkout.show', ['order' => $order->id]) }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-primary text-white rounded-lg font-bold hover:bg-opacity-90">Pay now</a>
                            </div>
                        @endif
                    @endif
                </div>

                <div class="bg-white dark:bg-background-dark/50 p-6 rounded-xl shadow-md">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Need Help?</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">If you have any issues with your order, please
                        don't hesitate to contact us or the seller.</p>
                    <div class="flex flex-col gap-2">
                        <a href="help"
                            class="w-full px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-200 border border-primary/30 rounded-lg hover:bg-primary/10 dark:hover:bg-primary/20 transition-colors">Contact
                            AgriLink Support</a>
                    </div>
                </div>
            </aside>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        function toggleOrderDetails(id) {
            const el = document.getElementById('order-details-' + id);
            if (!el) return;
            el.style.display = (el.style.display === 'none' || el.style.display === '') ? 'block' : 'none';
            if (el.style.display === 'block') {
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    </script>
@endpush