<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Broker Pay Me</title>
    
    <meta name="description" content="Find the best brokers with Broker Pay Me.">
    <meta name="keywords" content="broker pay me, freight broker,">
    <meta name="author" content="Broker Pay Me">

    <meta property="og:title" content="Broker Pay Me">
    <meta property="og:description" content="Find the best brokers with Broker Pay Me.">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Broker Pay Me">
    <meta name="twitter:description" content="Find the best brokers with Broker Pay Me.">
    <meta name="twitter:image" content="{{ asset('images/twitter-image.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    
    <!-- Favicon links -->
    <link rel="icon" type="image/png" href="{{ asset('favicon/favicon-48x48.png') }}" sizes="48x48" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon/favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}" />
    <meta name="apple-mobile-web-app-title" content="Broker Pay Me" />
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}" />

    @livewireStyles
    @vite('resources/css/app.css')

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "Broker Pay Me",
      "url": "{{ url('/') }}",
      "logo": "{{ asset('images/logo.png') }}",
      "sameAs": [
        "https://www.facebook.com/yourpage",
        "https://www.twitter.com/yourprofile",
        "https://www.linkedin.com/in/yourprofile"
      ]
    }
    </script>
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