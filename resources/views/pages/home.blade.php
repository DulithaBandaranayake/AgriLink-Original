@extends('layouts.app')

@section('title', 'AgriLink - Connecting Farmers and Buyers')

@section('content')
    <!-- Hero Section -->
    <section class="py-20 px-4 sm:px-6 lg:px-10">
        <div class="max-w-7xl mx-auto">
            <div class="relative rounded-xl overflow-hidden">
                <div class="flex min-h-[520px] flex-col gap-8 items-center justify-center text-center p-8 bg-cover bg-center" style='background-image: linear-gradient(rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.6) 100%), url("https://lh3.googleusercontent.com/aida-public/AB6AXuBh5RYOWdYtFLJEhl6r9X2xKvlPSdul_1tDK5g6yzvfpc0yKaYiJ2qnhFVIwn3tBow4m2u4Nb8lo6PBnCgk34t8a5fLiH60fDJTMu1L-OGa697oc6AfEC4UJ51ieym6l2GYQt4yqCxX2QvrCwdkWF98Q9VEtu6dVsvyEAcTFSv8jv2G-12xvy-hKE82XFw4Hh8zSiM5pR_zSEkAVcQNj2tAvdTr86Yo6HX1bnwasPS6l-La-8sEGxsy6wuE6W5MYj7G5RrD3_Bh2A");'>
                    <div class="flex flex-col gap-4 max-w-3xl">
                        <h1 class="text-white text-4xl sm:text-5xl font-black leading-tight tracking-tight">Connecting Farmers and Buyers for a Sustainable Future</h1>
                        <p class="text-white/80 text-lg font-normal leading-normal">AgriLink is a revolutionary platform that bridges the gap between farmers and buyers, offering real-time demand forecasting and a seamless marketplace experience.</p>
                    </div>
                    <div class="flex flex-wrap gap-4 justify-center">
                        <button class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-6 bg-primary text-white text-base font-bold leading-normal tracking-[0.015em] hover:opacity-90 transition-opacity">
                            <span class="truncate">Register as Farmer</span>
                        </button>
                        <button class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-6 bg-white/10 dark:bg-white/20 text-white text-base font-bold leading-normal tracking-[0.015em] hover:bg-white/20 dark:hover:bg-white/30 transition-colors">
                            <span class="truncate">Register as Buyer</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="py-20 px-4 sm:px-6 lg:px-10">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-3xl sm:text-4xl font-bold text-center mb-12">Featured Products</h2>
            <div class="flex overflow-x-auto pb-8 -mx-4 px-4 [-ms-scrollbar-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                <div class="flex items-stretch gap-6 lg:gap-8">
                    @foreach([
                        [
                            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBuQ0Tqh2JZDnaCpKeZ8UsHGDTeFBZ5RCZlzzkkFl5hJyMXSfddQ6W-ua90QTeU5dxjrG-3z5Wcll4Ztd_hgVwspORrGK0AtQOKexYK6upgHw2L-g9zm2iS8iaAljB-5PngctgIxs5cM448ljCQoviuu5MD6CY1swDmVwHqa3I8REfuPhctWz5nYIG8MzmAaiwIPh8P5a6aly5maeZWPwSUpeCLbKDMInlZnScE53wfSI-wsXE4aAcZa3GM8RUBYB2PSrxjCIT28w',
                            'title' => 'Premium Tomatoes',
                            'description' => 'Direct from the farm, vine-ripened tomatoes.'
                        ],
                        [
                            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBk1J5vRRmoxANXZFaEHQOZKIQ_t5UNhyqwN6T4GTBYgL33ru_eWWnBn297P6uG1rPNI1vPApD0k52mvstEjxIBzseIbpicrIOZX0JC0wohqx7KlblvFkchYMB5TWB9Mbzj5tFu5H11fOoDDqd6VC3VCjP_XapWxU7RNPz5INtlueKPAOxuhnj3n7D8ROAf3xSrkUXRJuTUHLu6sQbq5fjIjGxEpZNqjRogLo6LWe6-m__G4LAUeck2pZEedk8RaE688pkT6KWm4g',
                            'title' => 'Exquisite Mangoes',
                            'description' => 'Juicy and flavorful mangoes, ready to eat.'
                        ],
                        [
                            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD5wEgSesYlegV-SfK431xzjQwy0YG_LdLtjkHnXUu-DogFAtstNow6_EV_JUYNEDCGuR4BaykzK2fIKfU8-z8UekcFB5kQ4ib9cB-UAbDl58fJOd_BNw4CUCSWE8R9KBQPFU15IaasZbnjvxSZ2NtMzgPTNuN76kaDWCCV_5ybtMQRQRX1WJC70_4NUQMiufn-qR5nxDSDEkS6_LmQj0PVOvtMFuffKGz2Wz7D4QhTgReWx7aFP-PqPgyrHgNHeklHls5ubIMZoA',
                            'title' => 'Crisp Lettuce',
                            'description' => 'Organically grown lettuce, perfect for salads.'
                        ],
                        [
                            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDhj6uDuwNG-k0_ixJJTy7vBg8k2l0QyUwrgGOFE4tYQ8TvJ8gQDLK0keMMQfbNg8mTZchu-tjN4BvjnBTK_CrZGrVBQs8sBIjBFHeXD4BkJQW_o2rLqHGd3feZWJIwfHxRKZbYEnmz5TjNitTIsMDnhfNYHkNrUR4tYdqU0vnu-S3-LgLoLy8DmY22rWzaU8FVjGzdwcyVZ6rdoVcFeu93vS5Qy11OC-750oojPPo8VaNHU5w6HL6Y8BraM-6UTkCq_VW9v4lwhQ',
                            'title' => 'Sweet Strawberries',
                            'description' => 'Hand-picked strawberries, bursting with flavor.'
                        ]
                    ] as $product)
                    <div class="flex flex-col gap-4 rounded-lg w-72 flex-shrink-0">
                        <div class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-lg" style='background-image: url("{{ $product['image'] }}")'></div>
                        <div>
                            <p class="text-lg font-bold">{{ $product['title'] }}</p>
                            <p class="text-primary text-sm">{{ $product['description'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 px-4 sm:px-6 lg:px-10 bg-primary/10 dark:bg-primary/20">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 text-center">
            <div class="flex flex-col gap-2 p-6 rounded-lg bg-background-light dark:bg-background-dark">
                <p class="text-4xl font-bold text-primary">5,000+</p>
                <p class="text-lg font-medium">Farmers Connected</p>
            </div>
            <div class="flex flex-col gap-2 p-6 rounded-lg bg-background-light dark:bg-background-dark">
                <p class="text-4xl font-bold text-primary">10,000+</p>
                <p class="text-lg font-medium">Buyers Served</p>
            </div>
            <div class="flex flex-col gap-2 p-6 rounded-lg bg-background-light dark:bg-background-dark">
                <p class="text-4xl font-bold text-primary">20,000+</p>
                <p class="text-lg font-medium">Transactions Completed</p>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-20 px-4 sm:px-6 lg:px-10">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl sm:text-4xl font-bold text-center mb-12">How AgriLink Works</h2>
            <div class="grid grid-cols-1 md:grid-cols-[auto,1fr] gap-x-8 gap-y-12">
                <!-- Step 1 -->
                <div class="flex flex-col items-center gap-2">
                    <div class="bg-primary text-white rounded-full p-3">
                        <svg fill="currentColor" height="24px" viewBox="0 0 256 256" width="24px" xmlns="http://www.w3.org/2000/svg">
                            <path d="M227.31,73.37,182.63,28.68a16,16,0,0,0-22.63,0L36.69,152A15.86,15.86,0,0,0,32,163.31V208a16,16,0,0,0,16,16H92.69A15.86,15.86,0,0,0,104,219.31L227.31,96a16,16,0,0,0,0-22.63ZM51.31,160,136,75.31,152.69,92,68,176.68ZM48,179.31,76.69,208H48Zm48,25.38L79.31,188,164,103.31,180.69,120Zm96-96L147.31,64l24-24L216,84.68Z"></path>
                        </svg>
                    </div>
                    <div class="hidden md:block w-px bg-primary/30 dark:bg-primary/50 grow"></div>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-2">Farmers List Their Products</h3>
                    <p class="text-base text-[#142210]/70 dark:text-background-light/70">Farmers easily list their produce with detailed descriptions and pricing.</p>
                </div>

                <!-- Step 2 -->
                <div class="flex flex-col items-center gap-2">
                    <div class="hidden md:block w-px bg-primary/30 dark:bg-primary/50 grow"></div>
                    <div class="bg-primary text-white rounded-full p-3">
                        <svg fill="currentColor" height="24px" viewBox="0 0 256 256" width="24px" xmlns="http://www.w3.org/2000/svg">
                            <path d="M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"></path>
                        </svg>
                    </div>
                    <div class="hidden md:block w-px bg-primary/30 dark:bg-primary/50 grow"></div>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-2">Buyers Browse and Purchase</h3>
                    <p class="text-base text-[#142210]/70 dark:text-background-light/70">Buyers can browse a wide variety of agricultural products and make purchases directly from farmers.</p>
                </div>

                <!-- Step 3 -->
                <div class="flex flex-col items-center gap-2">
                    <div class="hidden md:block w-px bg-primary/30 dark:bg-primary/50 grow"></div>
                    <div class="bg-primary text-white rounded-full p-3">
                        <svg fill="currentColor" height="24px" viewBox="0 0 256 256" width="24px" xmlns="http://www.w3.org/2000/svg">
                            <path d="M247.42,117l-14-35A15.93,15.93,0,0,0,218.58,72H184V64a8,8,0,0,0-8-8H24A16,16,0,0,0,8,72V184a16,16,0,0,0,16,16H41a32,32,0,0,0,62,0h50a32,32,0,0,0,62,0h17a16,16,0,0,0,16-16V120A7.94,7.94,0,0,0,247.42,117ZM184,88h34.58l9.6,24H184ZM24,72H168v64H24ZM72,208a16,16,0,1,1,16-16A16,16,0,0,1,72,208Zm81-24H103a32,32,0,0,0-62,0H24V152H168v12.31A32.11,32.11,0,0,0,153,184Zm31,24a16,16,0,1,1,16-16A16,16,0,0,1,184,208Zm48-24H215a32.06,32.06,0,0,0-31-24V128h48Z"></path>
                        </svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-2">Seamless Delivery and Payment</h3>
                    <p class="text-base text-[#142210]/70 dark:text-background-light/70">AgriLink ensures secure payment processing and efficient delivery logistics.</p>
                </div>
            </div>
            
            <div class="flex flex-wrap justify-center gap-4 mt-16">
                <button class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-6 bg-primary text-white text-base font-bold leading-normal tracking-[0.015em] grow max-w-xs hover:opacity-90 transition-opacity">
                    <span class="truncate">Register as Farmer</span>
                </button>
                <button class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-6 bg-primary/20 dark:bg-primary/30 text-base font-bold leading-normal tracking-[0.015em] grow max-w-xs hover:bg-primary/30 dark:hover:bg-primary/40 transition-colors">
                    <span class="truncate">Register as Buyer</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-20 px-4 sm:px-6 lg:px-10 bg-background-light dark:bg-background-dark">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-3xl sm:text-4xl font-bold text-center mb-12">What Our Customers Say</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                @foreach([
                    [
                        'text' => "AgriLink has transformed my farm's profitability. The demand forecasting is incredibly accurate, helping me plant the right crops at the right time. I've connected with new buyers and my income has never been more stable.",
                        'name' => "John D., Farmer",
                        'info' => "5 years on AgriLink"
                    ],
                    [
                        'text' => "As a restaurant owner, sourcing fresh, local produce is paramount. AgriLink makes it so easy to find quality ingredients directly from the source. The platform is user-friendly and the produce is always top-notch.",
                        'name' => "Maria S., Buyer",
                        'info' => "Owner of The Green Leaf Cafe"
                    ],
                    [
                        'text' => "The transparency and direct communication with farmers is what I love most about AgriLink. I know exactly where my food is coming from and can support local agriculture. It's a win-win for everyone involved.",
                        'name' => "David L., Farmer & Buyer",
                        'info' => "Organic Farm Co-op"
                    ]
                ] as $testimonial)
                <div class="flex flex-col gap-4 p-6 rounded-lg bg-primary/10 dark:bg-primary/20">
                    <p class="text-lg italic text-[#142210]/80 dark:text-background-light/80">"{{ $testimonial['text'] }}"</p>
                    <div class="mt-auto">
                        <p class="font-bold text-primary">{{ $testimonial['name'] }}</p>
                        <p class="text-sm text-[#142210]/60 dark:text-background-light/60">{{ $testimonial['info'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection