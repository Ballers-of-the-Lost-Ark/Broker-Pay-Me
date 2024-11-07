<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Freight Broker Not Paying? Get The Money You're Legally Owed Fast</title>
    <meta name="description" content="Not paid by a freight broker? Get the money you're legally owed by quickly filing against their $75,000 bond. Enter their MC number to get paid fast.">
    <meta name="keywords" content="broker not paying, how to get paid by freight broker, broker non payment, how to get paid by broker trucking, broker pay me, freight broker,">
    <meta name="author" content="{{env('APP_NAME')}}">

    <meta property="og:title" content="{{env('APP_NAME')}}">
    <meta property="og:description" content="{{env('SOCIAL_MEDIA_DESCRIPTION')}}">
    <meta property="og:image" content="{{ asset('images/og-image.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{env('APP_NAME')}}">
    <meta name="twitter:description" content="{{env('SOCIAL_MEDIA_DESCRIPTION')}}">
    <meta name="twitter:image" content="{{ asset('images/og-image.jpg') }}">
    <meta name="twitter:image:alt" content="The bond info a broker so that you can file a claim and get paid.">
    <meta name="twitter:site" content="@brokerpayme">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    
    <!-- Favicon links -->
    <link rel="icon" type="image/png" href="{{ asset('favicon/favicon-48x48.png') }}" sizes="48x48" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon/favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}" />
    <meta name="apple-mobile-web-app-title" content="{{env('APP_NAME')}}" />
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}" />

    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '1218215119404080');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=1218215119404080&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->

    {{-- consent manager/cookie banner --}}
    <script type="text/javascript" data-cmp-ab="1" src="https://cdn.consentmanager.net/delivery/autoblocking/c476caee41e43.js" data-cmp-host="d.delivery.consentmanager.net" data-cmp-cdn="cdn.consentmanager.net" data-cmp-codesrc="16"></script>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-7CCN5GP8KP"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-7CCN5GP8KP');
    </script>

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