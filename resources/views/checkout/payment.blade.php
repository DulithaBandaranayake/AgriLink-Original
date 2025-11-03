@extends('layouts.app')

@section('title', 'Checkout - AgriLink')

@section('content')
  <main class="flex-1">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
      <div class="max-w-4xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12">
        <div class="lg:col-span-1">
          <div class="space-y-8">
            <div>
              <div class="flex items-center text-sm mb-4">
                <a class="text-primary hover:underline" href="{{ route('cart.index') }}">Shopping Cart</a>
                <span class="mx-2 text-gray-400 dark:text-gray-500">/</span>
                <a class="text-primary hover:underline" href="#">Checkout</a>
                <span class="mx-2 text-gray-400 dark:text-gray-500">/</span>
                <span class="font-medium text-gray-800 dark:text-gray-200">Payment</span>
              </div>
              <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Payment Details</h2>
            </div>

            <div class="space-y-6">
              <div class="flex items-center justify-between">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Pay with Card</h3>
                <img alt="Stripe logo" class="h-8" src="{{ asset('images/Stripe wordmark - Blurple.svg') }}" />
              </div>

              <div class="flex flex-col items-center justify-center p-8 border-2 border-dashed border-primary/20 rounded-lg bg-primary/5">
                <div id="card-element-container" class="w-full">
                  <div id="card-element-loading" class="flex items-center justify-center">
                    <svg class="animate-spin h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" fill="currentColor"></path>
                    </svg>
                    <p class="mt-4 text-sm font-medium text-gray-600 dark:text-gray-400">Initializing secure payment...</p>
                  </div>

                  <div class="hidden mt-6" id="card-holder-form">
                    <label class="block text-sm font-medium mb-2">Cardholder name</label>
                    <input id="card-holder-name" type="text" placeholder="Name on card" class="w-full px-3 py-2 border border-gray-300 rounded-md" />

                    <div id="card-element-wrapper" class="mt-4 w-full border border-gray-200 rounded bg-white p-3">
                      <div id="card-element" style="width:100%; min-height:40px"></div>
                      <div id="card-errors" class="text-red-500 text-sm mt-2"></div>
                    </div>
                  </div>
                </div>

                <div class="w-full mt-6">
                  <button type="button" id="pay-button" disabled class="w-full bg-primary text-white font-bold py-3 px-4 rounded-lg hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-background-light dark:focus:ring-offset-background-dark focus:ring-primary transition-all duration-300 ease-in-out disabled:opacity-50 disabled:cursor-not-allowed">
                    <span id="pay-button-text">Initializing payment...</span>
                  </button>
                </div>

                <div id="stripe-message" class="text-sm text-red-600 mt-4" style="display:none"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Order summary -->
        <div class="lg:col-span-1 bg-primary/5 dark:bg-primary/10 p-6 rounded-lg">
          <h3 class="text-xl font-semibold mb-6 text-gray-900 dark:text-white">Order Summary</h3>
          <div class="space-y-4">
            @foreach($items as $item)
              <div class="flex items-center gap-4">
                <img alt="{{ $item['name'] ?? 'Product' }}" class="h-16 w-16 rounded object-cover" src="{{ $item['image'] ?? asset('images/placeholder.png') }}" />
                <div class="flex-grow">
                  <p class="font-medium text-gray-800 dark:text-gray-200">{{ $item['name'] ?? 'Product' }}</p>
                  <p class="text-sm text-gray-500 dark:text-gray-400">Qty: {{ $item['quantity'] ?? 1 }}</p>
                </div>
                <p class="font-medium text-gray-800 dark:text-gray-200">Rs. {{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 2) }}</p>
              </div>
            @endforeach
          </div>

          <div class="border-t border-primary/20 dark:border-primary/30 mt-6 pt-6 space-y-2">
            <div class="flex justify-between text-sm">
              <p class="text-gray-600 dark:text-gray-400">Subtotal</p>
              <p class="font-medium text-gray-800 dark:text-gray-200">Rs. {{ number_format($total ?? 0, 2) }}</p>
            </div>
          </div>

          <div class="border-t border-primary/20 dark:border-primary/30 mt-4 pt-4">
            <div class="flex justify-between font-bold text-lg">
              <p class="text-gray-900 dark:text-white">Total</p>
              <p class="text-gray-900 dark:text-white">Rs. {{ number_format($total ?? 0, 2) }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
@endsection

@push('scripts')
  <script src="https://js.stripe.com/v3/"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
      initializePaymentSystem();
    });

    function initializePaymentSystem() {
      const stripeKey = '{{ $stripeKey ?? '' }}';
      const messageEl = document.getElementById('stripe-message');
      const loadingEl = document.getElementById('card-element-loading');
      const payBtn = document.getElementById('pay-button');
      const payBtnText = document.getElementById('pay-button-text');
      const cardHolderForm = document.getElementById('card-holder-form');

      if (!stripeKey) {
        showMessage('Stripe key missing');
        return;
      }

      // Show loading state
      if (loadingEl) loadingEl.style.display = 'flex';

  try {
  const stripe = Stripe(stripeKey);
        const elements = stripe.elements();

        const card = elements.create('card', {
          style: {
            base: {
              fontSize: '16px',
              color: '#32325d',
              fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
            }
          }
        });

        card.mount('#card-element');

        card.on('ready', function () {
          if (loadingEl) loadingEl.style.display = 'none';
          if (cardHolderForm) cardHolderForm.classList.remove('hidden');
          enablePayButton();
        });

        card.on('change', function (event) {
          const displayError = document.getElementById('card-errors');
          if (event.error) displayError.textContent = event.error.message;
          else displayError.textContent = '';
        });

        const checkoutOrderId = '{{ $order->id ?? '' }}';
        createPaymentIntent(stripe, card, checkoutOrderId);
      } catch (err) {
        console.error('Stripe init error:', err);
        showMessage('Payment system initialization failed: ' + err.message);
      }
    }

    function showMessage(message) {
      const messageEl = document.getElementById('stripe-message');
      if (messageEl) {
        messageEl.style.display = 'block';
        messageEl.textContent = message;
      }
      console.error('Error:', message);
    }

    function enablePayButton() {
      const payBtn = document.getElementById('pay-button');
      const payBtnText = document.getElementById('pay-button-text');
      if (payBtn && payBtnText) {
        payBtn.disabled = false;
        payBtnText.textContent = `Pay Rs. {{ number_format($total ?? 0, 2) }}`;
      }
    }

    async function createPaymentIntent(stripe, card, checkoutOrderId = null) {
      try {
        const response = await fetch("{{ route('checkout.create_payment_intent') }}", {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
          },
          body: JSON.stringify(checkoutOrderId ? { order_id: checkoutOrderId } : {})
        });

        if (!response.ok) throw new Error('Server error: ' + response.status);
        const data = await response.json();
        if (data.error) throw new Error(data.error);
        setupPaymentButton(stripe, card, data.clientSecret, checkoutOrderId);
      } catch (err) {
        console.error('PaymentIntent error:', err);
        showMessage('Payment setup failed: ' + err.message);
      }
    }

    function setupPaymentButton(stripe, card, clientSecret, checkoutOrderId = null) {
      const payBtn = document.getElementById('pay-button');
      const cardHolderName = document.getElementById('card-holder-name');
      const payBtnText = document.getElementById('pay-button-text');

      if (!payBtn) return;

      payBtn.addEventListener('click', async function () {
        const name = cardHolderName.value?.trim();
        if (!name) { showMessage('Please enter cardholder name'); return; }

        payBtn.disabled = true;
        payBtnText.textContent = 'Processing...';

        try {
          const result = await stripe.confirmCardPayment(clientSecret, {
            payment_method: { card: card, billing_details: { name: name } }
          });

          if (result.error) {
            showMessage(result.error.message);
            payBtn.disabled = false;
            payBtnText.textContent = `Pay Rs. {{ number_format($total ?? 0, 2) }}`;
          } else {
            showMessage('Payment successful! Redirecting...');
            await completeCheckout(result.paymentIntent.id, checkoutOrderId);
            setTimeout(() => { window.location.href = "{{ route('orders.my') }}?paid=1"; }, 800);
          }
        } catch (err) {
          console.error('Payment error:', err);
          showMessage('Payment failed: ' + err.message);
          payBtn.disabled = false;
          payBtnText.textContent = `Pay Rs. {{ number_format($total ?? 0, 2) }}`;
        }
      });
    }

    async function completeCheckout(paymentIntentId, checkoutOrderId = null) {
      try {
        const response = await fetch("{{ route('checkout.complete') }}", {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
          },
          body: JSON.stringify({ payment_intent: paymentIntentId, order_id: checkoutOrderId })
        });

        if (!response.ok) throw new Error('Checkout completion failed');
        return true;
      } catch (err) {
        console.error('Checkout error:', err);
        return false;
      }
    }
  </script>
@endpush