<aside class="w-64 bg-background-light dark:bg-background-dark flex flex-col border-r border-subtle-light dark:border-subtle-dark">
    <nav class="mt-6 flex-1 px-4">
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('farmer.dashboard') ? 'bg-primary/20 dark:bg-primary/30 text-primary font-bold' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }}" href="{{ route('farmer.dashboard') }}">
                <span class="material-symbols-outlined">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2 mt-2 rounded-lg {{ request()->routeIs('products.*') ? 'bg-primary/20 dark:bg-primary/30 text-primary font-bold' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }}" href="{{ route('products.my') }}">
                <span class="material-symbols-outlined">inventory_2</span>
                <span>Products</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2 mt-2 rounded-lg {{ request()->routeIs('orders.*') ? 'bg-primary/20 dark:bg-primary/30 text-primary font-bold' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }}" href="{{ route('orders.seller') }}">
                <span class="material-symbols-outlined">local_shipping</span>
                <span>Orders</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2 mt-2 rounded-lg {{ request()->routeIs('analytics.farmer') ? 'bg-primary/20 dark:bg-primary/30 text-primary font-bold' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }}" href="{{ route('analytics.farmer') }}">
                <span class="material-symbols-outlined">analytics</span>
                <span>Analytics</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2 mt-2 rounded-lg {{ request()->routeIs('forecast.*') ? 'bg-primary/20 dark:bg-primary/30 text-primary font-bold' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }}" href="{{ route('forecast.index') }}">
                <span class="material-symbols-outlined">cloud_queue</span>
                <span>Forecasting</span>
            </a>

            <a class="flex items-center gap-3 px-4 py-2 mt-2 rounded-lg {{ request()->routeIs('profile.*') ? 'bg-primary/20 dark:bg-primary/30 text-primary font-bold' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }}" href="{{ route('profile.edit') }}">
                <span class="material-symbols-outlined">settings</span>
                <span>Settings</span>
            </a>
    </nav>
    <div class="px-4 pb-6">
        <a class="flex items-center gap-3 px-4 py-2 mt-2 rounded-lg {{ request()->routeIs('help') ? 'bg-primary/20 dark:bg-primary/30 text-primary font-bold' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }}" href="{{ route('help') }}">
            <span class="material-symbols-outlined">help_outline</span>
            <span>Help &amp; Support</span>
        </a>
    </div>
</aside>
