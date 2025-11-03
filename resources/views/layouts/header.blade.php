<header
    class="relative flex items-center justify-between whitespace-nowrap border-b border-primary/20 dark:border-primary/30 px-4 sm:px-6 lg:px-10 py-4">
    <div class="flex items-center gap-3 text-primary">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <svg viewBox="0 0 512 512" class="text-primary" width="2rem" height="2rem">
                <path fill="currentColor" d="M214.2,319.991L214.2,319.991L214.2,319.991C197.34,301.585,232.293,180.319,27.075,97.569
        c-33.75,6.125-71.688,176.672,127.719,228.844c59.609,29.797,50.219,79.469,50.219,107.078h38.344
        c0,0-15.688-87.578,54.375-119.672c47.672-21.828,179.328-28.828,214.265-225.547C445.387,49.757,208.825,124.835,214.2,319.991z
        M165.84,286.804c-4.063,2.813-9.641,1.797-12.453-2.266c-19.516-28.266-73.484-93.484-97.344-117.281
        c-3.5-3.484-3.5-9.156,0-12.641c3.484-3.5,9.156-3.5,12.641,0c25.344,25.391,78.688,89.859,99.422,119.734
        C170.918,278.413,169.903,283.991,165.84,286.804z M415.965,141.663c-65.25,41.234-118.578,109.844-142.625,147.109
        c-2.672,4.141-8.219,5.328-12.359,2.656c-4.141-2.688-5.328-8.219-2.641-12.375c25.141-38.766,79.141-108.766,148.047-152.5
        c4.172-2.656,9.688-1.406,12.344,2.766C421.372,133.491,420.137,139.007,415.965,141.663z" />
            </svg>
            <h2 class="text-2xl font-bold">AgriLink</h2>
        </a>
    </div>

    <div class="flex flex-1 justify-end gap-4 lg:gap-8 items-center">
        @unless(request()->routeIs('login') || request()->routeIs('password.request') || request()->routeIs('password.email'))
            <nav class="hidden md:flex items-center gap-6 lg:gap-9 text-sm font-medium text-text-light dark:text-text-dark">
                <a class="hover:text-primary transition-colors {{ request()->routeIs('home') ? 'text-primary' : '' }}"
                    href="{{ route('home') }}">{{ __('messages.home') }}</a>
                <a class="hover:text-primary transition-colors {{ request()->routeIs('about') ? 'text-primary' : '' }}"
                    href="{{ route('about') }}">{{ __('messages.about') }}</a>
                <a class="hover:text-primary transition-colors {{ request()->routeIs('products.index') ? 'text-primary' : '' }}"
                    href="{{ route('products.index') }}">{{ __('messages.products') }}</a>
                <a class="hover:text-primary transition-colors {{ request()->routeIs('services') ? 'text-primary' : '' }}"
                    href="{{ route('services') }}">{{ __('messages.services') }}</a>
                <a class="hover:text-primary transition-colors {{ request()->routeIs('contact') ? 'text-primary' : '' }}"
                    href="{{ route('contact') }}">{{ __('messages.contact') }}</a>
            </nav>
        @endunless

        <div class="flex gap-2 items-center">
            <div class="hidden md:flex gap-2 items-center">
                @auth

                    <div class="flex items-center gap-4">
                        {{-- Notifications button with count --}}
                        <div class="relative group">
                            @php $notifCount = auth()->user()->notifications()->where('is_read', false)->count() ?? 0; @endphp
                            @php
                                // Default link based on role
                                $notifRoute = auth()->user()->isFarmer() ? route('notifications.farmer') : (auth()->user()->isBuyer() ? route('notifications.buyer') : route('notifications.buyer'));
                            @endphp
                            <a href="{{ $notifRoute }}"
                                class="relative p-2 rounded-full hover:bg-black/5 dark:hover:bg-white/5 transition-colors inline-flex items-center"
                                title="Notifications">
                                <span class="material-symbols-outlined">notifications</span>
                                @if($notifCount > 0)
                                    <span
                                        class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-primary text-xs font-bold text-white">{{ $notifCount }}</span>
                                @endif
                            </a>

                            {{-- on hover show quick links to both pages (useful for admins or multi-role accounts) --}}
                            <div
                                class="absolute right-0 top-full mt-2 w-56 bg-background-light dark:bg-background-dark border border-black/10 dark:border-white/10 rounded-lg shadow-lg p-2 invisible group-hover:visible opacity-0 group-hover:opacity-100 transition-opacity duration-150 pointer-events-none group-hover:pointer-events-auto group-focus-within:pointer-events-auto z-20">
                                @if(auth()->user()->isFarmer())
                                    <a href="{{ route('notifications.farmer') }}"
                                        class="flex items-center gap-3 px-3 py-2 rounded hover:bg-primary/10">
                                        <span class="material-symbols-outlined">sell</span>
                                        <span class="text-sm">Farmer Notifications</span>
                                    </a>
                                @endif
                                @if(auth()->user()->isBuyer())
                                    <a href="{{ route('notifications.buyer') }}"
                                        class="flex items-center gap-3 px-3 py-2 rounded hover:bg-primary/10">
                                        <span class="material-symbols-outlined">shopping_basket</span>
                                        <span class="text-sm">Buyer Notifications</span>
                                    </a>
                                @endif
                                {{-- fallback links for all users --}}
                                @unless(auth()->user()->isFarmer() || auth()->user()->isBuyer())
                                    <a href="{{ route('notifications.buyer') }}"
                                        class="flex items-center gap-3 px-3 py-2 rounded hover:bg-primary/10">
                                        <span class="material-symbols-outlined">shopping_basket</span>
                                        <span class="text-sm">Buyer Notifications</span>
                                    </a>
                                    <a href="{{ route('notifications.farmer') }}"
                                        class="flex items-center gap-3 px-3 py-2 rounded hover:bg-primary/10">
                                        <span class="material-symbols-outlined">sell</span>
                                        <span class="text-sm">Farmer Notifications</span>
                                    </a>
                                @endunless
                            </div>
                        </div>

                        {{-- Seller orders / cart icon (visible to farmers/sellers only) --}}
                        @if(auth()->user()->isFarmer())
                            @php
                                $sellerNewOrdersCount = \App\Models\Order::bySeller(auth()->id())
                                    ->whereIn('status', ['pending', 'negotiating'])
                                    ->count();
                            @endphp
                            <a href="{{ route('orders.seller') }}" title="Orders"
                                class="relative p-2 rounded-full hover:bg-black/5 dark:hover:bg-white/5 transition-colors">
                                <span class="material-symbols-outlined">shopping_cart</span>
                                @if($sellerNewOrdersCount > 0)
                                    <span
                                        class="absolute -top-1 -right-1 flex h-4 min-w-[1rem] px-1 items-center justify-center rounded-full bg-primary text-xs font-bold text-white">{{ $sellerNewOrdersCount }}</span>
                                @endif
                            </a>
                        @endif

                        {{-- Messages button with unread messages count --}}
                        @php
                            // Unread messages for current user: messages on orders where the user is buyer or seller
                            $unreadMessagesCount = \App\Models\Message::where('is_read', false)
                                ->whereHas('order', function ($q) {
                                    $q->where('buyer_id', auth()->id())
                                        ->orWhereHas('product', fn($q2) => $q2->where('user_id', auth()->id()));
                                })
                                ->where('sender_id', '!=', auth()->id())
                                ->count();

                            // Role-aware messages route: point to a Conversations inbox (negotiation/chat list)
                            $messagesRoute = route('conversations.index');
                        @endphp
                        <a href="{{ $messagesRoute }}" title="Messages"
                            class="relative p-2 rounded-full hover:bg-black/5 dark:hover:bg-white/5 transition-colors">
                            <span class="material-symbols-outlined">chat_bubble</span>
                            @if($unreadMessagesCount > 0)
                                <span
                                    class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-primary text-xs font-bold text-white">{{ $unreadMessagesCount }}</span>
                            @endif
                        </a>

                        {{-- Buyer cart icon (visible to buyers only) --}}
                        @if(auth()->user()->isBuyer())
                            @php
                                $cartItems = session('cart.items', []);
                                // Count distinct products in the cart (not the total quantity)
                                $cartCount = is_array($cartItems) ? count($cartItems) : collect($cartItems)->count();
                            @endphp
                            <a href="{{ route('cart.index') }}" title="Cart"
                                class="relative p-2 rounded-full hover:bg-black/5 dark:hover:bg-white/5 transition-colors">
                                <span class="material-symbols-outlined">shopping_cart</span>
                                @if($cartCount > 0)
                                    <span
                                        class="absolute -top-1 -right-1 flex h-4 min-w-[1rem] px-1 items-center justify-center rounded-full bg-primary text-xs font-bold text-white">{{ $cartCount }}</span>
                                @endif
                            </a>
                        @endif

                        {{-- Avatar -> redirect based on role --}}
                        @php $role = auth()->user()->role ?? null; @endphp
                        @if($role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="w-10 h-10 rounded-full bg-cover bg-center"
                                style="background-image: url('{{ auth()->user()->profile_photo_url ?? asset('images/default-avatar.png') }}')"></a>
                        @elseif($role === 'farmer')
                            <a href="{{ route('farmer.dashboard') }}" class="w-10 h-10 rounded-full bg-cover bg-center"
                                style="background-image: url('{{ auth()->user()->profile_photo_url ?? asset('images/default-avatar.png') }}')"></a>
                        @elseif($role === 'buyer')
                            <a href="{{ route('buyer.dashboard') }}" class="w-10 h-10 rounded-full bg-cover bg-center"
                                style="background-image: url('{{ auth()->user()->profile_photo_url ?? asset('images/default-avatar.png') }}')"></a>
                        @endif

                        {{-- Logout button --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary/20 dark:bg-primary/30 text-sm font-bold leading-normal tracking-[0.015em] text-primary-dark dark:text-white hover:bg-primary/30 dark:hover:bg-primary/40 transition-colors">
                                <span class="truncate">Logout</span>
                            </button>
                        </form>
                    </div>
                @else
                    @if(request()->routeIs('home'))
                        <a href="{{ route('login') }}"
                            class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary/20 dark:bg-primary/30 text-sm font-bold leading-normal tracking-[0.015em] text-primary-dark dark:text-white hover:bg-primary/30 dark:hover:bg-primary/40 transition-colors">
                            <span class="truncate">Login</span>
                        </a>
                        <a href="{{ route('register') }}"
                            class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:opacity-90 transition-opacity">
                            <span class="truncate">Register</span>
                        </a>
                    @elseif(request()->routeIs('register'))
                        <a href="{{ route('login') }}"
                            class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary/20 dark:bg-primary/30 text-sm font-bold leading-normal tracking-[0.015em] text-primary-dark dark:text-white hover:bg-primary/30 dark:hover:bg-primary/40 transition-colors">
                            <span class="truncate">Login</span>
                        </a>
                    @elseif(request()->routeIs('login'))
                        <a href="{{ route('register') }}"
                            class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:opacity-90 transition-opacity">
                            <span class="truncate">Register</span>
                        </a>
                    @elseif(request()->routeIs('reset'))
                        <a href="{{ route('reset') }}"
                            class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary/20 dark:bg-primary/30 text-sm font-bold leading-normal tracking-[0.015em] text-primary-dark dark:text-white hover:bg-primary/30 dark:hover:bg-primary/40 transition-colors">
                            <span class="truncate">Login</span>
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                            class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:opacity-90 transition-opacity">
                            <span class="truncate">Register</span>
                        </a>
                    @endif
                @endauth
            </div>

            {{-- Mobile menu button (visible on small screens) --}}
            <div class="md:hidden">
                <button id="mobile-menu-button" aria-expanded="false" aria-controls="mobile-menu"
                    class="p-2 rounded-lg hover:bg-black/5 dark:hover:bg-white/10 transition-colors">
                    <span class="sr-only">Open menu</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            {{-- Mobile menu (hidden on md+) --}}
            <div id="mobile-menu"
                class="md:hidden hidden absolute top-full left-0 right-0 mt-2 mx-4 w-auto bg-background-light dark:bg-background-dark border border-black/10 dark:border-white/10 rounded-lg shadow-lg p-3 z-20">
                <nav class="flex flex-col gap-2">
                    <a class="px-3 py-2 rounded hover:bg-primary/10"
                        href="{{ route('home') }}">{{ __('messages.home') }}</a>
                    <a class="px-3 py-2 rounded hover:bg-primary/10"
                        href="{{ route('about') }}">{{ __('messages.about') }}</a>
                    <a class="px-3 py-2 rounded hover:bg-primary/10"
                        href="{{ route('products.index') }}">{{ __('messages.products') }}</a>
                    <a class="px-3 py-2 rounded hover:bg-primary/10"
                        href="{{ route('services') }}">{{ __('messages.services') }}</a>
                    <a class="px-3 py-2 rounded hover:bg-primary/10"
                        href="{{ route('contact') }}">{{ __('messages.contact') }}</a>
                </nav>
                <div class="mt-3 border-t border-black/5 dark:border-white/5 pt-3">
                    @auth
                        <a href="{{ route('profile.edit') }}"
                            class="block px-3 py-2 rounded hover:bg-primary/10">{{ auth()->user()->name }}</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-3 py-2 rounded hover:bg-primary/10">{{ __('Logout') }}</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="block px-3 py-2 rounded hover:bg-primary/10">{{ __('Login') }}</a>
                        <a href="{{ route('register') }}"
                            class="block mt-2 px-3 py-2 rounded bg-primary text-white text-center">{{ __('Register') }}</a>
                    @endauth
                </div>
            </div>

            {{-- Language dropdown --}}
            <div class="relative group ml-3">
                <button
                    class="flex items-center gap-2 p-2 rounded-lg hover:bg-black/5 dark:hover:bg-white/10 transition-colors"
                    type="button">
                    <span class="material-symbols-outlined">language</span>
                    <span class="text-sm font-medium hidden sm:inline">{{ __('messages.language') }}</span>
                    <span class="material-symbols-outlined hidden sm:inline text-base">expand_more</span>
                </button>
                <div
                    class="absolute top-full right-0 mt-1 w-48 bg-background-light dark:bg-background-dark border border-black/10 dark:border-white/10 rounded-lg shadow-lg p-2 invisible group-hover:visible group-focus-within:visible opacity-0 group-hover:opacity-100 group-focus-within:opacity-100 transition-opacity duration-150 pointer-events-none group-hover:pointer-events-auto group-focus-within:pointer-events-auto z-10">
                    @php $current = session('locale', app()->getLocale()); @endphp
                    <a class="flex items-center justify-between px-3 py-2 text-sm font-medium rounded hover:bg-primary/20 dark:hover:bg-primary/30 w-full text-left transition-colors"
                        href="{{ route('locale', 'en') }}">
                        <span>{{ __('messages.english') }}</span>
                        @if($current === 'en') <span class="material-symbols-outlined text-lg text-primary">check</span>
                        @endif
                    </a>
                    <a class="flex items-center justify-between px-3 py-2 text-sm font-medium rounded hover:bg-primary/20 dark:hover:bg-primary/30 w-full text-left transition-colors"
                        href="{{ route('locale', 'si') }}">
                        <span>{{ __('messages.sinhala') }}</span>
                        @if($current === 'si') <span class="material-symbols-outlined text-lg text-primary">check</span>
                        @endif
                    </a>
                    <a class="flex items-center justify-between px-3 py-2 text-sm font-medium rounded hover:bg-primary/20 dark:hover:bg-primary/30 w-full text-left transition-colors"
                        href="{{ route('locale', 'ta') }}">
                        <span>{{ __('messages.tamil') }}</span>
                        @if($current === 'ta') <span class="material-symbols-outlined text-lg text-primary">check</span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
<script>
    (function () {
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');
        if (!btn || !menu) return;

        const closeMenu = () => {
            menu.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
        };

        const openMenu = () => {
            menu.classList.remove('hidden');
            btn.setAttribute('aria-expanded', 'true');
        };

        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (menu.classList.contains('hidden')) openMenu(); else closeMenu();
        });

        // Close menu when a link inside is clicked (useful on mobile)
        menu.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', () => closeMenu());
        });

        // Close on outside click
        document.addEventListener('click', (e) => {
            if (!menu.contains(e.target) && !btn.contains(e.target)) {
                closeMenu();
            }
        });

        // Close on escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMenu();
        });
    })();
</script>