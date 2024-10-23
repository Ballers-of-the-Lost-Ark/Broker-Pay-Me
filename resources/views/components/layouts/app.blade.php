<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Broker Pay Me</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    @livewireStyles
    @vite('resources/css/app.css')
</head>
<body  x-data="{ open: false }" class="min-h-screen flex flex-col">
    @include('components.layouts.navbar')
    
    <div id="app" class="bg-white px-6 pt-2 flex-grow overflow-x-hidden">
        @if (session('error'))
            <div class="text-center mt-6 p-4 mb-12 bg-red-100 text-red-700 rounded-md text-lg">
                {{ session('error') }}
            </div>
        @endif

        {{-- <main class="h-screen flex items-center justify-center flex-col"> --}}
        <main class="min-h-[65vh]">
            @yield('content')
            @isset($slot)
                {{$slot}}
            @endisset
            
        </main>

    </div>

    @include('components.layouts.footer')

    @livewireScripts
    @vite('resources/js/app.js')
    @stack('scripts')
</body>
</html>