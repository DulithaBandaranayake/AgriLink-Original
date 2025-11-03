<aside class="w-64 bg-background-light dark:bg-background-dark border-r border-primary/20 dark:border-primary/30 p-4 flex flex-col justify-between">
    <div>
        <div class="px-4 mb-6">
            <h2 class="text-lg font-bold">Admin</h2>
            <p class="text-xs text-black/60 dark:text-white/60">Platform management</p>
        </div>
        <nav class="flex flex-col gap-2 px-2">
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-primary/20 dark:bg-primary/30 text-primary font-medium' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }}" href="{{ route('admin.dashboard') }}">
                <span class="material-symbols-outlined">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-primary/20 dark:bg-primary/30 text-primary font-medium' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }}" href="{{ route('admin.users.index') }}">
                <span class="material-symbols-outlined">group</span>
                <span>User Management</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.kyc.*') ? 'bg-primary/20 dark:bg-primary/30 text-primary font-medium' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }}" href="{{ route('admin.kyc.index') }}">
                <span class="material-symbols-outlined">badge</span>
                <span>KYC Verification</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.moderation.*') ? 'bg-primary/20 dark:bg-primary/30 text-primary font-medium' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }}" href="{{ route('admin.moderation.index') }}">
                <span class="material-symbols-outlined">verified_user</span>
                <span>Content Moderation</span>
            </a>
            <div class="space-y-1">
                <a class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.analytics.index') ? 'bg-primary/20 dark:bg-primary/30 text-primary font-medium' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }}" href="{{ route('admin.analytics.index') }}">
                    <span class="material-symbols-outlined">analytics</span>
                    <span>Analytics</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg {{ request()->routeIs('admin.analytics.farmers') ? 'bg-primary/10 dark:bg-primary/20 text-primary' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }}" href="{{ route('admin.analytics.farmers') }}">Farmer Analytics</a>
                <a class="flex items-center gap-3 px-4 py-2 text-sm rounded-lg {{ request()->routeIs('admin.analytics.buyers') ? 'bg-primary/10 dark:bg-primary/20 text-primary' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }}" href="{{ route('admin.analytics.buyers') }}">Buyer Analytics</a>
            </div>
        </nav>
    </div>

    <div class="flex flex-col gap-2">
        <div class="space-y-1 px-1">
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('profile.edit') ? 'bg-primary/10 dark:bg-primary/20 text-primary' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }}" href="{{ route('profile.edit') }}">
                <span class="material-symbols-outlined">settings</span>
                <span>Profile Settings</span>
            </a>
        </div>
    </div>
</aside>
