@extends('layouts.app')

@section('title', 'Contact Us - AgriLink')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
        <div class="space-y-8">
            <div class="space-y-3">
                <h2 class="text-4xl font-bold text-gray-900 dark:text-white">Get in Touch</h2>
                <p class="text-gray-600 dark:text-gray-400">We'd love to hear from you. Fill out the form or use our contact details to reach our support team.</p>
            </div>

            @if(session('status'))
                <div class="p-4 rounded-lg bg-green-50 text-green-800 border border-green-100">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('contact.submit') }}" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1" for="name">Your Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" class="block w-full rounded-lg border-gray-300/50 dark:border-gray-700/50 bg-white dark:bg-background-dark shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 placeholder-gray-400 dark:placeholder-gray-500 @error('name') border-red-500 @enderror" placeholder="John Doe">
                    @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1" for="email">Your Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" class="block w-full rounded-lg border-gray-300/50 dark:border-gray-700/50 bg-white dark:bg-background-dark shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 placeholder-gray-400 dark:placeholder-gray-500 @error('email') border-red-500 @enderror" placeholder="john.doe@example.com">
                    @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1" for="subject">Subject</label>
                    <input id="subject" name="subject" type="text" value="{{ old('subject') }}" class="block w-full rounded-lg border-gray-300/50 dark:border-gray-700/50 bg-white dark:bg-background-dark shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 placeholder-gray-400 dark:placeholder-gray-500 @error('subject') border-red-500 @enderror" placeholder="Question about pricing">
                    @error('subject') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1" for="message">Message</label>
                    <textarea id="message" name="message" rows="5" class="block w-full rounded-lg border-gray-300/50 dark:border-gray-700/50 bg-white dark:bg-background-dark shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 placeholder-gray-400 dark:placeholder-gray-500 @error('message') border-red-500 @enderror" placeholder="Your message here...">{{ old('message') }}</textarea>
                    @error('message') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <button type="submit" class="w-full justify-center px-6 py-3 rounded-lg text-base font-bold bg-primary text-black shadow-sm hover:bg-primary/90 transition-colors">Send Message</button>
                </div>
            </form>
        </div>

        <div class="space-y-12">
            <div class="bg-background-light dark:bg-background-dark/50 p-8 rounded-xl border border-gray-200/50 dark:border-gray-700/50">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Contact Information</h3>
                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0"><span class="material-symbols-outlined text-primary">mail</span></div>
                        <div>
                            <h4 class="font-semibold text-gray-800 dark:text-gray-200">Email</h4>
                            <p class="text-gray-600 dark:text-gray-400">support@agrilink.com</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0"><span class="material-symbols-outlined text-primary">call</span></div>
                        <div>
                            <h4 class="font-semibold text-gray-800 dark:text-gray-200">Phone</h4>
                            <p class="text-gray-600 dark:text-gray-400">+94 (77) 85145265 </p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0"><span class="material-symbols-outlined text-primary">location_on</span></div>
                        <div>
                            <h4 class="font-semibold text-gray-800 dark:text-gray-200">Our Office</h4>
                            <p class="text-gray-600 dark:text-gray-400">01, Colombo, Sri Lanka</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-full h-80 rounded-xl overflow-hidden">
                <iframe class="w-full h-full border-0" loading="lazy" title="Map of Colombo" src="https://www.openstreetmap.org/export/embed.html?bbox=79.78%2C6.88%2C79.94%2C6.98&layer=mapnik&marker=6.9271%2C79.8612"></iframe>
                <div class="mt-2 text-sm text-gray-600 dark:text-gray-400"><a href="https://www.openstreetmap.org/?mlat=6.9271&amp;mlon=79.8612#map=12/6.9271/79.8612" target="_blank" rel="noopener">Open larger map on OpenStreetMap</a></div>
            </div>
        </div>
    </div>
</div>
@endsection
