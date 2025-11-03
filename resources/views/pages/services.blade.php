@extends('layouts.app')

@section('title', 'Services - AgriLink')

@section('content')
<div class="px-4 md:px-10 lg:px-40 flex flex-1 justify-center py-5">
    <div class="layout-content-container flex flex-col max-w-[1100px] flex-1">
        <main class="flex flex-col gap-12 md:gap-16 lg:gap-20 py-10 md:py-16">
            <div class="@container">
                <div class="@[480px]:p-4">
                    <div class="flex min-h-[480px] flex-col gap-6 bg-cover bg-center bg-no-repeat @[480px]:gap-8 @[480px]:rounded-xl items-center justify-center p-4 text-center" data-alt="A tractor working on a green farm field at sunrise" style='background-image: linear-gradient(rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.5) 100%), url("https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=1600&q=80");'>
                        <div class="flex flex-col gap-4 max-w-3xl">
                            <h1 class="text-white text-4xl font-black leading-tight tracking-[-0.033em] @[480px]:text-5xl">Connecting Farmers and Buyers, Intelligently.</h1>
                            <h2 class="text-white text-base font-normal leading-normal @[480px]:text-lg">Discover the tools and services that power a more efficient agricultural marketplace.</h2>
                        </div>
                    </div>
                </div>
            </div>

            <section class="px-4">
                <div class="max-w-6xl mx-auto flex flex-col gap-10 lg:gap-16">
                    <div class="flex flex-col gap-4 text-center">
                        <h2 class="text-3xl font-bold leading-tight tracking-[-0.033em] sm:text-4xl">Our Services</h2>
                        <p class="text-base font-normal leading-normal text-primary max-w-3xl mx-auto">AgriLink provides a comprehensive suite of services to streamline the agricultural supply chain, benefiting both farmers and buyers.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                        <div class="flex flex-col gap-3 rounded-xl border border-[#d5e7cf] dark:border-primary/20 bg-background-light dark:bg-background-dark p-6">
                            <div class="text-primary"><span class="material-symbols-outlined text-4xl">inventory_2</span></div>
                            <div class="flex flex-col gap-1">
                                <h3 class="text-xl font-bold leading-tight">Product Listing</h3>
                                <p class="text-[#5e9a4c] dark:text-gray-300 text-base">Easily list your products, showcase quality, and reach a wider market of buyers.</p>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 rounded-xl border border-[#d5e7cf] dark:border-primary/20 bg-background-light dark:bg-background-dark p-6">
                            <div class="text-primary"><span class="material-symbols-outlined text-4xl">trending_up</span></div>
                            <div class="flex flex-col gap-1">
                                <h3 class="text-xl font-bold leading-tight">Demand Forecasting</h3>
                                <p class="text-[#5e9a4c] dark:text-gray-300 text-base">Utilize our AI-powered forecasting to plan your harvests and anticipate market trends.</p>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 rounded-xl border border-[#d5e7cf] dark:border-primary/20 bg-background-light dark:bg-background-dark p-6">
                            <div class="text-primary"><span class="material-symbols-outlined text-4xl">lock</span></div>
                            <div class="flex flex-col gap-1">
                                <h3 class="text-xl font-bold leading-tight">Secure Payments</h3>
                                <p class="text-[#5e9a4c] dark:text-gray-300 text-base">Our secure payment gateway ensures timely and reliable transactions for all parties.</p>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 rounded-xl border border-[#d5e7cf] dark:border-primary/20 bg-background-light dark:bg-background-dark p-6">
                            <div class="text-primary"><span class="material-symbols-outlined text-4xl">handshake</span></div>
                            <div class="flex flex-col gap-1">
                                <h3 class="text-xl font-bold leading-tight">Negotiation Tools</h3>
                                <p class="text-[#5e9a4c] dark:text-gray-300 text-base">Communicate and negotiate directly with buyers to secure fair and transparent deals.</p>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 rounded-xl border border-[#d5e7cf] dark:border-primary/20 bg-background-light dark:bg-background-dark p-6">
                            <div class="text-primary"><span class="material-symbols-outlined text-4xl">local_shipping</span></div>
                            <div class="flex flex-col gap-1">
                                <h3 class="text-xl font-bold leading-tight">Logistics Support</h3>
                                <p class="text-[#5e9a4c] dark:text-gray-300 text-base">We assist with transportation and delivery, simplifying the entire supply chain.</p>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 rounded-xl border border-[#d5e7cf] dark:border-primary/20 bg-background-light dark:bg-background-dark p-6">
                            <div class="text-primary"><span class="material-symbols-outlined text-4xl">support_agent</span></div>
                            <div class="flex flex-col gap-1">
                                <h3 class="text-xl font-bold leading-tight">Dedicated Support</h3>
                                <p class="text-[#5e9a4c] dark:text-gray-300 text-base">Our team is here to help you every step of the way, from onboarding to daily operations.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="px-4 py-10 bg-[#eaf3e7] dark:bg-primary/10">
                <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-16 items-center">
                    <div class="flex flex-col gap-4">
                        <h2 class="text-3xl font-bold leading-tight tracking-[-0.033em]">For Farmers</h2>
                        <p class="text-[#5e9a4c] dark:text-gray-300 text-base">Access a wider market, get better pricing for your produce, and streamline your sales process. AgriLink empowers you to grow your business with confidence.</p>
                        <ul class="space-y-2 text-[#111b0d] dark:text-white">
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary">check_circle</span><span>Wider Market Reach</span></li>
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary">check_circle</span><span>Improved Price Discovery</span></li>
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary">check_circle</span><span>Simplified Sales &amp; Logistics</span></li>
                        </ul>
                    </div>
                    <div class="flex flex-col gap-4">
                        <h2 class="text-3xl font-bold leading-tight tracking-[-0.033em]">For Buyers</h2>
                        <p class="text-[#5e9a4c] dark:text-gray-300 text-base">Source high-quality produce directly from farmers, enjoy transparent pricing, and simplify your procurement process. AgriLink connects you to the freshest produce.</p>
                        <ul class="space-y-2 text-[#111b0d] dark:text-white">
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary">check_circle</span><span>Direct Sourcing from Farms</span></li>
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary">check_circle</span><span>Transparent &amp; Fair Pricing</span></li>
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary">check_circle</span><span>Reliable Supply Chain</span></li>
                        </ul>
                    </div>
                </div>
            </section>

            <section class="px-4 py-10">
                <div class="max-w-3xl mx-auto flex flex-col gap-6 lg:gap-8 text-center">
                    <h2 class="text-3xl font-bold leading-tight tracking-[-0.015em] sm:text-4xl">Ready to join the future of agriculture?</h2>
                    <p class="text-[#5e9a4c] dark:text-gray-300 text-base">Sign up today and experience the benefits of a smarter, more connected marketplace.</p>
                    <div class="grid gap-4 sm:grid-cols-2 items-stretch">
                        <div class="flex flex-col justify-between items-center p-6 bg-secondary rounded-xl text-center h-full">
                            <span class="material-symbols-outlined text-primary text-4xl">agriculture</span>
                            <h4 class="mt-3 text-lg font-bold">For Farmers</h4>
                            <p class="mt-2 text-sm text-[#5e9a4c] dark:text-gray-300 max-w-sm">Create listings, use demand forecasts, and reach verified buyers to get better prices for your produce.</p>
                            <a aria-label="Sign up as a farmer" href="{{ route('register') }}?role=farmer" class="mt-4 w-full inline-flex items-center justify-center rounded-lg h-12 px-5 bg-primary text-[#111b0d] text-base font-bold">Create a Farmer Account</a>
                        </div>

                        <div class="flex flex-col justify-between items-center p-6 bg-secondary rounded-xl text-center h-full">
                            <span class="material-symbols-outlined text-primary text-4xl">shopping_cart</span>
                            <h4 class="mt-3 text-lg font-bold">For Buyers</h4>
                            <p class="mt-2 text-sm text-[#5e9a4c] dark:text-gray-300 max-w-sm">Source high-quality produce directly from farms, simplify procurement, and negotiate fair prices.</p>
                            <a aria-label="Sign up as a buyer" href="{{ route('register') }}?role=buyer" class="mt-4 w-full inline-flex items-center justify-center rounded-lg h-12 px-5 bg-[#eaf3e7] dark:bg-primary/20 text-[#111b0d] dark:text-white text-base font-bold">Create a Buyer Account</a>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>

@endsection
