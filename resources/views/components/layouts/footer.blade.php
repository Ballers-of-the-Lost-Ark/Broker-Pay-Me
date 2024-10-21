<footer class="bg-white border-t-2 mt-8 w-full">
    <div class="container mx-auto px-4 py-6 text-center text-gray-600">
        <p>&copy; {{ date('Y') }} Broker Pay Me. All rights reserved.</p>
        <div class="mt-3 space-y-1 flex flex-col sm:flex-row justify-center sm:space-y-0 sm:space-x-4 md:space-x-8">
            <a href="{{ route('tos') }}" class="underline hover:text-gray-800">Terms of Service</a>
            <a href="{{ route('privacy') }}" class="underline  hover:text-gray-800">Privacy Policy</a>
        </div>
    </div>
</footer>