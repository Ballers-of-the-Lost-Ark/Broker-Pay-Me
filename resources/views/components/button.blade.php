<button {{ $attributes->merge(['class' => 'mt-6 w-full bg-primary-600 text-white text-lg py-3 px-4 rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2']) }}>
    @if ($slot->isEmpty())
        {{ $text }}
        {{ $slot }}
    @else
        {{ $slot }}
    @endif
</button>
