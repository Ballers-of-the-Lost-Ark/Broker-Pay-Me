<nav class="bg-white shadow-xl border-b-2 mb-8 px-4 sm:px-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 lg:max-w-4xl">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="{{ route('index') }}" class="flex-shrink-0">
                    <span class="text-xl font-bold text-gray-800">Broker Pay Me</span>
                </a>
            </div>
            <div class="hidden sm:ml-6 sm:flex sm:items-center">
                <a href="{{ route('index') }}" class="px-3 py-2 rounded-md text-lg font-medium hover:text-gray-800 hover:bg-gray-100">Home</a>
                <a href="{{ route('faq') }}" class="px-3 py-2 rounded-md text-lg font-medium hover:text-gray-800 hover:bg-gray-100">How It Works</a>
                <a href="{{ route('about') }}" class="px-3 py-2 rounded-md text-lg font-medium hover:text-gray-800 hover:bg-gray-100">About</a>
                <a href="{{ route('contact') }}" class="px-3 py-2 rounded-md text-lg font-medium hover:text-gray-800 hover:bg-gray-100">Contact</a>
            </div>
            <div class="-mr-2 flex items-center sm:hidden">
                <button type="button" class="inline-flex items-center justify-center p-2 rounded-md text-primary hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500" aria-controls="mobile-menu" aria-expanded="false" x-on:click="open = !open">
                    <span class="sr-only">Open main menu</span>
                    <svg x-show="!open" class="block h-8 w-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" class="block h-8 w-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div class="sm:hidden" id="mobile-menu" x-show="open" x-cloak>
        <div class="px-2 pt-2 pb-3 space-y-1 text-center">
            <a href="{{ route('index') }}" class="block px-3 py-2 rounded-md text-lg font-medium hover:text-gray-800 hover:bg-gray-100">Home</a>
            <a href="{{ route('faq') }}" class="block px-3 py-2 rounded-md text-lg font-medium hover:text-gray-800 hover:bg-gray-100">How It Works</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 rounded-md text-lg font-medium hover:text-gray-800 hover:bg-gray-100">About</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-md text-lg font-medium hover:text-gray-800 hover:bg-gray-100">Contact</a>
        </div>
    </div>
</nav>