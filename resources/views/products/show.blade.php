@extends('layouts.app')

@section('title', ($product->name ?? 'Product') . ' - AgriLink')

@section('content')

	<main class="flex flex-1 justify-center py-8 px-4">
		<div class="flex w-full max-w-6xl flex-col gap-8">
			<div class="flex items-center gap-2 text-sm">
				<a class="text-primary/80 hover:underline" href="{{ route('products.index') }}">Marketplace</a>
				<span class="text-primary/50">/</span>
				<a class="text-primary/80 hover:underline"
					href="#">{{ optional($product->categoryInfo)->name ?? $product->category ?? 'Produce' }}</a>
				<span class="text-primary/50">/</span>
				<span class="font-medium">{{ $product->name }}</span>
			</div>
			<div class="grid grid-cols-1 gap-12 lg:grid-cols-5">
				<div class="lg:col-span-3">
					<div class="grid grid-cols-3 grid-rows-2 gap-4">
						<div class="col-span-3 row-span-2 rounded-xl overflow-hidden shadow-lg">
							<div class="w-full h-full bg-center bg-no-repeat bg-cover aspect-[4/3]"
								style="background-image: url('{{ $product->image_path ? asset('storage/' . $product->image_path) : asset('images/placeholder.png') }}')">
							</div>
						</div>
						@if($product->gallery && is_array($product->gallery))
							@foreach(array_slice($product->gallery, 0, 2) as $img)
								<div class="rounded-xl overflow-hidden shadow-md">
									<div class="w-full bg-center bg-no-repeat bg-cover aspect-square"
										style="background-image: url('{{ asset('storage/' . $img) }}')"></div>
								</div>
							@endforeach
						@else
							<div class="rounded-xl overflow-hidden shadow-md">
								<div class="w-full bg-center bg-no-repeat bg-cover aspect-square"
									style="background-image: url('{{ $product->image_path ? asset('storage/' . $product->image_path) : asset('images/placeholder.png') }}')">
								</div>
							</div>
							<div class="rounded-xl overflow-hidden shadow-md">
								<div class="w-full bg-center bg-no-repeat bg-cover aspect-square"
									style="background-image: url('{{ $product->image_path ? asset('storage/' . $product->image_path) : asset('images/placeholder.png') }}')">
								</div>
							</div>
						@endif
						<button
							class="flex items-center justify-center rounded-xl bg-primary/20 text-black hover:bg-primary/30 transition-colors">
							<span class="material-symbols-outlined">add_photo_alternate</span>
							<span class="ml-2 text-sm font-medium">Show all</span>
						</button>
					</div>
				</div>

				<div class="lg:col-span-2">
					<div class="flex flex-col gap-6">
						<div>
							<h1 class="text-4xl font-bold tracking-tight">{{ $product->name }}</h1>
							<p class="mt-2 text-base text-primary/80">
								{{ Str::limit($product->excerpt ?? $product->description, 120) }}
							</p>
						</div>

						<div class="border-t border-primary/20 pt-6">
							<h3 class="text-lg font-bold">Product Details</h3>
							<p class="mt-2 text-sm text-black/80">{{ $product->description }}</p>
						</div>

						<div class="border-t border-primary/20 pt-6">
							<h3 class="text-lg font-bold">Pricing &amp; Availability</h3>
							<div class="mt-4 space-y-4 text-sm">
								<div class="flex justify-between"><span class="text-primary/80">Price</span><span
										class="font-medium">Rs.
										{{ number_format($product->price_per_unit ?? 0, 2) }}{{ $product->unit ? '/' . $product->unit : '' }}</span>
								</div>
								<div class="flex justify-between"><span class="text-primary/80">Available
										Quantity</span><span
										class="font-medium">{{ number_format($product->stock_quantity ?? 0, 2) }}
										{{ $product->unit ?? '' }}</span></div>
								<div class="flex justify-between"><span class="text-primary/80">Minimum Order</span><span
										class="font-medium">{{ $product->minimum_order ?? 'N/A' }}</span></div>
								<div class="flex justify-between"><span class="text-primary/80">Harvest Date</span><span
										class="font-medium">{{ optional($product->harvest_date)->format('F d, Y') ?? '—' }}</span>
								</div>
							</div>
						</div>

						<div class="border-t border-primary/20 pt-6">
							<h3 class="text-lg font-bold">Seller Information</h3>
							<div class="mt-4 flex items-center gap-4">
								<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full h-14 w-14"
									style="background-image: url('{{ $product->user->profile_photo_url ?? asset('images/default-avatar.png') }}')">
								</div>
								<div>
									<p class="font-semibold">{{ $product->user->name ?? 'Seller' }}</p>
									<p class="text-sm text-primary/80">{{ $product->user->title ?? 'Farmer' }}</p>
								</div>
							</div>
						</div>

						<div class="flex flex-col gap-4 pt-6">
							@php
								$inCartQty = data_get(session('cart.items', []), $product->id . '.quantity', 0);
							@endphp
							<form method="POST" action="{{ route('cart.add', $product) }}" class="grid grid-cols-2 gap-2"
								id="add-to-cart-form" data-stock="{{ $product->stock_quantity ?? 0 }}"
								data-in-cart="{{ $inCartQty }}" data-price="{{ $product->price_per_unit ?? 0 }}">
								@csrf
								<input type="number" name="quantity" id="quantity-input" min="1"
									max="{{ $product->stock_quantity ?? 999999 }}" value="1"
									class="border rounded px-3 py-2 w-full" />
								<div class="flex items-center">
									<button type="submit" id="add-to-cart-btn"
										class="w-full rounded-lg bg-primary py-3 px-6 text-sm font-bold text-white">Add to
										Cart</button>
								</div>
								<div class="col-span-2 flex items-center gap-2">
									<div class="flex-1">
										<p class="text-sm text-gray-600">Total: <span id="calculated-price"
												class="font-semibold">Rs.
												{{ number_format($product->price_per_unit, 2) }}</span></p>
									</div>
									@if(auth()->check() && auth()->user()->isBuyer())
										<button type="button" id="negotiate-btn"
											class="rounded-lg bg-primary/20 py-3 px-6 text-sm font-bold">Negotiate
											Price</button>
									@else
										<a href="{{ route('login') }}"
											class="rounded-lg bg-primary/20 py-3 px-6 text-sm font-bold">Login to Negotiate</a>
									@endif
								</div>
								<div class="col-span-2">
									<p id="qty-error" class="text-sm text-red-600 mt-2" style="display:none"></p>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>

			<div class="mt-8 border-t border-primary/20 pt-8">
				<h2 class="text-2xl font-bold">Customer Reviews</h2>
				<div class="mt-4 flex items-center gap-4">
					<div class="flex items-center gap-1 text-yellow-500">
						@for ($i = 0; $i < floor($averageRating); $i++)
							<span class="material-symbols-outlined text-2xl">star</span>
						@endfor
						@if($averageRating - floor($averageRating) >= 0.5)
							<span class="material-symbols-outlined text-2xl">star_half</span>
						@endif
					</div>
					<p class="text-lg font-bold">{{ number_format($averageRating, 1) }}</p>
					<p class="text-sm text-primary/80">(Based on {{ $reviews->total() }} reviews)</p>
				</div>

				<div class="mt-8 space-y-8">
					@foreach($reviews as $review)
						<div class="flex gap-4">
							<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full w-12 h-12"
								style="background-image: url('{{ $review->order->buyer->profile_photo_url ?? asset('images/default-avatar.png') }}')">
							</div>
							<div class="flex-grow">
								<div class="flex items-center justify-between">
									<div>
										<p class="font-semibold">{{ $review->order->buyer->name ?? 'Buyer' }}</p>
										<div class="flex items-center text-sm text-yellow-500">
											@for ($i = 0; $i < $review->rating; $i++)
												<span class="material-symbols-outlined">star</span>
											@endfor
										</div>
									</div>
									<span class="text-xs text-primary/60">{{ $review->created_at->diffForHumans() }}</span>
								</div>
								<p class="mt-2 text-sm text-black/80">{{ $review->comment }}</p>

								@if($review->seller_response)
									<div class="mt-3 p-3 bg-gray-50 rounded">
										<p class="text-sm font-semibold">Seller response</p>
										<p class="text-sm text-gray-700 mt-2">{{ $review->seller_response }}</p>
									</div>
								@elseif(auth()->check() && auth()->id() === $product->user_id)
									<form method="POST" action="{{ route('reviews.respond', $review) }}"
										class="mt-3 seller-respond-form" data-review-id="{{ $review->id }}">
										@csrf
										<textarea name="seller_response" rows="2" class="w-full p-2 border rounded"
											placeholder="Write a response..." required></textarea>
										<div class="flex justify-end mt-2">
											<button type="submit" class="px-3 py-1 bg-primary text-white rounded">Respond</button>
										</div>
									</form>
								@endif
							</div>
						</div>
					@endforeach
				</div>

				<!-- SIMPLIFIED REVIEW FORM SECTION -->
				<div class="mt-8 border-t border-primary/20 pt-8">
					<h3 class="text-xl font-bold">Write a review</h3>

					@if(auth()->check())
						@if(isset($reviewOrderForUser) && $reviewOrderForUser)
							<!-- Show review form only when there's an eligible order -->
							<form method="POST" action="{{ route('reviews.store') }}" class="mt-4 space-y-4"
								id="inline-review-form">
								@csrf
								<input type="hidden" name="order_id" value="{{ $reviewOrderForUser->id }}" />

								<div>
									<label class="block text-sm font-medium text-primary/80" for="rating">Your rating</label>
									<div class="flex items-center mt-1" id="star-rating">
										@for ($i = 5; $i >= 1; $i--)
											<input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" class="hidden" {{ $i == 5 ? 'checked' : '' }}>
											<label for="star{{ $i }}"
												class="text-2xl cursor-pointer text-gray-300 hover:text-yellow-400 rating-star"
												data-rating="{{ $i }}">
												<span class="material-symbols-outlined">star</span>
											</label>
										@endfor
									</div>
								</div>

								<div>
									<label class="block text-sm font-medium text-primary/80" for="comment">Your review</label>
									<textarea name="comment" id="comment" rows="4"
										class="form-textarea mt-1 block w-full rounded-lg border-primary/20 bg-background-light focus:border-primary focus:ring-primary"
										placeholder="Share your experience..."></textarea>
								</div>

								<div class="flex justify-end">
									<button type="submit"
										class="flex items-center justify-center rounded-lg bg-primary py-2 px-4 text-sm font-bold text-white">Submit
										Review</button>
								</div>
							</form>

							<!-- Success message (hidden by default) -->
							<div id="review-success" class="hidden mt-4 p-4 bg-green-100 text-green-800 rounded">
								<p>Thank you for your review! It has been submitted successfully.</p>
							</div>

						@else
							<!-- Show message when no eligible orders -->
							<div class="mt-4 p-4 bg-blue-50 rounded">
								<p class="text-sm text-gray-700">
									You can review this product after you receive a delivered order.
								</p>
								@if(isset($candidateOrders) && $candidateOrders->count() > 0)
									<div class="mt-3 p-3 bg-yellow-50 rounded text-sm">
										<p class="font-semibold">Your orders for this product:</p>
										<ul class="mt-2 space-y-2">
											@foreach($candidateOrders as $order)
												<li class="flex justify-between items-center">
													<span>Order #{{ $order->id }} - <em>{{ $order->status }}</em></span>
													@if($order->review)
														<span class="text-green-600 text-xs">✓ Reviewed</span>
													@else
														<span class="text-orange-600 text-xs">Awaiting delivery</span>
													@endif
												</li>
											@endforeach
										</ul>
									</div>
								@else
									<p class="mt-2 text-sm text-gray-600">
										You haven't purchased this product yet.
										<a href="{{ route('products.index') }}"
											class="text-primary font-semibold hover:underline">Browse products</a>
									</p>
								@endif
							</div>
						@endif

					@else
						<!-- Show login prompt for guests -->
						<div class="mt-4 p-4 bg-blue-50 rounded">
							<p class="text-sm text-gray-700">
								Please <a href="{{ route('login') }}"
									class="text-primary font-semibold hover:underline">login</a>
								to leave a review for this product.
							</p>
						</div>
					@endif
				</div>
			</div>
		</div>
	</main>

	<script>
		(function () {
			// DOM Elements
			const qtyInput = document.querySelector('input[name="quantity"]') || document.getElementById('quantity-input');
			const priceEl = document.getElementById('calculated-price');
			const addForm = document.getElementById('add-to-cart-form');
			const qtyError = document.getElementById('qty-error');
			const negotiateBtn = document.getElementById('negotiate-btn');
			const inlineReviewForm = document.getElementById('inline-review-form');

			// Product data
			const rawPrice = addForm?.dataset?.price ?? '{{ $product->price_per_unit ?? 0 }}';
			const basePrice = parseFloat(String(rawPrice).replace(/,/g, '').replace(/[^\d\.\-]/g, '')) || 0;
			const availableStock = parseInt(addForm?.dataset?.stock || 0, 10);
			const existingInCart = parseInt(addForm?.dataset?.inCart || 0, 10);

			// Initialize all functionality
			function init() {
				initCartQuantity();
				initNegotiateButton();
				initStarRating();
				initReviewForm();
				initSellerResponseForms();
			}

			// Cart quantity and price calculation
			function initCartQuantity() {
				function updateTotal() {
					if (!qtyInput || !priceEl) return;

					const q = Math.max(1, Number(qtyInput.value || 1));
					const total = basePrice * q;
					priceEl.textContent = 'Rs. ' + (Math.round(total * 100) / 100).toFixed(2);

					// Hide error as user edits
					if (qtyError) {
						qtyError.style.display = 'none';
						qtyError.textContent = '';
					}
				}

				if (qtyInput) {
					qtyInput.addEventListener('input', updateTotal);
					qtyInput.addEventListener('change', updateTotal);
					updateTotal(); // Initial calculation
				}

				// Client-side check for exceeding stock when adding to cart
				if (addForm) {
					addForm.addEventListener('submit', function (e) {
						const q = Math.max(1, Number(qtyInput.value || 1));
						if (availableStock > 0 && (existingInCart + q) > availableStock) {
							e.preventDefault();
							const remaining = Math.max(0, availableStock - existingInCart);
							qtyError.textContent = remaining > 0
								? `Cannot add ${q} items. Only ${remaining} unit(s) left in stock for this product.`
								: 'This product is out of stock or you already have the maximum allowed in your cart.';
							qtyError.style.display = 'block';
							window.scrollTo({ top: addForm.getBoundingClientRect().top + window.scrollY - 120, behavior: 'smooth' });
						}
					});
				}
			}

			// Negotiate price functionality
			function initNegotiateButton() {
				if (!negotiateBtn) return;

				negotiateBtn.addEventListener('click', function () {
					const q = Math.max(1, Number(qtyInput.value || 1));

					// Prevent negotiation if quantity requested exceeds stock
					if (availableStock > 0 && q > availableStock) {
						if (qtyError) {
							qtyError.textContent = `Cannot negotiate for ${q} units. Only ${availableStock} unit(s) available.`;
							qtyError.style.display = 'block';
							window.scrollTo({ top: addForm.getBoundingClientRect().top + window.scrollY - 120, behavior: 'smooth' });
						}
						return;
					}

					const proposed = prompt('Enter your proposed price per unit (Rs):', String(basePrice));
					if (!proposed) return;

					const form = document.createElement('form');
					form.method = 'POST';
					form.action = '{{ route('products.negotiate', $product) }}';
					form.style.display = 'none';

					const token = document.createElement('input');
					token.type = 'hidden';
					token.name = '_token';
					token.value = '{{ csrf_token() }}';

					const qi = document.createElement('input');
					qi.type = 'hidden';
					qi.name = 'quantity';
					qi.value = q;

					const pp = document.createElement('input');
					pp.type = 'hidden';
					pp.name = 'proposed_price';
					pp.value = proposed;

					form.appendChild(token);
					form.appendChild(qi);
					form.appendChild(pp);
					document.body.appendChild(form);
					form.submit();
				});
			}

			// Star rating functionality for reviews
			function initStarRating() {
				const ratingStars = document.querySelectorAll('.rating-star');
				if (!ratingStars.length) return;

				ratingStars.forEach(star => {
					star.addEventListener('click', function () {
						const rating = this.dataset.rating;

						// Update hidden radio button
						const radioInput = document.getElementById(`star${rating}`);
						if (radioInput) {
							radioInput.checked = true;
						}

						// Update star display
						ratingStars.forEach(s => {
							const starRating = s.dataset.rating;
							const icon = s.querySelector('span');
							if (starRating <= rating) {
								s.classList.remove('text-gray-300');
								s.classList.add('text-yellow-500');
								if (icon) icon.textContent = 'star';
							} else {
								s.classList.remove('text-yellow-500');
								s.classList.add('text-gray-300');
								if (icon) icon.textContent = 'star';
							}
						});
					});
				});

				// Initialize with default rating (5 stars)
				const defaultStar = document.querySelector('.rating-star[data-rating="5"]');
				if (defaultStar) {
					defaultStar.click();
				}
			}

			// Inline review form submission
			function initReviewForm() {
				if (!inlineReviewForm) return;

				inlineReviewForm.addEventListener('submit', async function (e) {
					e.preventDefault();

					const submitBtn = this.querySelector('button[type="submit"]');
					const originalText = submitBtn.textContent;

					// Disable submit button
					submitBtn.disabled = true;
					submitBtn.textContent = 'Submitting...';

					try {
						const formData = new FormData(this);
						const response = await fetch(this.action, {
							method: 'POST',
							body: formData,
							headers: {
								'X-Requested-With': 'XMLHttpRequest',
								'Accept': 'application/json',
								'X-CSRF-TOKEN': '{{ csrf_token() }}'
							}
						});

						const result = await response.json();

						if (response.ok && result.success) {
							// Success: Hide form and show success message
							inlineReviewForm.style.display = 'none';
							const successEl = document.getElementById('review-success');
							if (successEl) {
								successEl.classList.remove('hidden');
							}

							// Refresh the page after delay to show the new review
							setTimeout(() => {
								location.reload();
							}, 2000);
						} else {
							// Error handling
							const errorMsg = result.message || result.errors ? Object.values(result.errors).flat().join(', ') : 'Unknown error occurred';
							alert('Failed to submit review: ' + errorMsg);
						}
					} catch (error) {
						console.error('Error submitting review:', error);
						alert('An error occurred while submitting your review. Please try again.');
					} finally {
						// Re-enable submit button
						submitBtn.disabled = false;
						submitBtn.textContent = originalText;
					}
				});
			}

			// Seller response forms
			function initSellerResponseForms() {
				document.querySelectorAll('.seller-respond-form').forEach(function (form) {
					form.addEventListener('submit', async function (e) {
						e.preventDefault();

						const textarea = form.querySelector('textarea[name="seller_response"]');
						const submitBtn = form.querySelector('button[type="submit"]');

						if (!textarea || !submitBtn) return;

						// Disable submit button
						submitBtn.disabled = true;
						const originalText = submitBtn.textContent;
						submitBtn.textContent = 'Posting...';

						try {
							const data = new URLSearchParams();
							data.append('_token', form.querySelector('input[name="_token"]').value);
							data.append('seller_response', textarea.value);

							const res = await fetch(form.action, {
								method: 'POST',
								body: data,
								credentials: 'same-origin',
								headers: {
									'Accept': 'application/json',
									'X-Requested-With': 'XMLHttpRequest'
								}
							});

							if (res.ok) {
								const json = await res.json();
								if (json.success) {
									// Replace form with response block
									const block = document.createElement('div');
									block.className = 'mt-3 p-3 bg-gray-50 rounded';
									block.innerHTML = `
											<p class="text-sm font-semibold">Seller response</p>
											<p class="text-sm text-gray-700 mt-2">${escapeHtml(json.seller_response)}</p>
											<p class="text-xs text-gray-400 mt-1">Responded just now</p>
										`;
									form.parentNode.replaceChild(block, form);
								}
							} else {
								throw new Error('Server responded with error');
							}
						} catch (err) {
							console.error('Failed to post response', err);
							alert('Failed to post response. Please try again.');
							submitBtn.textContent = originalText;
						} finally {
							submitBtn.disabled = false;
						}
					});
				});
			}

			// Utility function to escape HTML
			function escapeHtml(unsafe) {
				return unsafe
					.replace(/&/g, "&amp;")
					.replace(/</g, "&lt;")
					.replace(/>/g, "&gt;")
					.replace(/"/g, "&quot;")
					.replace(/'/g, "&#039;");
			}

			// Initialize everything when DOM is loaded
			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', init);
			} else {
				init();
			}
		})();
	</script>
@endsection