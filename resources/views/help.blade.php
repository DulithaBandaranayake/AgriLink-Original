@extends('layouts.app')

@section('title', 'AgriLink - Help and Support')

@section('content')
<main class="flex-1 px-4 py-8">
    <div class="flex flex-col gap-12">
        <div class="text-center">
            <h1 class="text-5xl font-black tracking-tighter text-text-light dark:text-text-dark">Help &amp; Support</h1>
            <p class="text-lg text-secondary dark:text-secondary/80 mt-2">Find answers to your questions and get the help you need.</p>
        </div>

        <div class="px-4 py-3 max-w-3xl w-full mx-auto">
            <label class="flex flex-col min-w-40 h-14 w-full">
                <div class="flex w-full flex-1 items-stretch rounded-xl h-full shadow-sm">
                    <div class="text-secondary dark:text-secondary/80 flex bg-white dark:bg-background-dark items-center justify-center pl-4 rounded-l-xl border-y border-l border-gray-300 dark:border-primary/30">
                        <span class="material-symbols-outlined">search</span>
                    </div>
                    <input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-r-xl text-text-light dark:text-text-dark focus:outline-none focus:ring-2 focus:ring-primary/50 border-y border-r border-gray-300 dark:border-primary/30 bg-white dark:bg-background-dark h-full placeholder:text-secondary dark:placeholder:text-secondary/80 px-4 text-base font-normal leading-normal" placeholder="How can we help you today?" />
                </div>
            </label>
        </div>

        <div class="flex flex-col gap-6 max-w-5xl w-full mx-auto">
            <h2 class="text-2xl font-bold tracking-tight px-4">Frequently Asked Questions</h2>
            <div class="flex flex-col px-4">
                <details class="flex flex-col border-t border-t-gray-300 dark:border-t-primary/30 py-3 group">
                    <summary class="flex cursor-pointer items-center justify-between gap-6 py-2 list-none">
                        <p class="text-base font-medium">How do I create an account?</p>
                        <div class="group-open:rotate-180 transition-transform">
                            <span class="material-symbols-outlined">expand_more</span>
                        </div>
                    </summary>
                    <p class="text-secondary dark:text-secondary/90 text-sm font-normal leading-relaxed pt-2">To create an account, click on the 'Sign Up' button in the top right corner of the page. You will be asked to provide your name, email address, and a password. Once you have filled out the required information, click 'Create Account' to complete the process.</p>
                </details>

                <details class="flex flex-col border-t border-t-gray-300 dark:border-t-primary/30 py-3 group">
                    <summary class="flex cursor-pointer items-center justify-between gap-6 py-2 list-none">
                        <p class="text-base font-medium">How do I list a new product?</p>
                        <div class="group-open:rotate-180 transition-transform">
                            <span class="material-symbols-outlined">expand_more</span>
                        </div>
                    </summary>
                    <p class="text-secondary dark:text-secondary/90 text-sm font-normal leading-relaxed pt-2">After logging in, go to your dashboard and find the "List a Product" button. Follow the instructions to add product details, images, and pricing.</p>
                </details>

                <details class="flex flex-col border-t border-t-gray-300 dark:border-t-primary/30 py-3 group">
                    <summary class="flex cursor-pointer items-center justify-between gap-6 py-2 list-none">
                        <p class="text-base font-medium">What are the payment options?</p>
                        <div class="group-open:rotate-180 transition-transform">
                            <span class="material-symbols-outlined">expand_more</span>
                        </div>
                    </summary>
                    <p class="text-secondary dark:text-secondary/90 text-sm font-normal leading-relaxed pt-2">We accept various payment methods including credit/debit cards, bank transfers, and several online payment platforms. You can view all options at checkout.</p>
                </details>

                <details class="flex flex-col border-t border-b border-gray-300 dark:border-primary/30 py-3 group">
                    <summary class="flex cursor-pointer items-center justify-between gap-6 py-2 list-none">
                        <p class="text-base font-medium">How does demand forecasting work?</p>
                        <div class="group-open:rotate-180 transition-transform">
                            <span class="material-symbols-outlined">expand_more</span>
                        </div>
                    </summary>
                    <p class="text-secondary dark:text-secondary/90 text-sm font-normal leading-relaxed pt-2">Our demand forecasting tool uses historical data, market trends, and seasonal patterns to predict future demand for various agricultural products, helping you make informed decisions.</p>
                </details>
            </div>
        </div>

        <div class="flex flex-col gap-6 max-w-5xl mx-auto px-4">
            <h2 class="text-2xl font-bold tracking-tight">Guides and Documentation</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-background-dark p-6 rounded-xl border border-gray-300 dark:border-primary/30 flex flex-col gap-3 hover:shadow-lg transition-shadow">
                    <span class="material-symbols-outlined text-primary text-3xl">local_florist</span>
                    <h3 class="font-bold text-lg">Getting Started for Farmers</h3>
                    <p class="text-secondary dark:text-secondary/90 text-sm">A step-by-step guide to setting up your profile and listing your first products.</p>
                </div>
                <div class="bg-white dark:bg-background-dark p-6 rounded-xl border border-gray-300 dark:border-primary/30 flex flex-col gap-3 hover:shadow-lg transition-shadow">
                    <span class="material-symbols-outlined text-primary text-3xl">shopping_cart</span>
                    <h3 class="font-bold text-lg">How to Place an Order</h3>
                    <p class="text-secondary dark:text-secondary/90 text-sm">Learn how to browse products, add items to your cart, and complete your purchase.</p>
                </div>
                <div class="bg-white dark:bg-background-dark p-6 rounded-xl border border-gray-300 dark:border-primary/30 flex flex-col gap-3 hover:shadow-lg transition-shadow">
                    <span class="material-symbols-outlined text-primary text-3xl">inventory_2</span>
                    <h3 class="font-bold text-lg">Understanding Product Listings</h3>
                    <p class="text-secondary dark:text-secondary/90 text-sm">Details on how to read product information, quality grades, and seller reviews.</p>
                </div>
                <div class="bg-white dark:bg-background-dark p-6 rounded-xl border border-gray-300 dark:border-primary/30 flex flex-col gap-3 hover:shadow-lg transition-shadow">
                    <span class="material-symbols-outlined text-primary text-3xl">trending_up</span>
                    <h3 class="font-bold text-lg">Navigating Demand Forecasts</h3>
                    <p class="text-secondary dark:text-secondary/90 text-sm">An in-depth look at our forecasting tools and how to interpret the data.</p>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
