@extends('layouts.app')

@section('title', 'About Us - AgriLink')

@section('content')
<div class="px-4 md:px-10 lg:px-40 flex flex-1 justify-center py-5">
    <div class="layout-content-container flex flex-col max-w-[960px] flex-1">
           <main class="flex flex-col gap-12 md:gap-16 lg:gap-20 py-10 md:py-16">
            <div class="@container">
                <div class="@[480px]:p-4">
                    <div class="flex min-h-[480px] flex-col gap-6 bg-cover bg-center bg-no-repeat @[480px]:gap-8 @[480px]:rounded-xl items-center justify-center p-4 text-center" data-alt="A lush green farm field under a bright blue sky, with a tractor in the distance." style='background-image: linear-gradient(rgba(0, 0, 0, 0.3) 0%, rgba(0, 0, 0, 0.6) 100%), url("https://lh3.googleusercontent.com/aida-public/AB6AXuBjRn2OvHLIclMv1ygeLzxIeJk7etW8zdxJV0TjCdKIQK91sC32oWQDQVmQ-4ZwfbiMa0lH9GccQANIQi39sZQzS_KR_8iB9MZ333yEzhOxhW7lyZ_bK_HWO3p1HcaBdFjSeJvv5II9hf6jbGkCMNP8Yadppo9qxHz2Hybdf1u6IsPP3fLyH-G2Mg3jvOJtMf50MGL1fbNHKnjNZ1xxFgxcTHKDc9jMtV1PTAXxYNNbTvdcjCO9iqtI5CEYfudpOImvdgFd66tubQ");'>
                        <div class="flex flex-col gap-4 max-w-3xl">
                            <h1 class="text-white text-4xl font-black leading-tight tracking-[-0.033em] @[480px]:text-5xl">
                                Connecting Growers and Buyers, Powered by Insight.
                            </h1>
                            <h2 class="text-white text-base font-normal leading-normal @[480px]:text-lg">
                                Revolutionizing agricultural trade by empowering farmers and buyers through technology, creating a sustainable and transparent ecosystem.
                            </h2>
                        </div>
                    </div>
                </div>
            </div>

            <section>
                <h2 class="text-text-color text-3xl font-bold leading-tight tracking-[-0.015em] px-4 pb-6 text-center">Our Mission, Vision, and Values</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-4">
                    <div class="flex flex-col gap-4 p-6 bg-secondary rounded-xl text-center">
                        <span class="material-symbols-outlined text-primary text-5xl mx-auto">rocket_launch</span>
                        <h3 class="text-text-color text-xl font-bold">Mission</h3>
                        <p class="text-text-color/80 text-base">Empowering farmers and buyers through technology.</p>
                    </div>
                    <div class="flex flex-col gap-4 p-6 bg-secondary rounded-xl text-center">
                        <span class="material-symbols-outlined text-primary text-5xl mx-auto">visibility</span>
                        <h3 class="text-text-color text-xl font-bold">Vision</h3>
                        <p class="text-text-color/80 text-base">A sustainable and transparent agricultural ecosystem.</p>
                    </div>
                    <div class="flex flex-col gap-4 p-6 bg-secondary rounded-xl text-center">
                        <span class="material-symbols-outlined text-primary text-5xl mx-auto">favorite</span>
                        <h3 class="text-text-color text-xl font-bold">Values</h3>
                        <p class="text-text-color/80 text-base">Integrity, Innovation, Community.</p>
                    </div>
                </div>
            </section>

            <section>
                <h2 class="text-text-color text-3xl font-bold leading-tight tracking-[-0.015em] px-4 pb-8 text-center">Our Story</h2>
                <div class="relative px-4">
                    <div class="absolute h-full border-l-2 border-dashed border-primary left-1/2 -translate-x-1/2"></div>
                    <div class="space-y-12">
                        <div class="flex items-center w-full">
                            <div class="w-1/2 flex justify-end pr-8">
                                <div class="bg-secondary p-6 rounded-xl w-full max-w-md">
                                    <p class="text-primary font-bold">2020</p>
                                    <h4 class="text-text-color font-bold text-lg">The Seed of an Idea</h4>
                                    <p class="text-text-color/80">AgriLink was founded with the mission to bridge the gap between farmers and the market, using technology to create efficiency and fairness.</p>
                                </div>
                            </div>
                            <div class="w-1/2 flex justify-start pl-8 relative">
                                <div class="absolute -left-4 top-1/2 -translate-y-1/2 h-8 w-8 bg-primary rounded-full border-4 border-background-light"></div>
                            </div>
                        </div>
                        <div class="flex items-center w-full">
                            <div class="w-1/2 flex justify-end pr-8 relative">
                                <div class="absolute -right-4 top-1/2 -translate-y-1/2 h-8 w-8 bg-primary rounded-full border-4 border-background-light"></div>
                            </div>
                            <div class="w-1/2 flex justify-start pl-8">
                                <div class="bg-secondary p-6 rounded-xl w-full max-w-md">
                                    <p class="text-primary font-bold">2021</p>
                                    <h4 class="text-text-color font-bold text-lg">First Partnerships</h4>
                                    <p class="text-text-color/80">We partnered with our first 100 farmers and launched our demand forecasting beta, showing promising results in reducing waste.</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center w-full">
                            <div class="w-1/2 flex justify-end pr-8">
                                <div class="bg-secondary p-6 rounded-xl w-full max-w-md">
                                    <p class="text-primary font-bold">2025</p>
                                    <h4 class="text-text-color font-bold text-lg">Major Feature Release</h4>
                                    <p class="text-text-color/80">Launched our mobile app and expanded our platform to include logistics and payment processing, creating an end-to-end solution.</p>
                                </div>
                            </div>
                            <div class="w-1/2 flex justify-start pl-8 relative">
                                <div class="absolute -left-4 top-1/2 -translate-y-1/2 h-8 w-8 bg-primary rounded-full border-4 border-background-light"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-secondary py-16 rounded-xl">
                <h2 class="text-text-color text-3xl font-bold leading-tight tracking-[-0.015em] px-4 pb-8 text-center">Our Approach to Demand Forecasting</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 px-8">
                    <div class="flex flex-col items-center text-center gap-4">
                        <div class="p-4 bg-primary rounded-full">
                            <span class="material-symbols-outlined text-white text-4xl">analytics</span>
                        </div>
                        <h4 class="text-text-color font-bold text-lg">Data-Driven Insights</h4>
                        <p class="text-text-color/80">We analyze market trends, historical data, and weather patterns to provide accurate demand forecasts.</p>
                    </div>
                    <div class="flex flex-col items-center text-center gap-4">
                        <div class="p-4 bg-primary rounded-full">
                            <span class="material-symbols-outlined text-white text-4xl">recycling</span>
                        </div>
                        <h4 class="text-text-color font-bold text-lg">Reducing Waste</h4>
                        <p class="text-text-color/80">Our forecasts help farmers plan their harvests better, significantly reducing post-harvest losses.</p>
                    </div>
                    <div class="flex flex-col items-center text-center gap-4">
                        <div class="p-4 bg-primary rounded-full">
                            <span class="material-symbols-outlined text-white text-4xl">account_balance_wallet</span>
                        </div>
                        <h4 class="text-text-color font-bold text-lg">Increasing Profitability</h4>
                        <p class="text-text-color/80">By aligning supply with demand, we help both farmers and buyers achieve better prices and profitability.</p>
                    </div>
                </div>
            </section>

            <section>
                <h2 class="text-text-color text-3xl font-bold leading-tight tracking-[-0.015em] px-4 pb-8 text-center">Success Stories</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-4">
                    <div class="flex flex-col gap-4 bg-white p-6 rounded-xl shadow-md border border-gray-200">
                        <div class="flex items-center gap-4">
                            <img class="w-16 h-16 rounded-full object-cover" data-alt="Portrait of a smiling farmer in a field." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBZtLgCNUe3LiHSmgmC13gMshsgmLjHQoTONI2Xds2U6b2VpVMUMMc-DkI274W2e-VkYlZKw9J41_VTowYmLFmZQUo8d__c6RzovveHUiFrKEBPqDGcoGsMB-SRIbRLkeQzWcK_I8vKqY5KXZQwGwOp7Jl2c2gDm1ng_kDGm_tnLFyUFmRLpRHVFK506Ne7hctX9sOTIBwCc7fpm8iutnJDZ1ALZ8hbvcY3KMlBodAu__Uei74pHq8NqD1MURpLeQmBZQ5RBK59Fw"/>
                            <div>
                                <p class="text-text-color font-bold">Maria Garcia</p>
                                <p class="text-text-color/70 text-sm">Organic Farmer</p>
                            </div>
                        </div>
                        <blockquote class="text-text-color/90 italic">"AgriLink's demand forecasting is a game-changer. I've increased my sales by 30% and have almost zero waste now. It's incredible to know what the market needs before I even harvest."</blockquote>
                    </div>
                    <div class="flex flex-col gap-4 bg-white p-6 rounded-xl shadow-md border border-gray-200">
                        <div class="flex items-center gap-4">
                            <img class="w-16 h-16 rounded-full object-cover" data-alt="Portrait of a restaurant owner in their kitchen." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCfYbYqWt1pNUxBC1O9My0mmu_whKI48ob7fZAJ2TGzdEQoCGDhi2UVCxXqR5a3j0bjd5OPVcm-lpPbPkxb_wMws9FAlj9t-w-b6kYekZhbxsjb2wkUv-M11mBnmLeHWYnW5BwId554wte9G7QoI_YhxHtikYPLucuMQICJovBlhiLi8JcMpthCwdx0oq7hWVxKDXHvvopUqLW6voJIXiERj6uSSoiphLWdCQ5C2976kO384rSdqXqrSVXNot4hT-QPT7BvtG-bxg"/>
                            <div>
                                <p class="text-text-color font-bold">John Chen</p>
                                <p class="text-text-color/70 text-sm">Restaurant Owner</p>
                            </div>
                        </div>
                        <blockquote class="text-text-color/90 italic">"Sourcing fresh, local produce used to be a headache. With AgriLink, I can plan my menu based on what's available and get the best quality ingredients delivered right to my door. It has streamlined my entire procurement process."</blockquote>
                    </div>
                </div>
            </section>

            <section class="text-center bg-secondary py-16 rounded-xl">
                <h2 class="text-text-color text-3xl font-bold leading-tight tracking-[-0.015em] px-4 pb-4">Join Our Growing Community</h2>
                <p class="text-text-color/80 max-w-2xl mx-auto px-4 pb-8">Be a part of the future of agriculture. Whether you're a grower looking to expand your market or a buyer seeking quality produce, AgriLink is your trusted partner.</p>
                <button class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-5 mx-auto bg-primary text-white text-base font-bold leading-normal tracking-[0.015em] hover:bg-accent">
                    <span class="truncate">Get Started</span>
                </button>
            </section>
        </main>
    </div>
</div>

@endsection
