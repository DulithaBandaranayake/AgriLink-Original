@extends('layouts.app')

@section('title', 'Negotiation — Order #' . $order->id)

@section('content')
<main class="flex-1 container mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <div class="max-w-5xl mx-auto">
    <div class="bg-white dark:bg-background-dark p-6 rounded-lg shadow">
      <div class="flex items-start justify-between mb-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Negotiation for {{ $order->product->name ?? 'Product' }}</h1>
          <p class="text-sm text-gray-600 dark:text-gray-300">Order #AGL-{{ $order->id }} • {{ $order->quantity }} {{ $order->product->unit ?? '' }} • Buyer: {{ $order->buyer->name ?? 'Buyer' }}</p>
        </div>
        <div class="text-right">
          <p class="text-sm text-gray-500">Status: <strong class="text-primary">{{ ucfirst($order->status) }}</strong></p>
          <p class="text-sm text-gray-500">Original: Rs. {{ number_format($order->original_price_per_unit,2) }} / {{ $order->product->unit ?? '' }}</p>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
          <div id="messages" class="h-96 overflow-y-auto p-4 bg-background-light dark:bg-background-dark rounded">
            {{-- server-rendered initial messages --}}
            @foreach($messages as $m)
              <div class="mb-4">
                <div class="flex items-start gap-3 {{ $m->sender_id === auth()->id() ? 'justify-end' : '' }}">
                  @if($m->sender_id !== auth()->id())
                    <div class="w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-700"></div>
                  @endif
                  <div class="max-w-[80%]">
                    <div class="p-3 rounded-lg {{ $m->sender_id === auth()->id() ? 'bg-primary text-white' : 'bg-white dark:bg-background-dark text-black' }}">
                      <div class="text-sm">{{ $m->message_text }}</div>
                      @if($m->proposed_price)
                        <div class="mt-2 text-xs text-gray-600 dark:text-gray-300">Proposed: Rs. {{ number_format($m->proposed_price,2) }} / {{ $order->product->unit ?? '' }}</div>
                        @if(auth()->id() === $order->product->user_id && $m->sender_id !== auth()->id())
                          <div class="mt-2">
                            <button data-message-id="{{ $m->id }}" class="accept-offer inline-block px-3 py-1 bg-green-600 text-white rounded text-sm">Accept Offer</button>
                          </div>
                        @endif
                      @endif
                    </div>
                  </div>
                  @if($m->sender_id === auth()->id())
                    <div class="w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-700"></div>
                  @endif
                </div>
              </div>
            @endforeach
          </div>

          <div class="mt-4">
            <label for="message_text" class="sr-only">Message</label>
            <textarea id="message_text" rows="3" class="w-full border rounded p-3" placeholder="Type your message or propose a price (e.g. 2.30)"></textarea>
            <div class="flex items-center gap-2 mt-2">
              <input id="proposed_price" type="number" step="0.01" min="0" class="border rounded px-2 py-1 w-32" placeholder="Price per unit" />
              <button id="send_message" class="px-4 py-2 bg-primary text-white rounded">Send</button>
              <button id="accept_selected" class="px-4 py-2 bg-green-600 text-white rounded hidden">Accept Selected</button>
            </div>
          </div>
        </div>

        <aside class="lg:col-span-1">
          <div class="p-4 bg-white dark:bg-background-dark rounded">
            <h3 class="font-semibold">Actions</h3>
            <div class="mt-3 space-y-2">
              <a id="go_to_order" href="{{ route('orders.show', $order) }}" class="block px-3 py-2 rounded border text-sm">Open order details</a>
              <a id="go_to_checkout" href="{{ route('checkout.show') }}?order={{ $order->id }}" class="block px-3 py-2 rounded bg-primary text-white text-sm">Go to Checkout</a>
            </div>
          </div>

          <div class="mt-4 p-4 bg-white dark:bg-background-dark rounded">
            <h4 class="font-semibold">Buyer</h4>
            <p class="text-sm text-gray-600 mt-1">{{ $order->buyer->name ?? 'Buyer' }}</p>
            <p class="text-sm text-gray-600">{{ $order->buyer->email ?? '' }}</p>
          </div>
        </aside>
      </div>
    </div>
  </div>
</main>
@endsection

@push('scripts')
<script>
(function(){
  const orderId = {{ $order->id }};
  const messagesContainer = document.getElementById('messages');
  const sendBtn = document.getElementById('send_message');
  const msgInput = document.getElementById('message_text');
  const priceInput = document.getElementById('proposed_price');

  function escapeHtml(s){ return String(s).replace(/[&<>"'`]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;","`":"&#96;"}[c])); }

  async function fetchMessages(){
    try{
      const res = await fetch(`{{ url('/orders') }}/${orderId}/messages`, { credentials: 'same-origin' });
      if (!res.ok) return;
      const json = await res.json();
      messagesContainer.innerHTML = '';
      (json.messages || []).forEach(m => {
        const proposed = (typeof m.proposed_price !== 'undefined') ? m.proposed_price : (m.proposed_price_per_unit ?? null);
        const html = `
          <div class="mb-4">
            <div class="flex items-start gap-3 ${m.sender_id === {{ auth()->id() }} ? 'justify-end' : ''}">
              ${m.sender_id !== {{ auth()->id() }} ? '<div class="w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-700"></div>' : ''}
              <div class="max-w-[80%]">
                <div class="p-3 rounded-lg ${m.sender_id === {{ auth()->id() }} ? 'bg-primary text-white' : 'bg-white dark:bg-background-dark text-black'}">
                  <div class="text-sm">${escapeHtml(m.message_text)}</div>
                  ${proposed ? `<div class="mt-2 text-xs text-gray-600 dark:text-gray-300">Proposed: Rs. ${Number(proposed).toFixed(2)}</div>` : ''}
                  ${(proposed && {{ auth()->id() }} === {{ $order->product->user_id }} && m.sender_id !== {{ auth()->id() }}) ? `<div class="mt-2"><button data-message-id="${m.id}" class="accept-offer inline-block px-3 py-1 bg-green-600 text-white rounded text-sm">Accept Offer</button></div>` : ''}
                </div>
              </div>
              ${m.sender_id === {{ auth()->id() }} ? '<div class="w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-700"></div>' : ''}
            </div>
          </div>`;
        messagesContainer.insertAdjacentHTML('beforeend', html);
      });
      // attach accept handlers
      document.querySelectorAll('.accept-offer').forEach(btn => {
        btn.removeEventListener('click', onAcceptClick);
        btn.addEventListener('click', onAcceptClick);
      });
      messagesContainer.scrollTop = messagesContainer.scrollHeight;
    } catch (e) { console.error(e); }
  }

  sendBtn.addEventListener('click', async function(){
    const text = msgInput.value.trim();
    const proposed = priceInput.value ? priceInput.value : '';
    if (!text && !proposed) return alert('Enter a message or a proposed price');

    const payload = new URLSearchParams();
    payload.append('_token', '{{ csrf_token() }}');
    if (text) payload.append('message_text', text);
    if (proposed) payload.append('proposed_price', proposed);

    try{
      const res = await fetch(`{{ url('/orders') }}/${orderId}/message`, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'Content-Type': 'application/x-www-form-urlencoded' },
        body: payload.toString(),
        credentials: 'same-origin'
      });
      if (res.ok) {
        msgInput.value = '';
        priceInput.value = '';
        await fetchMessages();
      } else {
        const txt = await res.text();
        alert('Error sending message: ' + txt);
      }
    } catch (e) { console.error(e); alert('Network error'); }
  });

  // Poll for messages
  fetchMessages();
  setInterval(fetchMessages, 3000);
  
  // Accept handler
  async function onAcceptClick(e){
    const btn = e.currentTarget;
    const messageId = btn.getAttribute('data-message-id');
    if (!messageId) return;
    if (!confirm('Accept this proposed price and confirm the order?')) return;

    try {
      const payload = new URLSearchParams();
      payload.append('_token', '{{ csrf_token() }}');
      payload.append('message_id', messageId);

      const res = await fetch(`{{ url('/orders') }}/${orderId}/accept-price`, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'Content-Type': 'application/x-www-form-urlencoded' },
        body: payload.toString(),
        credentials: 'same-origin'
      });

      if (res.ok) {
        await fetchMessages();
        alert('Offer accepted and order confirmed.');
        // Optionally redirect to checkout for this order
        // window.location.href = `{{ route('checkout.show') }}?order=${orderId}`;
      } else {
        const txt = await res.text();
        alert('Could not accept offer: ' + txt);
      }
    } catch (err) {
      console.error('accept error', err);
      alert('An error occurred while accepting the offer.');
    }
  }
})();
</script>
@endpush
