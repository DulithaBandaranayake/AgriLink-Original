<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ForecastController;

// Public Pages
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/products', [PageController::class, 'products'])->name('products');
Route::get('/marketplace', [PageController::class, 'marketplace'])->name('marketplace');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
// Help & Support page
Route::get('/help', function () {
    return view('help');
})->name('help');
// Contact form submission
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');

// Authentication
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Password Reset Routes
Route::get('/password/reset', [AuthController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [AuthController::class, 'reset'])->name('password.update');

// Products
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/category/{category}', [ProductController::class, 'index'])->name('products.category');
Route::get('/products/{product}', [ProductController::class, 'show'])->whereNumber('product')->name('products.show');

// Cart (simple session-based for now)
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
// Update item quantity in cart
Route::post('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
// Remove an item from cart
Route::post('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');

    // Simple cart view for buyers
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

    // Checkout routes
    Route::get('/checkout', [\App\Http\Controllers\PaymentController::class, 'showCheckout'])->name('checkout.show');
    Route::post('/checkout/create-payment-intent', [\App\Http\Controllers\PaymentController::class, 'createPaymentIntent'])->name('checkout.create_payment_intent');
    Route::post('/checkout/complete', [\App\Http\Controllers\PaymentController::class, 'complete'])->name('checkout.complete');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard/farmer', [DashboardController::class, 'farmerDashboard'])->name('farmer.dashboard');
    Route::get('/dashboard/farmer/analytics', [DashboardController::class, 'farmerAnalytics'])->name('analytics.farmer');
    Route::get('/dashboard/buyer', [DashboardController::class, 'buyerDashboard'])->name('buyer.dashboard');
    Route::get('/dashboard/admin', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    
    // Notifications
    Route::post('/notifications/{notification}/read', [DashboardController::class, 'markNotificationAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [DashboardController::class, 'markAllNotificationsAsRead'])->name('notifications.read-all');
    // Role-specific notification pages
    Route::get('/notifications/farmer', [\App\Http\Controllers\NotificationController::class, 'farmerIndex'])->name('notifications.farmer');
    Route::get('/notifications/buyer', [\App\Http\Controllers\NotificationController::class, 'buyerIndex'])->name('notifications.buyer');
    
    // Products Management
    Route::resource('products', ProductController::class)->except(['index', 'show']);
    Route::get('/my-products', [ProductController::class, 'myProducts'])->name('products.my');

    // Negotiate a product (buyers only)
    Route::post('/products/{product}/negotiate', [\App\Http\Controllers\OrderController::class, 'initiateNegotiation'])->name('products.negotiate');

    // Profile
    Route::get('/profile/edit', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    // Delete account
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Orders
    Route::resource('orders', OrderController::class)->only(['show', 'store']);
    // Standalone negotiation page for sellers to manage a negotiation on its own page
    Route::get('/orders/{order}/negotiation', [OrderController::class, 'negotiationPage'])->name('orders.negotiation');
    // Standalone negotiation page for buyers to view and participate in negotiation
    Route::get('/orders/{order}/negotiation/buyer', [OrderController::class, 'buyerNegotiationPage'])->name('orders.negotiation.buyer');

    // Conversations / Chats index (shows orders with messages for the current user)
    Route::get('/conversations', [\App\Http\Controllers\ConversationsController::class, 'index'])->name('conversations.index');
    Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('/orders/{order}/message', [OrderController::class, 'sendMessage'])->name('orders.send-message');
    Route::get('/orders/{order}/messages', [OrderController::class, 'messages'])->name('orders.messages');
    Route::post('/orders/{order}/accept-price', [OrderController::class, 'acceptPrice'])->name('orders.accept-price');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.my');
    Route::get('/seller-orders', [OrderController::class, 'sellerOrders'])->name('orders.seller');
    
    // Reviews
    Route::resource('reviews', ReviewController::class)->only(['create', 'store', 'show']);
    // Farmer (seller) review management
    Route::get('/dashboard/farmer/reviews', [\App\Http\Controllers\ReviewController::class, 'index'])->name('farmer.reviews.index');
    Route::post('/reviews/{review}/respond', [\App\Http\Controllers\ReviewController::class, 'respond'])->name('reviews.respond');

    // Forecasting (page)
    Route::get('/forecast', [ForecastController::class, 'index'])->name('forecast.index');
});

// Public forecast data endpoint (used by the client-side UI)
Route::get('/forecast/data', [ForecastController::class, 'data'])->name('forecast.data');

// Debug route: check product image path and file existence (local/dev only)
Route::get('/_debug/product-image/{id}', function ($id) {
    // Allow only on local environment or from localhost IP. Use explicit parentheses to avoid
    // PHP operator precedence bugs.
    if (! (app()->environment('local') || request()->ip() === '127.0.0.1')) {
        abort(404);
    }
    $prod = \App\Models\Product::find($id);
    if (! $prod) return response()->json(['error' => 'Product not found'], 404);
    $path = $prod->image_path;
    $exists = $path ? \Illuminate\Support\Facades\Storage::disk('public')->exists($path) : false;
    $full = $path ? asset('storage/' . $path) : null;
    $size = $exists ? \Illuminate\Support\Facades\Storage::disk('public')->size($path) : null;
    return response()->json(['id' => $id, 'image_path' => $path, 'exists' => $exists, 'url' => $full, 'size' => $size]);
})->name('debug.product_image');

// Locale switcher
Route::get('/locale/{locale}', function ($locale) {
    $available = ['en', 'si', 'ta'];
    if (! in_array($locale, $available)) {
        abort(404);
    }
    session(['locale' => $locale]);
    return redirect()->back();
})->name('locale');

// Load admin-specific routes (user management, etc.)
if (file_exists(__DIR__ . '/admin.php')) {
    require __DIR__ . '/admin.php';
}